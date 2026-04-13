@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Anggaran</h1>
    <p class="page-subtitle">Sub Komponen</p>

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
                    <img src="{{ asset('images/icons/search.png') }}" alt="Search" class="icon-sm">
                </span>

                <input type="text"
                       id="searchInput"
                       class="form-control search-input"
                       onkeyup="searchTable()"
                       placeholder="Cari kode sub komponen...">
            </div>

            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button"
                class="btn btn-primary btn-with-icon"
                onclick="openAddModal()">

            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Sub Komponen

        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">

        <table class="custom-table" id="subKomponenTable">

            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Sub Komponen</th>
                    <th>Uraian Sub Komponen</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($subKomponens as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $item->kode_lengkap }}</strong>
                    </td>

                    <td>
                        {{ $item->uraian_sub_komponen }}
                    </td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-action btn-edit"
                                data-id="{{ $item->id }}"
                                data-komponen="{{ $item->komponen_id }}"
                                data-kode="{{ $item->kode_sub_komponen }}"
                                data-uraian="{{ $item->uraian_sub_komponen }}">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">
                        </button>

                        {{-- DELETE --}}
                        <form action="{{ route('sub_komponen.destroy',$item->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus data ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-action">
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

@include('admin.kelola_master.anggaran.sub_komponen.modal-tambah')
@include('admin.kelola_master.anggaran.sub_komponen.modal-edit')
@include('admin.kelola_master.anggaran.sub_komponen.js')

@endsection