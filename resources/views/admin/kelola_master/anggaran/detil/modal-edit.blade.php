<div id="editModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">✏️ Edit Detil</h3>

<form id="editForm" method="POST">
@csrf
@method('PUT')

{{-- PROGRAM --}}
<div class="form-group mb-15">
<label>Program</label>
<select id="edit_program_select" class="form-control">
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
<select id="edit_kegiatan_select" class="form-control">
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
<select id="edit_output_select" class="form-control">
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
<select id="edit_sub_output_select" class="form-control">
<option value="">-- Pilih Sub Output --</option>
@foreach($subOutputs as $s)
<option value="{{ $s->id }}" data-output="{{ $s->output_id }}">
{{ $s->kode_lengkap }} — {{ $s->uraian_sub_output }}
</option>
@endforeach
</select>
</div>

{{-- KOMPONEN --}}
<div class="form-group mb-15">
<label>Komponen</label>
<select id="edit_komponen_select" class="form-control">
<option value="">-- Pilih Komponen --</option>
@foreach($komponens as $k)
<option value="{{ $k->id }}" data-sub="{{ $k->sub_output_id }}">
{{ $k->kode_lengkap }} — {{ $k->uraian_komponen }}
</option>
@endforeach
</select>
</div>

{{-- SUB KOMPONEN --}}
<div class="form-group mb-15">
<label>Sub Komponen</label>
<select id="edit_sub_komponen_select" class="form-control">
<option value="">-- Pilih Sub Komponen --</option>
@foreach($subKomponens as $s)
<option value="{{ $s->id }}" data-komponen="{{ $s->komponen_id }}">
{{ $s->kode_lengkap }} — {{ $s->uraian_sub_komponen }}
</option>
@endforeach
</select>
</div>

{{-- ✅ AKUN --}}
<div class="form-group mb-15">
<label>Akun</label>
<select name="akun_id" id="edit_akun_select" class="form-control" required>
<option value="">-- Pilih Akun --</option>
@foreach($akuns as $a)
<option value="{{ $a->id }}" data-subkomponen="{{ $a->sub_komponen_id }}">
{{ $a->kode_lengkap }} — {{ $a->uraian_akun }}
</option>
@endforeach
</select>
</div>

{{-- KODE DETIL --}}
<div class="form-group mb-15">
<label>Kode Detil</label>
<input type="text"
id="edit_kode"
name="kode_detil"
class="form-control"
required>
</div>

{{-- URAIAN --}}
<div class="form-group mb-20">
<label>Uraian Detil</label>
<input type="text"
id="edit_uraian"
name="uraian"
class="form-control"
required>
</div>

<div class="modal-actions">
<button class="btn btn-primary">Update</button>
<button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
</div>

</form>

</div>
</div>