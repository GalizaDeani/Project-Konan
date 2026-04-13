@extends('layouts.main')

@section('content')
<div class="page-container">
    <h1 class="page-title">EDIT BARANG</h1>
    <p class="page-subtitle">Ubah rincian spesifikasi atau harga barang di dalam keranjang pesanan.</p>

    <div class="form-card">
        <form action="{{ route('surat-pesanan.update-barang', $barang->id) }}" method="POST">
            @csrf 
            @method('PUT')

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Nama Barang/Pekerjaan</label>
                    <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
                </div>
                
                <div class="form-group">
                    <label>Harga Satuan (Rp)</label>
                    {{-- Menampilkan harga dengan format titik agar seragam --}}
                    <input type="text" name="harga_satuan" class="form-control" value="{{ number_format($barang->harga_satuan, 0, ',', '.') }}" required>
                </div>
            </div>

            <div class="form-grid mb-15">
                <div class="form-group">
                    <label>Qty (Jumlah)</label>
                    <input type="number" name="qty" class="form-control" value="{{ $barang->qty }}" min="1" required>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="satuan" class="form-control" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuans as $sat)
                            <option value="{{ $sat->nama_satuan }}" {{ $barang->satuan == $sat->nama_satuan ? 'selected' : '' }}>
                                {{ $sat->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group mb-15">
                <label>Spesifikasi Barang</label>
                {{-- Untuk textarea, value diletakkan di antara tag pembuka dan penutup --}}
                <textarea name="spesifikasi" class="form-control" rows="2" required>{{ $barang->spesifikasi }}</textarea>
            </div>

            <div class="form-actions" style="margin-top: 30px; text-align: right;">
                <a href="{{ route('surat-pesanan.tabel-barang', $barang->surat_pesanan_id) }}" class="btn btn-secondary" style="margin-right: 10px;">⬅ Batal</a>
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan ➔
                </button>
            </div>
        </form>
    </div>

</div>
@endsection