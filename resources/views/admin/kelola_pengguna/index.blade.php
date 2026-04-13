@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Pengguna</h1>
    <p class="page-subtitle">Tambah, pantau, dan kelola akses pengguna aplikasi.</p>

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
                       placeholder="Cari nama, NIP, atau username...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" alt="Tambah" class="icon-sm">
            Tambah Pengguna
        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <table class="custom-table" id="userTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> 
                    
                    <td>
                        <strong>{{ $user->name }}</strong>
                        @if(Auth::id() == $user->id) 
                            <span class="badge badge-you">YOU</span>
                        @endif
                    </td>

                    <td>{{ $user->nip ?: '-' }}</td>
                    <td>{{ $user->username ?: '-' }}</td>

                    <td>
                        <span class="badge {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td class="table-actions">
                        @if(Auth::id() != $user->id)

                            {{-- EDIT --}}
                            <button type="button" 
                                    class="btn btn-secondary btn-action btn-edit"
                                    data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-nip="{{ $user->nip }}"
                                    data-username="{{ $user->username }}"
                                    data-role="{{ $user->role }}"
                                    title="Edit">
                                <img src="{{ asset('images/icons/edit.png') }}" alt="Edit" class="icon-sm">
                            </button>

                            {{-- HAPUS --}}
                            <form action="{{ route('kelola-pengguna.destroy', $user->id) }}" 
                                  method="POST" 
                                  class="form-inline" 
                                  onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action" title="Hapus">
                                    <img src="{{ asset('images/icons/trash.png') }}" alt="Hapus" class="icon-sm">
                                </button>
                            </form>

                        @else
                            <span class="text-muted-sm">(Sedang Login)</span>
                        @endif
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-empty">
                        Belum ada data pengguna.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@include('admin.kelola_pengguna.modal-tambah')
@include('admin.kelola_pengguna.modal-edit')
@include('admin.kelola_pengguna.js')

@endsection