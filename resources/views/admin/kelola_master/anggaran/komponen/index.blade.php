@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Anggaran</h1>
    <p class="page-subtitle">Komponen</p>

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
                       placeholder="Cari kode komponen...">

            </div>

            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button"
                class="btn btn-primary btn-with-icon"
                onclick="openAddModal()">

            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Komponen

        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">

        <table class="custom-table" id="komponenTable">

            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Komponen</th>
                    <th>Uraian Komponen</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($komponens as $komponen)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        <strong>{{ $komponen->kode_lengkap }}</strong>
                    </td>

                    <td>
                        {{ $komponen->uraian_komponen }}
                    </td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $komponen->id }}"
                                data-sub_output="{{ $komponen->sub_output_id }}"
                                data-kode="{{ $komponen->kode_komponen }}"
                                data-uraian="{{ $komponen->uraian_komponen }}">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">

                        </button>

                        {{-- DELETE --}}
                        <form action="{{ route('komponen.destroy',$komponen->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus komponen ini?')">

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
                        Belum ada data komponen
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('admin.kelola_master.anggaran.komponen.modal-tambah')
@include('admin.kelola_master.anggaran.komponen.modal-edit')
@include('admin.kelola_master.anggaran.komponen.js')

@endsection