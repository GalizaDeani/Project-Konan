<div id="editModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">✏️ Edit Output</h3>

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

<select name="kegiatan_id" id="edit_kegiatan_select" class="form-control" required>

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

<label>Kode Output</label>

<input type="text"
name="kode_output"
id="edit_kode_output"
class="form-control"
required>

</div>



<div class="form-group mb-20">

<label>Uraian Output</label>

<input type="text"
name="uraian_output"
id="edit_uraian_output"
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