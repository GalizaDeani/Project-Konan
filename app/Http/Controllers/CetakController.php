<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratPesanan; 
use App\Models\Signature;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;

class CetakController extends Controller
{
    public function index()
    {
        $suratPesanans = SuratPesanan::latest()->get();
        return view('cetak_dokumen.cetak_index', compact('suratPesanans'));
    }

    public function cetakWordSuratPesanan($id)
    {
        $surat = SuratPesanan::with(['barangs', 'rekanan', 'template'])->findOrFail($id);

        if (!$surat->template) {
            return back()->with('error', 'Template dokumen belum dipilih untuk surat ini.');
        }

        $tahunAktif = session('tahun_anggaran', date('Y'));
        $signature = Signature::where('jabatan', 'PPK')->first(); 

        if (!$signature) {
            return back()->with('error', 'Data Pejabat belum diatur di menu master.');
        }

        $pathTemplateAsli = storage_path('app/public/' . $surat->template->file_path);
        if (!file_exists($pathTemplateAsli)) {
            return back()->with('error', 'File Word template hilang dari server!');
        }

        $dokumen = new TemplateProcessor($pathTemplateAsli);

        $dokumen->setValue('nomor_surat_pesanan', $surat->nomor_surat_pesanan ?? '-');
        $dokumen->setValue('judul_pekerjaan', $surat->judul_pekerjaan ?? '-');
        
        Carbon::setLocale('id');
        $tglMulai = $surat->tgl_mulai ? Carbon::parse($surat->tgl_mulai)->translatedFormat('d F Y') : '-';
        $tglSelesai = $surat->tgl_selesai ? Carbon::parse($surat->tgl_selesai)->translatedFormat('d F Y') : '-';
        $dokumen->setValue('tgl_mulai', $tglMulai);
        $dokumen->setValue('tgl_selesai', $tglSelesai);
        $dokumen->setValue('tanggal_cetak', $tglMulai);
        $dokumen->setValue('tgl_cetak', $tglMulai);
        $dokumen->setValue('lokasi_pekerjaan', $surat->lokasi_pekerjaan ?? '-');

        if ($surat->rekanan) {
            $dokumen->setValue('nama_penyedia', $surat->rekanan->nama_perusahaan);
            $dokumen->setValue('alamat_penyedia', $surat->rekanan->alamat_perusahaan);
            $dokumen->setValue('nama_penanggung_jawab', $surat->rekanan->penanggungjawab);
            $dokumen->setValue('jabatan_penanggung_jawab', $surat->rekanan->jabatan);
        } else {
            $dokumen->setValue('nama_penyedia', '-');
            $dokumen->setValue('alamat_penyedia', '-');
            $dokumen->setValue('nama_penanggung_jawab', '-');
            $dokumen->setValue('jabatan_penanggung_jawab', '-');
        }

        $dokumen->setValue('nama_penandatangan', $signature->nama);
        $dokumen->setValue('jabatan_penandatangan', $signature->jabatan);
        $dokumen->setValue('nip_penandatangan', $signature->nip);

        $jumlahBarang = $surat->barangs->count();
        $totalSemua = 0;

        if ($jumlahBarang > 0) {
            $dokumen->cloneRow('nama_barang', $jumlahBarang);
            $i = 1;
            foreach ($surat->barangs as $barang) {
                $dokumen->setValue("no#{$i}", $i);
                $dokumen->setValue("nama_barang#{$i}", $barang->nama_barang);
                $dokumen->setValue("qty#{$i}", $barang->qty . ' ' . $barang->satuan);
                $dokumen->setValue("spesifikasi#{$i}", $barang->spesifikasi ?? '-');
                $dokumen->setValue("harga#{$i}", number_format($barang->harga_satuan, 0, ',', '.'));
                $dokumen->setValue("subtotal#{$i}", number_format($barang->subtotal, 0, ',', '.'));

                $totalSemua += $barang->subtotal;
                $i++;
            }
        } else {
            $dokumen->cloneRow('nama_barang', 1);
            $dokumen->setValue("no#1", '-');
            $dokumen->setValue("nama_barang#1", 'Belum ada rincian barang');
            $dokumen->setValue("qty#1", '-');
            $dokumen->setValue("spesifikasi#1", '-');
            $dokumen->setValue("harga#1", '-');
            $dokumen->setValue("subtotal#1", '-');
        }

        $dokumen->setValue('semua_total', number_format($totalSemua, 0, ',', '.'));
        $teksTerbilang = trim($this->terbilang($totalSemua)) . ' Rupiah';
        $dokumen->setValue('terbilang', $teksTerbilang);

        $nomorAman = str_replace(['/', '\\'], '_', $surat->nomor_surat_pesanan ?? 'Draft');
        $namaFileBaru = 'Surat_Pesanan_' . $nomorAman . '.docx';
        
        // Penyesuaian folder output sementara
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists('output')) {
            \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('output');
        }
        $pathOutput = storage_path('app/public/output/' . $namaFileBaru);
        
        $dokumen->saveAs($pathOutput);

        return response()->download($pathOutput)->deleteFileAfterSend(true);
    }

    private function terbilang($angka) {
        $angka = abs($angka);
        $baca = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
        $terbilang = "";

        if ($angka < 12) {
            $terbilang = " " . $baca[$angka];
        } else if ($angka < 20) {
            $terbilang = $this->terbilang($angka - 10) . " Belas";
        } else if ($angka < 100) {
            $terbilang = $this->terbilang($angka / 10) . " Puluh" . $this->terbilang($angka % 10);
        } else if ($angka < 200) {
            $terbilang = " Seratus" . $this->terbilang($angka - 100);
        } else if ($angka < 1000) {
            $terbilang = $this->terbilang($angka / 100) . " Ratus" . $this->terbilang($angka % 100);
        } else if ($angka < 2000) {
            $terbilang = " Seribu" . $this->terbilang($angka - 1000);
        } else if ($angka < 1000000) {
            $terbilang = $this->terbilang($angka / 1000) . " Ribu" . $this->terbilang($angka % 1000);
        } else if ($angka < 1000000000) {
            $terbilang = $this->terbilang($angka / 1000000) . " Juta" . $this->terbilang($angka % 1000000);
        }

        return $terbilang;
    }
}