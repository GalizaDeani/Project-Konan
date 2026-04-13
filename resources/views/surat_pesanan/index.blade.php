@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">DAFTAR SURAT PESANAN</h1>
    <p class="page-subtitle">Kelola dan pantau daftar draft surat pesanan Anda di sini.</p>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ACTION BAR --}}
    <div class="action-bar">

        {{-- SEARCH --}}
        <div class="search-wrapper m-0">
            <div class="search-box">
                <span class="search-icon">
                    <img src="{{ asset('images/icons/search.png') }}" alt="Search" class="icon-sm">
                </span>
                <input type="text" 
                       id="searchInput" 
                       class="form-control search-input" 
                       placeholder="Cari judul surat atau nomor pesanan...">
            </div>
        </div>

        {{-- BUTTON TAMBAH --}}
        <a href="{{ route('surat-pesanan.create') }}" class="btn btn-primary btn-with-icon" style="text-decoration: none;">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm" style="filter: brightness(0) invert(1);">
            Tambah Pesanan
        </a>

    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <table class="custom-table" id="suratTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Nomor Surat Pesanan</th>
                    <th style="text-align: right;">Nilai (Rp)</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Looping data dari tabel surat_pesanans --}}
                @forelse ($suratPesanans as $surat)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> 
                    
                    <td><strong>{{ $surat->judul_pekerjaan }}</strong></td>

                    {{-- Menampilkan tanggal dari tgl_mulai --}}
                    <td>
                        @if($surat->tgl_mulai)
                            {{ \Carbon\Carbon::parse($surat->tgl_mulai)->translatedFormat('d F Y') }}
                        @else
                            <span class="text-danger" style="font-size: 0.85em;">Belum diatur</span>
                        @endif
                    </td>

                    {{-- Menampilkan nomor surat --}}
                    <td>
                        @if($surat->nomor_surat_pesanan)
                            {{ $surat->nomor_surat_pesanan }}
                        @else
                            <span class="text-danger" style="font-size: 0.85em;">Belum diatur</span>
                        @endif
                    </td>

                    {{-- Menampilkan total nilai penjumlahan otomatis dari tabel barang --}}
                    <td style="text-align: right; font-weight: bold; color: #047857;">
                        @if($surat->barangs->sum('subtotal') > 0)
                            Rp {{ number_format($surat->barangs->sum('subtotal'), 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="table-actions" style="justify-content: center; display: flex; gap: 5px; flex-wrap: wrap;">
                        
                        {{-- 1. TOMBOL EDIT ANGGARAN & TEMPLATE --}}
                        <a href="{{ route('surat-pesanan.edit-awal', $surat->id) }}" class="btn btn-secondary btn-action" title="Edit Anggaran, Judul & Template">
                            <img src="{{ asset('images/icons/edit.png') }}" alt="Edit Awal" class="icon-sm">
                        </a>

                        {{-- 2. TOMBOL HAPUS (Merah) --}}
                        <form action="{{ route('surat-pesanan.destroy', $surat->id) }}" method="POST" class="form-inline" onsubmit="return confirm('Yakin hapus surat pesanan ini beserta seluruh rincian barangnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action" title="Hapus Draft">
                                <img src="{{ asset('images/icons/trash.png') }}" alt="Hapus" class="icon-sm">
                            </button>
                        </form>

                        {{-- 3. TOMBOL INPUT KELENGKAPAN --}}
                        {{-- Jika nomor surat kosong tampilkan tombol Input --}}
                        @if(!$surat->nomor_surat_pesanan)
                            <a href="{{ route('surat-pesanan.edit-kelengkapan', $surat->id) }}" class="btn btn-secondary btn-action" title="Input uraian">
                                <img src="{{ asset('images/icons/tambah.png') }}" alt="Input" class="icon-sm">
                            </a>
                        @endif

                        {{-- 4. TOMBOL EDIT KELENGKAPAN --}}
                        {{-- Jika nomor surat sudah ada isinya tampilkan tombol Edit --}}
                        @if($surat->nomor_surat_pesanan)
                            <a href="{{ route('surat-pesanan.edit-kelengkapan', $surat->id) }}" class="btn btn-secondary btn-action" title="Edit uraian">
                                <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                            </a>
                        @endif
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-empty" style="padding: 30px;">
                        Belum ada data draft surat pesanan yang dibuat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection