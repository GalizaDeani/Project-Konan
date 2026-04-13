@extends('layouts.main')

@section('content')
<div class="page-container">
    
    <h1 class="page-title">KERANJANG PESANAN</h1>
    <p class="page-subtitle">Daftar rincian barang/pekerjaan yang sudah Anda masukkan.</p>
    
    @if (session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- ACTION BAR (Pembungkus dikembalikan agar tombol rapi di kanan) --}}
    <div class="action-bar" style="justify-content: flex-end;">
        {{-- Rute diperbaiki agar kembali ke form input barang --}}
        <a href="{{ route('surat-pesanan.form-barang', $surat->id) }}" class="btn btn-primary btn-with-icon" style="text-decoration: none;">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm" style="filter: brightness(0) invert(1);">
            Tambah barang lagi
        </a>
    </div>

    {{-- TABLE CONTAINER --}}
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Nama Barang</th>
                    <th>Spesifikasi</th>
                    <th class="text-center">Qty</th>
                    <th style="text-align: right;">Harga</th>
                    <th style="text-align: right;">Total</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surat->barangs as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        
                        <td><strong>{{ $item->nama_barang }}</strong></td>
                        
                        <td>{{ $item->spesifikasi }}</td>
                        
                        <td class="text-center">{{ $item->qty }} {{ $item->satuan }}</td>
                        
                        <td style="text-align: right;">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        
                        <td style="text-align: right;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                        
                        {{-- KOLOM AKSI --}}
                        <td class="table-actions" style="justify-content: center; display: flex; gap: 5px; flex-wrap: wrap;">
                            
                            {{-- Tombol Edit --}}
                            <a href="{{ route('surat-pesanan.edit-barang', $item->id) }}" class="btn btn-secondary btn-action" title="Edit Barang">
                                <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('surat-pesanan.destroy-barang', $item->id) }}" method="POST" class="form-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $item->nama_barang }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" title="Hapus Barang">
                                    <img src="{{ asset('images/icons/trash.png') }}" alt="Hapus" class="icon-sm">
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-empty" style="padding: 30px;">
                            Keranjang masih kosong. Silakan tambah barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TOMBOL SELESAI --}}
    <div class="form-actions" style="margin-top: 30px; text-align: center;">
        <a href="{{ route('surat-pesanan.index') }}" class="btn btn-primary" style="width: auto; padding: 12px 40px; text-decoration: none;">
            ✅ Selesai & Kembali ke Menu Utama
        </a>
    </div>

</div>
@endsection