@extends('layouts.main')

@section('content')

<div class="page-container">
    <h1 class="page-title">KELENGKAPAN SURAT</h1>
    <p class="page-subtitle">Silakan lengkapi data dasar surat pesanan/kontrak di bawah ini.</p>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="form-card">
        {{-- Hanya ada SATU form pembuka di sini --}}
        <form action="{{ route('surat-pesanan.update-kelengkapan', $surat->id) }}" method="POST">
            @csrf
            @method('PUT') 

            <h4 class="section-title">Data Kelengkapan Surat</h4>

            <div class="form-group mb-15">
                <label>Nomor Surat Pesanan</label>
                <input type="text" name="nomor_surat_pesanan" class="form-control" value="{{ $surat->nomor_surat_pesanan }}" placeholder="Masukkan Nomor Surat...">
            </div>

            <div class="form-group mb-15">
                <label>Nama Penyedia (Perusahaan)</label>
                <select name="rekanan_id" id="rekanan_select" class="form-control" required>
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach($rekanans as $rekanan)
                        <option value="{{ $rekanan->id }}" 
                                data-alamat="{{ $rekanan->alamat_perusahaan }}"
                                data-pj="{{ $rekanan->penanggungjawab }}"
                                data-jabatan="{{ $rekanan->jabatan }}"
                                {{ $surat->rekanan_id == $rekanan->id ? 'selected' : '' }}>
                            {{ $rekanan->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Input Otomatis (Readonly) --}}
            <div class="form-group mb-15">
                <label>Alamat Penyedia</label>
                <input type="text" id="alamat_display" class="form-control" style="background-color: #f9fafb;" readonly>
            </div>

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Nama Penanggung Jawab</label>
                    <input type="text" id="pj_display" class="form-control" style="background-color: #f9fafb;" readonly>
                </div>
                <div class="form-group">
                    <label>Jabatan Penanggung Jawab</label>
                    <input type="text" id="jabatan_display" class="form-control" style="background-color: #f9fafb;" readonly>
                </div>
            </div>

            <hr class="divider">
            <h4 class="section-title">Waktu & Lokasi Pelaksanaan</h4>

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Tanggal Awal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ $surat->tgl_mulai }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ $surat->tgl_selesai }}">
                </div>
            </div>

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Jangka Waktu (Hari Kerja)</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="number" name="waktu_penyelesaian" class="form-control" style="width: 100px;" value="{{ $surat->waktu_penyelesaian }}">
                        <span class="text-muted">Hari Kerja</span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Lokasi Pekerjaan</label>
                    <input type="text" name="lokasi_pekerjaan" class="form-control" value="{{ $surat->lokasi_pekerjaan }}" placeholder="Contoh: BPS Kota Sukabumi">
                </div>
            </div>

            {{-- Hanya ada SATU kelompok tombol di bawah --}}
            <div class="form-actions" style="margin-top: 30px; text-align: right;">
                <a href="{{ route('surat-pesanan.index') }}" class="btn btn-secondary" style="margin-right: 10px;">Batal</a>
                <button type="submit" class="btn btn-primary">
                    Simpan & Lanjut Isi Barang ➔
                </button>
            </div>
            
        </form>
    </div>
</div>

{{-- Script Otomatisasi Input Readonly (Tetap harus dibawa agar kolom alamat otomatis terisi) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectRekanan = document.getElementById('rekanan_select');
        const displayAlamat = document.getElementById('alamat_display');
        const displayPJ = document.getElementById('pj_display');
        const displayJabatan = document.getElementById('jabatan_display');

        function updateDisplays() {
            if(!selectRekanan) return;
            const selectedOption = selectRekanan.options[selectRekanan.selectedIndex];
            
            if(selectedOption.value) {
                displayAlamat.value = selectedOption.getAttribute('data-alamat') || '';
                displayPJ.value = selectedOption.getAttribute('data-pj') || '';
                displayJabatan.value = selectedOption.getAttribute('data-jabatan') || '';
            } else {
                displayAlamat.value = '';
                displayPJ.value = '';
                displayJabatan.value = '';
            }
        }

        updateDisplays();
        if(selectRekanan) selectRekanan.addEventListener('change', updateDisplays);
    });
</script>

@endsection