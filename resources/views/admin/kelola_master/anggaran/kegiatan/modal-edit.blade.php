<div id="editModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">✏️ Edit Kegiatan</h3>

<form id="editForm" method="POST">

@csrf
@method('PUT')

<div class="form-group mb-15">

<label>Program</label>

<select name="program_id" id="edit_program_id" class="form-control" required>

<option value="">-- Pilih Program --</option>

@foreach($programs as $program)

<option value="{{ $program->id }}">
{{ $program->kode_program }} - {{ $program->uraian_program }}
</option>

@endforeach

</select>

</div>


<div class="form-group mb-15">

<label>Kode Kegiatan</label>

<input type="text"
id="edit_kode_kegiatan"
name="kode_kegiatan"
class="form-control"
required>

</div>


<div class="form-group mb-20">

<label>Uraian Kegiatan</label>

<input type="text"
id="edit_uraian_kegiatan"
name="uraian_kegiatan"
class="form-control"
required>

</div>


<div class="modal-actions">

<button type="submit" class="btn btn-primary">
Update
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