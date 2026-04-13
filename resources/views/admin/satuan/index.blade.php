@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master</h1>
    <p class="page-subtitle">Satuan</p>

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
        
        <div class="search-wrapper m-0">
            <div class="search-box">
                <span class="search-icon">
                    <img src="{{ asset('images/icons/search.png') }}" class="icon-sm">
                </span>
                <input type="text" 
                       id="searchInput" 
                       class="form-control search-input" 
                       onkeyup="searchTable()" 
                       placeholder="Cari satuan...">
            </div>
        </div>

        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm"> 
            Tambah Satuan
        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Satuan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $item)
                <tr>
                    <td class="text-center">
                        {{ $data->firstItem() + $loop->index }}
                    </td>

                    <td><strong>{{ $item->nama_satuan }}</strong></td>

                    <td class="table-actions">
                        <button type="button" 
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_satuan }}">
                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">
                        </button>

                        <form action="{{ route('satuan.destroy', $item->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Yakin hapus data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action">
                                <img src="{{ asset('images/icons/trash.png') }}" class="icon-sm">
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="3" class="text-center text-empty">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- 🔥 PAGINATION MANUAL (NO SVG) --}}
        @if ($data->hasPages())
        <nav class="mt-3">
            <ul class="pagination justify-content-center">

                {{-- Previous --}}
                <li class="page-item {{ $data->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $data->previousPageUrl() }}">Previous</a>
                </li>

                {{-- Number --}}
                @for ($i = 1; $i <= $data->lastPage(); $i++)
                    <li class="page-item {{ $data->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $data->url($i) }}">{{ $i }}</a>
                    </li>
                @endfor

                {{-- Next --}}
                <li class="page-item {{ !$data->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $data->nextPageUrl() }}">Next</a>
                </li>

            </ul>
        </nav>
        @endif

    </div>

</div>

@include('admin.satuan.modal-tambah')
@include('admin.satuan.modal-edit')
@include('admin.satuan.js')

@endsection