@extends('layouts.main')

@section('content')

<div class="page-container">
    <h1 class="page-title">PEMBUATAN SURAT PESANAN</h1>
    <p class="page-subtitle">edit Surat Pesanan</p>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="form-card">
        
        <form action="{{ route('surat-pesanan.update-awal', $surat->id) }}" method="POST">
        @csrf
        @method('PUT') 

            <h4 class="section-title">Pilih Anggaran</h4>

            {{-- Menghapus .form-grid dan menambahkan .mb-15 agar turun ke bawah dan berjarak rapi --}}
            <div>
                <div class="form-group mb-15">
                    <label>Program</label>
                    <select name="program_id" class="form-control" required>
                        <option value="">-- Pilih Program --</option>
                        @foreach($programs as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_program }} - {{ $item->uraian_program }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Kegiatan</label>
                    <select name="kegiatan_id" class="form-control" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        @foreach($kegiatans as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_kegiatan }} - {{ $item->uraian_kegiatan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Output</label>
                    <select name="output_id" class="form-control" required>
                        <option value="">-- Pilih Output --</option>
                        @foreach($outputs as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_output }} - {{ $item->uraian_output }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Sub Output</label>
                    <select name="sub_output_id" class="form-control" required>
                        <option value="">-- Pilih Sub Output --</option>
                        @foreach($subOutputs as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_sub_output }} - {{ $item->uraian_sub_output }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Komponen</label>
                    <select name="komponen_id" class="form-control" required>
                        <option value="">-- Pilih Komponen --</option>
                        @foreach($komponens as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_komponen }} - {{ $item->uraian_komponen }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Sub Komponen</label>
                    <select name="sub_komponen_id" class="form-control" required>
                        <option value="">-- Pilih Sub Komponen --</option>
                        @foreach($subKomponens as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_sub_komponen }} - {{ $item->uraian_sub_komponen }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Akun</label>
                    <select name="akun_id" class="form-control" required>
                        <option value="">-- Pilih Akun --</option>
                        @foreach($akuns as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_akun }} - {{ $item->uraian_akun }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-15">
                    <label>Detil</label>
                    <select name="detil_id" class="form-control" required>
                        <option value="">-- Pilih Detil --</option>
                        @foreach($detils as $item)
                            <option value="{{ $item->id }}">{{ $item->kode_detil }} - {{ $item->uraian }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="divider">

            <h4 class="section-title">Kelengkapan Dokumen</h4>
            
            <div class="form-group mb-20">
                <label>Judul Surat Pesanan</label>
                <input type="text" name="judul_pekerjaan" class="form-control" placeholder="Ketik judul pekerjaan..." required>
            </div>

            <div class="form-group">
                <label>Pilih Template</label>
                <select name="template_id" class="form-control" required>
                    <option value="">-- Silakan Pilih Template Surat --</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}">
                            {{ $template->kode_template }} - {{ $template->nama_template ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Draft
                </button>
            </div>
            
        </form>
    </div>
</div>

@endsection