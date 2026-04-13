@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Anggaran</h1>
    <p class="page-subtitle">Akun</p>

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
                       placeholder="Cari kode akun...">
            </div>

            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button"
                class="btn btn-primary btn-with-icon"
                onclick="openAddModal()">

            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Akun

        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">

        <table class="custom-table" id="akunTable">

            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Akun</th>
                    <th>Uraian Akun</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($akuns as $item)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $item->kode_lengkap }}</strong>
                    </td>

                    <td>{{ $item->uraian_akun }}</td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-action btn-edit"
                                data-id="{{ $item->id }}"
                                data-subkomponen="{{ $item->sub_komponen_id }}"
                                data-kode="{{ $item->kode_akun }}"
                                data-uraian="{{ $item->uraian_akun }}">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">
                        </button>

                        {{-- DELETE --}}
                        <form action="{{ route('akun.destroy',$item->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus akun ini?')">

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

{{-- MODAL --}}
@include('admin.kelola_master.anggaran.akun.modal-tambah')
@include('admin.kelola_master.anggaran.akun.modal-edit')

{{-- JS --}}
@include('admin.kelola_master.anggaran.akun.js')

@endsection