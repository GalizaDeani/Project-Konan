@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Penandatangan</h1>
    <p class="page-subtitle">Tambah, pantau, dan kelola data pejabat atau penandatangan dokumen.</p>

    {{-- Alert --}}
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
                       onkeyup="searchTable()" 
                       placeholder="Cari nama atau NIP...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm">
            Tambah Penandatangan
        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <table class="custom-table" id="dataTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Nama Penandatangan</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penandatangan as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td>{{ $item->nip }}</td>

                    <td>
                        <span class="badge badge-admin">
                            {{ $item->jabatan }}
                        </span>
                    </td>

                    <td class="table-actions">
                        
                        {{-- EDIT --}}
                        <button type="button" 
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama }}"
                                data-nip="{{ $item->nip }}"
                                data-jabatan="{{ $item->jabatan }}"
                                title="Edit">
                            <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                        </button>

                        {{-- HAPUS --}}
                        <form action="{{ route('penandatangan.destroy', $item->id) }}" 
                              method="POST" 
                              class="m-0" 
                              onsubmit="return confirm('Yakin ingin menghapus data penandatangan ini?')">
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
                        Belum ada data penandatangan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@include('admin.penandatangan.modal-tambah')
@include('admin.penandatangan.modal-edit')
@include('admin.penandatangan.js')

@endsection