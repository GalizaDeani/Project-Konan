@extends('layouts.main')

@section('content')
<div class="page-container">
    <h1 class="page-title">INPUT BARANG</h1>
    <p class="page-subtitle">Masukkan detail barang/pekerjaan ke dalam keranjang pesanan.</p>

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="form-card">
        <form action="{{ route('surat-pesanan.store-barang', $surat->id) }}" method="POST">
            @csrf 

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Nama Barang/Pekerjaan</label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Buku Pedoman Pengawas" required>
                </div>
                
                <div class="form-group">
                    <label>Harga Satuan (Rp)</label>
                    <input type="number" name="harga_satuan" class="form-control" placeholder="Contoh: 15000" required>
                </div>
            </div>

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Qty (Jumlah)</label>
                    <input type="number" name="qty" class="form-control" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="satuan" class="form-control" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuans as $sat)
                            <option value="{{ $sat->nama_satuan }}">{{ $sat->nama_satuan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group mb-15">
                <label>Spesifikasi Barang</label>
                <textarea name="spesifikasi" class="form-control" rows="2" placeholder="Contoh: Kertas HVS 80gram, Cetak Berwarna..."></textarea>
            </div>

            <div class="form-actions" style="margin-top: 30px; text-align: right;">
                <a href="{{ route('surat-pesanan.edit-kelengkapan', $surat->id) }}" class="btn btn-secondary" style="margin-right: 10px;">⬅ Kembali</a>
                <button type="submit" class="btn btn-primary">
                    + Tambah ke Keranjang ➔
                </button>
            </div>
        </form>
    </div>

    {{-- Tombol jalan pintas jika ingin melihat isi keranjang tanpa menambah barang --}}
    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('surat-pesanan.tabel-barang', $surat->id) }}" style="color: #6b7280; text-decoration: underline; font-size: 14px;">
            Lewati & Lihat Keranjang ➔
        </a>
    </div>
</div>
@endsection