@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Program</h1>
    <p class="page-subtitle">Daftar Program Anggaran Badan Pusat Statistik.</p>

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
                       placeholder="Cari kode program...">
            </div>
            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button" class="btn btn-primary btn-with-icon" onclick="openAddModal()">
            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Program
        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <table class="custom-table" id="programTable">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Program</th>
                    <th>Uraian Program</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($programs as $program)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $program->kode_program }}</strong>
                    </td>

                    <td>
                        {{ $program->uraian_program }}
                    </td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $program->id }}"
                                data-kode="{{ $program->kode_program }}"
                                data-uraian="{{ $program->uraian_program }}"
                                title="Edit">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">
                        </button>

                        {{-- HAPUS --}}
                        <form action="{{ route('program.destroy',$program->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus data program ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-action"
                                    title="Hapus">

                                <img src="{{ asset('images/icons/trash.png') }}" class="icon-sm">
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center text-empty">
                        Belum ada data Program.
                    </td>
                </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>

@include('admin.kelola_master.anggaran.program.modal-tambah')
@include('admin.kelola_master.anggaran.program.modal-edit')
@include('admin.kelola_master.anggaran.program.js')

@endsection