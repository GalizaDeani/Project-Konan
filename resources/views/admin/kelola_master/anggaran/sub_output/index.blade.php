@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">Kelola Master Anggaran</h1>
    <p class="page-subtitle">Sub Output</p>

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
                       placeholder="Cari kode sub output...">

            </div>

            <span id="searchCount" class="search-count"></span>
        </div>

        {{-- BUTTON TAMBAH --}}
        <button type="button"
                class="btn btn-primary btn-with-icon"
                onclick="openAddModal()">

            <img src="{{ asset('images/icons/tambah.png') }}" class="icon-sm">
            Tambah Sub Output

        </button>

    </div>

    {{-- TABLE --}}
    <div class="table-container">

        <table class="custom-table" id="subOutputTable">

            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Kode Sub Output</th>
                    <th>Uraian Sub Output</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($subOutputs as $sub)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        <strong>{{ $sub->kode_lengkap }}</strong>
                    </td>

                    <td>
                        {{ $sub->uraian_sub_output }}
                    </td>

                    <td class="table-actions">

                        {{-- EDIT --}}
                        <button type="button"
                                class="btn btn-secondary btn-edit btn-action"
                                data-id="{{ $sub->id }}"
                                data-program="{{ $sub->output->kegiatan->program_id }}"
                                data-kegiatan="{{ $sub->output->kegiatan_id }}"
                                data-output="{{ $sub->output_id }}"
                                data-kode="{{ $sub->kode_sub_output }}"
                                data-uraian="{{ $sub->uraian_sub_output }}">

                            <img src="{{ asset('images/icons/edit.png') }}" class="icon-sm">

                        </button>

                        {{-- DELETE --}}
                        <form action="{{ route('sub_output.destroy',$sub->id) }}"
                              method="POST"
                              class="m-0"
                              onsubmit="return confirm('Yakin hapus sub output ini?')">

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
                        Belum ada data sub output
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('admin.kelola_master.anggaran.sub_output.modal-tambah')
@include('admin.kelola_master.anggaran.sub_output.modal-edit')
@include('admin.kelola_master.anggaran.sub_output.js')

@endsection