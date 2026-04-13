<div id="addModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">➕ Tambah Output</h3>

<form action="{{ route('output.store') }}" method="POST">
@csrf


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



<div class="form-group mb-15">

<label>Kegiatan</label>

<select name="kegiatan_id" id="kegiatan_select" class="form-control" required>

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
class="form-control"
required
placeholder="Contoh : 001">

</div>



<div class="form-group mb-20">

<label>Uraian Output</label>

<input type="text"
name="uraian_output"
class="form-control"
required
placeholder="Masukkan uraian output">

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