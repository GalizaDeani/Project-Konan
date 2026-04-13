<div id="editModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">✏️ Edit Sub Output</h3>

<form id="editForm" action="#" method="POST">
@csrf
@method('PUT')


<div class="form-group mb-15">

<label>Program</label>

<select id="edit_program_select" class="form-control">

<option value="">-- Pilih Program --</option>

@foreach($programs as $program)

<option value="{{ $program->id }}">
{{ $program->kode_program }} — {{ $program->uraian_program }}
</option>

@endforeach

</select>

</div>



<div class="form-group mb-15">

<label>Kegiatan</label>

<select id="edit_kegiatan_select" class="form-control" required>

<option value="">-- Pilih Kegiatan --</option>

@foreach($kegiatans as $kegiatan)

<option value="{{ $kegiatan->id }}"
data-program="{{ $kegiatan->program_id }}">

{{ $kegiatan->kode_lengkap }} — {{ $kegiatan->uraian_kegiatan }}

</option>

@endforeach

</select>

</div>



<div class="form-group mb-15">

<label>Output</label>

<select name="output_id" id="edit_output_select" class="form-control" required>

<option value="">-- Pilih Output --</option>

@foreach($outputs as $output)

<option value="{{ $output->id }}"
data-kegiatan="{{ $output->kegiatan_id }}">

{{ $output->kode_lengkap }} — {{ $output->uraian_output }}

</option>

@endforeach

</select>

</div>



<div class="form-group mb-15">

<label>Kode Sub Output</label>

<input type="text"
name="kode_sub_output"
id="edit_kode_sub_output"
class="form-control"
required>

</div>



<div class="form-group mb-20">

<label>Uraian Sub Output</label>

<input type="text"
name="uraian_sub_output"
id="edit_uraian_sub_output"
class="form-control"
required>

</div>



<div class="modal-actions">

<button type="submit" class="btn btn-primary">
Simpan Perubahan
</button>

<button type="button"
onclick="closeEditModal()"
class="btn btn-secondary">
Batal
</button>

</div>

</form>

</div>
</div>