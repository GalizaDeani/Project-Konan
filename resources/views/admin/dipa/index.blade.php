@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola DIPA</h1>
    <p class="page-subtitle">Daftar Isian Pelaksanaan Anggaran Badan Pusat Statistik.</p>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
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

    {{-- SEARCH & TOMBOL TAMBAH --}}
    <div class="action-bar">
        
        {{-- Search Box --}}
        <div class="search-wrapper m-0">
            <div class="search-box">
                <span class="search-icon">
                    <img src="{{ asset('images/icons/search.png') }}" alt="Search" class="icon-sm">
                </span>
                <input type="text" 
                       id="searchInput" 
                       class="form-control search-input" 
                       onkeyup="searchTable()" 
                       placeholder="Cari nomor DIPA...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- Tombol Tambah --}}
        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm"> 
            Tambah DIPA
        </button>

    </div>

    {{-- TABLE DATA --}}
    <div class="table-container">
        <table class="custom-table" id="dipaTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Tahun</th>
                    <th>Nomor DIPA</th>
                    <th>Tanggal DIPA</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dipas as $dipa)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> 
                    <td><strong>{{ $dipa->tahun }}</strong></td>
                    <td>{{ $dipa->no_dipa }}</td>
                    <td>{{ \Carbon\Carbon::parse($dipa->tanggal_dipa)->translatedFormat('d F Y') }}</td>
                    
                    <td class="table-actions">
                        
                        {{-- Edit --}}
                        <button type="button" 
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $dipa->id }}"
                                data-tahun="{{ $dipa->tahun }}"
                                data-nodipa="{{ $dipa->no_dipa }}"
                                data-tanggal="{{ $dipa->tanggal_dipa }}"
                                title="Edit">
                            <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                        </button>

                        {{-- Hapus --}}
                        <form action="{{ route('dipa.destroy', $dipa->id) }}" 
                              method="POST" 
                              class="m-0" 
                              onsubmit="return confirm('Yakin hapus data DIPA ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action" title="Hapus">
                                <img src="{{ asset('images/icons/trash.png') }}" alt="Hapus" class="icon-sm">
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-empty">
                        Belum ada data DIPA.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@include('admin.dipa.modal-tambah')
@include('admin.dipa.modal-edit')
@include('admin.dipa.js')

@endsection