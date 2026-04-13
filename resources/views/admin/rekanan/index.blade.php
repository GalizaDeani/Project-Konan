@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Rekanan</h1>
    <p class="page-subtitle">Data daftar rekanan perusahaan.</p>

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
                       placeholder="Cari nama perusahaan...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- Tombol Tambah --}}
        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm"> 
            Tambah Rekanan
        </button>

    </div>

    {{-- TABLE DATA --}}
    <div class="table-container">
        <table class="custom-table" id="rekananTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Bidang Kegiatan</th>
                    <th>Penanggungjawab</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekanans as $rekanan)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> 
                    <td><strong>{{ $rekanan->nama_perusahaan }}</strong></td>
                    <td>{{ $rekanan->bidang_kegiatan }}</td>
                    <td>{{ $rekanan->penanggungjawab }}</td>
                    
                    <td class="table-actions">
                        
                        {{-- Edit --}}
                        <button type="button" 
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $rekanan->id }}"
                                data-nama="{{ $rekanan->nama_perusahaan }}"
                                data-alamat="{{ $rekanan->alamat_perusahaan }}"
                                data-bidang="{{ $rekanan->bidang_kegiatan }}"
                                data-npwp="{{ $rekanan->npwp }}"
                                data-pj="{{ $rekanan->penanggungjawab }}"
                                data-jabatan="{{ $rekanan->jabatan }}"
                                data-telp="{{ $rekanan->no_telp }}"
                                data-bank="{{ $rekanan->nama_bank }}"
                                data-rekening="{{ $rekanan->no_rekening }}"
                                title="Edit">
                            <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                        </button>

                        {{-- Hapus --}}
                        <form action="{{ route('rekanan.destroy', $rekanan->id) }}" 
                              method="POST" 
                              class="m-0" 
                              onsubmit="return confirm('Yakin hapus data rekanan ini?')">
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
                        Belum ada data rekanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@include('admin.rekanan.modal-tambah')
@include('admin.rekanan.modal-edit')
@include('admin.rekanan.js')

@endsection