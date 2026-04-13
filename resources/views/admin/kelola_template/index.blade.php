@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title"> Kelola Template {{ $jenis ? (strtolower($jenis) == 'pesanan' ? 'Surat Pesanan' : 'Surat Kontrak') : 'Surat' }}</h1>
    <p class="page-subtitle">Upload dan atur template dokumen (Word) untuk sistem.</p>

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

    <div class="action-bar">
        
        <div class="search-wrapper m-0">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="form-control search-input" onkeyup="searchTable()" placeholder="Cari nama template...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Upload" class="icon-sm">
            Tambah Template
        </button>

    </div>

    <div class="table-container">
        <table class="custom-table" id="templateTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Template</th>
                    <th>Nama Template</th>
                    <th>Jenis</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    
                    <td><strong>{{ $item->kode_template }}</strong></td>
                    
                    <td>
                        <strong>{{ $item->nama_template }}</strong><br>
                    </td>
                    
                    <td>
                        <span class="badge {{ $item->jenis_template == 'Kontrak' ? 'badge-kontrak' : 'badge-pesanan' }}">
                            {{ $item->jenis_template }}
                        </span>
                    </td>
                    
                    <td class="table-actions text-center">
                        <div style="display: flex; justify-content: center; gap: 8px;">

                            {{-- Tombol Download --}}
                            <a href="{{ route('templates.download', $item->id) }}" class="btn btn-secondary btn-action" title="Download">
                                <img src="{{ asset('images/icons/download.png') }}" alt="Download" class="icon-sm">
                            </a>

                            {{-- Tombol Edit --}}
                            <button type="button" 
                                    class="btn btn-secondary btn-action btn-edit"
                                    data-id="{{ $item->id }}"
                                    data-kode="{{ $item->kode_template }}"
                                    data-nama="{{ $item->nama_template }}"
                                    data-jenis="{{ $item->jenis_template }}"
                                    title="Edit">
                                <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                            </button>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('templates.destroy', $item->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin hapus template ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" title="Hapus">
                                    <img src="{{ asset('images/icons/trash.png') }}" alt="Hapus" class="icon-sm">
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-empty">Belum ada template yang diupload.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('admin.kelola_template.modal-tambah')
@include('admin.kelola_template.modal-edit')
@include('admin.kelola_template.js')

@endsection