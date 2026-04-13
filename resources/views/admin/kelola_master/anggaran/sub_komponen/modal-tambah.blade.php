<div id="addModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">➕ Tambah Sub Komponen</h3>

<form action="{{ route('sub_komponen.store') }}" method="POST">
@csrf

{{-- PROGRAM --}}
<div class="form-group mb-15">
<label>Program</label>
<select id="program_select" class="form-control">
<option value="">-- Pilih Program --</option>
@foreach($programs as $p)
<option value="{{ $p->id }}">
{{ $p->kode_program }} — {{ $p->uraian_program }}
</option>
@endforeach
</select>
</div>

{{-- KEGIATAN --}}
<div class="form-group mb-15">
<label>Kegiatan</label>
<select id="kegiatan_select" class="form-control">
<option value="">-- Pilih Kegiatan --</option>
@foreach($kegiatans as $k)
<option value="{{ $k->id }}" data-program="{{ $k->program_id }}">
{{ $k->kode_lengkap }} — {{ $k->uraian_kegiatan }}
</option>
@endforeach
</select>
</div>

{{-- OUTPUT --}}
<div class="form-group mb-15">
<label>Output</label>
<select id="output_select" class="form-control">
<option value="">-- Pilih Output --</option>
@foreach($outputs as $o)
<option value="{{ $o->id }}" data-kegiatan="{{ $o->kegiatan_id }}">
{{ $o->kode_lengkap }} — {{ $o->uraian_output }}
</option>
@endforeach
</select>
</div>

{{-- SUB OUTPUT --}}
<div class="form-group mb-15">
<label>Sub Output</label>
<select id="sub_output_select" class="form-control">
<option value="">-- Pilih Sub Output --</option>
@foreach($subOutputs as $s)
<option value="{{ $s->id }}" data-output="{{ $s->output_id }}">
{{ $s->kode_lengkap }} — {{ $s->uraian_sub_output }}
</option>
@endforeach
</select>
</div>

{{-- KOMPONEN (WAJIB 🔥) --}}
<div class="form-group mb-15">
<label>Komponen</label>
<select name="komponen_id" id="komponen_select" class="form-control" required>
<option value="">-- Pilih Komponen --</option>
@foreach($komponens as $k)
<option value="{{ $k->id }}" data-sub="{{ $k->sub_output_id }}">
{{ $k->kode_lengkap }} — {{ $k->uraian_komponen }}
</option>
@endforeach
</select>
</div>

{{-- KODE --}}
<div class="form-group mb-15">
<label>Kode Sub Komponen</label>
<input type="text"
name="kode_sub_komponen"
class="form-control"
required
placeholder="Contoh: 001">
</div>

{{-- URAIAN --}}
<div class="form-group mb-20">
<label>Uraian Sub Komponen</label>
<input type="text"
name="uraian_sub_komponen"
class="form-control"
required>
</div>

<div class="modal-actions">
<button class="btn btn-primary">Simpan</button>
<button type="button" onclick="closeAddModal()" class="btn btn-secondary">Batal</button>
</div>

</form>

</div>
</div>