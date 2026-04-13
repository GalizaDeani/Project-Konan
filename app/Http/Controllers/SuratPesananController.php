<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratPesanan; 
use App\Models\Template;     
use App\Models\Program;
use App\Models\Kegiatan;
use App\Models\Output;
use App\Models\SubOutput;
use App\Models\Komponen;
use App\Models\SubKomponen;
use App\Models\Akun;
use App\Models\Detil;
use App\Models\Rekanan;
use App\Models\Satuan;
use App\Models\SuratPesananBarang;

class SuratPesananController extends Controller
{
    public function index()
    {
        $suratPesanans = SuratPesanan::latest()->get();
        return view('surat_pesanan.index', compact('suratPesanans'));
    }

    public function create()
    {
        $templates = Template::all();
        $programs = Program::all();
        $kegiatans = Kegiatan::all();
        $outputs = Output::all();
        $subOutputs = SubOutput::all();
        $komponens = Komponen::all();
        $subKomponens = SubKomponen::all();
        $akuns = Akun::all();
        $detils = Detil::all();
        
        return view('surat_pesanan.tambah', compact(
            'templates', 'programs', 'kegiatans', 'outputs', 
            'subOutputs', 'komponens', 'subKomponens', 'akuns', 'detils'
        )); 
    }

    public function store(Request $request)
    {
        SuratPesanan::create([
            'program_id'      => $request->program_id,
            'kegiatan_id'     => $request->kegiatan_id,
            'output_id'       => $request->output_id, 
            'sub_output_id'   => $request->sub_output_id,
            'komponen_id'     => $request->komponen_id,
            'sub_komponen_id' => $request->sub_komponen_id,
            'akun_id'         => $request->akun_id,
            'detil_id'        => $request->detil_id,
            'template_id'     => $request->template_id,
            'judul_pekerjaan' => $request->judul_pekerjaan,
        ]);

        return redirect()->route('surat-pesanan.index')->with('success', 'Draft Surat Pesanan berhasil dibuat!');
    }
    
    public function destroy($id)
    {
        $surat = SuratPesanan::findOrFail($id);
        $surat->delete();
        return redirect()->route('surat-pesanan.index')->with('success', 'Draft Surat Pesanan berhasil dihapus!');
    }

    public function editAwal($id)
    {
        $surat = SuratPesanan::findOrFail($id);
        
        $templates = Template::all();
        $programs = Program::all();
        $kegiatans = Kegiatan::all();
        $outputs = Output::all();
        $subOutputs = SubOutput::all();
        $komponens = Komponen::all();
        $subKomponens = SubKomponen::all();
        $akuns = Akun::all();
        $detils = Detil::all();
        
        return view('surat_pesanan.edit_awal', compact(
            'surat', 'templates', 'programs', 'kegiatans', 'outputs', 
            'subOutputs', 'komponens', 'subKomponens', 'akuns', 'detils'
        )); 
    }

    public function updateAwal(Request $request, $id)
    {
        $surat = SuratPesanan::findOrFail($id);
        
        $surat->update([
            'program_id'      => $request->program_id,
            'kegiatan_id'     => $request->kegiatan_id,
            'output_id'       => $request->output_id, 
            'sub_output_id'   => $request->sub_output_id,
            'komponen_id'     => $request->komponen_id,
            'sub_komponen_id' => $request->sub_komponen_id,
            'akun_id'         => $request->akun_id,
            'detil_id'        => $request->detil_id,
            'template_id'     => $request->template_id,
            'judul_pekerjaan' => $request->judul_pekerjaan,
        ]);

        return redirect()->route('surat-pesanan.index')->with('success', 'Anggaran Awal berhasil diperbarui!');
    }

    public function editKelengkapan($id)
    {
        $surat = SuratPesanan::findOrFail($id);
        $rekanans = Rekanan::all(); 
        
        return view('surat_pesanan.uraian.edit_kelengkapan', compact('surat', 'rekanans'));
    }

    public function updateKelengkapan(Request $request, $id)
    {
        $surat = SuratPesanan::findOrFail($id);

        $surat->update([
            'nomor_surat_pesanan' => $request->nomor_surat_pesanan,
            'rekanan_id'          => $request->rekanan_id,
            'waktu_penyelesaian'  => $request->waktu_penyelesaian,
            'tgl_mulai'           => $request->tgl_mulai,
            'tgl_selesai'         => $request->tgl_selesai,
            'lokasi_pekerjaan'    => $request->lokasi_pekerjaan,
        ]);

        return redirect()->route('surat-pesanan.form-barang', $id)->with('success', 'Kelengkapan disimpan. Silakan masukkan rincian barang!');
    }

    public function formBarang($id)
    {
        $surat = SuratPesanan::findOrFail($id);
        $satuans = Satuan::all(); 

        return view('surat_pesanan.uraian.form_barang', compact('surat', 'satuans'));
    }

    public function storeBarang(Request $request, $id)
    {
        $harga_bersih = str_replace('.', '', $request->harga_satuan);
        $subtotal = $request->qty * $harga_bersih;

        SuratPesananBarang::create([
            'surat_pesanan_id' => $id, 
            'nama_barang'      => $request->nama_barang,
            'qty'              => $request->qty,
            'satuan'           => $request->satuan,
            'spesifikasi'      => $request->spesifikasi,
            'harga_satuan'     => $harga_bersih,
            'subtotal'         => $subtotal, 
        ]);

        return redirect()->route('surat-pesanan.tabel-barang', $id)->with('success', 'Barang berhasil ditambahkan!');
    }

    public function tabelBarang($id)
    {
        $surat = SuratPesanan::with('barangs')->findOrFail($id);

        return view('surat_pesanan.uraian.tabel_barang', compact('surat'));
    }

    public function destroyBarang($id)
    {
        $barang = SuratPesananBarang::findOrFail($id);
        $suratId = $barang->surat_pesanan_id; 
        
        $barang->delete();

        return redirect()->route('surat-pesanan.tabel-barang', $suratId)->with('success', 'Item barang berhasil dihapus dari keranjang.');
    }

    public function editBarang($id)
{
    $barang = SuratPesananBarang::findOrFail($id);
    $satuans = Satuan::all(); 
    
    return view('surat_pesanan.uraian.edit_barang_item', compact('barang', 'satuans'));
}

public function updateBarang(Request $request, $id)
{
    $barang = SuratPesananBarang::findOrFail($id);
    
    $harga_bersih = str_replace('.', '', $request->harga_satuan);
    $subtotal = $request->qty * $harga_bersih;

    $barang->update([
        'nama_barang'  => $request->nama_barang,
        'qty'          => $request->qty,
        'satuan'       => $request->satuan,
        'spesifikasi'  => $request->spesifikasi,
        'harga_satuan' => $harga_bersih,
        'subtotal'     => $subtotal, 
    ]);

    return redirect()->route('surat-pesanan.tabel-barang', $barang->surat_pesanan_id)->with('success', 'Rincian barang berhasil diperbarui!');
}
}