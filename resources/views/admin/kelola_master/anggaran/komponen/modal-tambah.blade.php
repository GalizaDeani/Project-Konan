<div id="addModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">➕ Tambah Komponen</h3>

<form action="{{ route('komponen.store') }}" method="POST">
@csrf

{{-- PROGRAM --}}
<div class="form-group mb-15">
<label>Program</label>

<select id="program_select" class="form-control">
<option value="">-- Pilih Program --</option>

@foreach($programs as $program)
<option value="{{ $program->id }}">
{{ $program->kode_program }} — {{ $program->uraian_program }}
</option>
@endforeach

</select>
</div>


{{-- KEGIATAN --}}
<div class="form-group mb-15">
<label>Kegiatan</label>

<select id="kegiatan_select" class="form-control" required>
<option value="">-- Pilih Kegiatan --</option>

@foreach($kegiatans as $kegiatan)
<option value="{{ $kegiatan->id }}"
data-program="{{ $kegiatan->program_id }}">

{{ $kegiatan->kode_lengkap }} — {{ $kegiatan->uraian_kegiatan }}

</option>
@endforeach

</select>
</div>


{{-- OUTPUT --}}
<div class="form-group mb-15">
<label>Output</label>

<select id="output_select" class="form-control" required>
<option value="">-- Pilih Output --</option>

@foreach($outputs as $output)
<option value="{{ $output->id }}"
data-kegiatan="{{ $output->kegiatan_id }}">

{{ $output->kode_lengkap }} — {{ $output->uraian_output }}

</option>
@endforeach

</select>
</div>


{{-- SUB OUTPUT (INI YANG BARU 🔥) --}}
<div class="form-group mb-15">
<label>Sub Output</label>

<select name="sub_output_id" id="sub_output_select" class="form-control" required>
<option value="">-- Pilih Sub Output --</option>

@foreach($subOutputs as $sub)
<option value="{{ $sub->id }}"
data-output="{{ $sub->output_id }}">

{{ $sub->kode_lengkap }} — {{ $sub->uraian_sub_output }}

</option>
@endforeach

</select>
</div>


{{-- KODE --}}
<div class="form-group mb-15">
<label>Kode Komponen</label>

<input type="text"
name="kode_komponen"
class="form-control"
required
placeholder="Contoh : 001">
</div>


{{-- URAIAN --}}
<div class="form-group mb-20">
<label>Uraian Komponen</label>

<input type="text"
name="uraian_komponen"
class="form-control"
required
placeholder="Masukkan uraian komponen">
</div>


<div class="modal-actions">

<button type="submit" class="btn btn-primary">
Simpan
</button>

<button type="button"
onclick="closeAddModal()"
class="btn btn-secondary">
Batal
</button>

</div>

</form>

</div>
</div>