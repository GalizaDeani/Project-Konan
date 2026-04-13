@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Anggaran</h1>
    <p class="page-subtitle">Detil</p>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- ACTION BAR --}}
    <div class="action-bar">

        {{-- SEARCH --}}
        <div class="search-wrapper m-0">
            <div class="search-box">

                <span class="search-icon">
                    <img src="{{ asset('images/icons/search.png') }}" 
                         alt="Search" 
                         class="icon-sm">
                </span>

                <input type="text"
                       id="searchInput"
                       class="form-control search-input"
                       onkeyup="searchTable()"
                       placeholder="Cari kode detil...">

            </div>

            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button"
                class="btn btn-primary btn-with-icon"
                onclick="openAddModal()">

            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Detil

        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">

        <table class="custom-table" id="detilTable">

            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Detil</th>
                    <th>Uraian</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($detils as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        <strong>{{ $item->kode_lengkap }}</strong>
                    </td>

                    <td>
                        {{ $item->uraian }}
                    </td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-action btn-edit"
                                title="Edit Data"
                                data-id="{{ $item->id }}"
                                data-akun="{{ $item->akun_id }}"
                                data-kode="{{ $item->kode_detil }}"
                                data-uraian="{{ $item->uraian }}">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">
                        </button>

                        {{-- DELETE --}}
                        <form action="{{ route('detil.destroy',$item->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus detil ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-action" title="Hapus Data">
                                <img src="{{ asset('images/icons/trash.png') }}" class="icon-sm">
                            </button>

                        </form>

                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center text-empty">
                        Belum ada data
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- MODAL --}}
@include('admin.kelola_master.anggaran.detil.modal-tambah')
@include('admin.kelola_master.anggaran.detil.modal-edit')

{{-- JS --}}
@include('admin.kelola_master.anggaran.detil.js')

@endsection