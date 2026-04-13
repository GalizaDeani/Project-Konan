@extends('layouts.main')

@section('content')

<div class="page-container">

    <h1 class="page-title">CETAK</h1>
    <p class="page-subtitle">Daftar Kontrak/Surat Pesanan</p>

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>No Kontrak/Surat Pesanan</th>
                    <th>Tanggal Kontrak/Surat Pesanan</th>
                    <th>Judul Kontrak/Surat Pesanan</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suratPesanans as $surat)
                <tr>
                    
                    <td class="text-center">{{ $loop->iteration }}</td>
                    
                    <td>
                        @if($surat->nomor_surat_pesanan)
                            <strong>{{ $surat->nomor_surat_pesanan }}</strong>
                        @else
                            <span class="text-danger" style="font-size: 0.85em;">Belum diatur</span>
                        @endif
                    </td>

                    <td>
                        @if($surat->tgl_mulai)
                            {{ \Carbon\Carbon::parse($surat->tgl_mulai)->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>

                    <td><strong>{{ $surat->judul_pekerjaan }}</strong></td>
                    
                    <td class="table-actions" style="justify-content: center;">
                        @if($surat->nomor_surat_pesanan)
                            <a href="{{ route('surat-pesanan.cetak-word', $surat->id) }}" class="btn btn-secondary" title="Cetak ke MS Word" style="text-decoration: none;">
                                <i class="bi bi-printer"></i>
                            </a>
                        @else
                            <span class="text-muted text-muted-sm" style="font-style: italic;">Draft</span>
                        @endif
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-empty">
                        Belum ada data kontrak/surat pesanan yang dibuat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection