<div id="addModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">➕ Tambah Kegiatan</h3>

<form action="{{ route('kegiatan.store') }}" method="POST">

@csrf

<div class="form-group mb-15">

<label>Program</label>

<select name="program_id" class="form-control" required>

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
name="kode_kegiatan"
class="form-control"
required>

</div>


<div class="form-group mb-20">

<label>Uraian Kegiatan</label>

<input type="text"
name="uraian_kegiatan"
class="form-control"
required>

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