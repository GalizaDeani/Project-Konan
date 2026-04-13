<div id="addModal" class="modal-overlay" style="display:none;">

<div class="modal-box">

<h3 class="modal-title">➕ Tambah Sub Output</h3>

<form action="{{ route('sub_output.store') }}" method="POST">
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



<div class="form-group mb-15">

<label>Output</label>

<select name="output_id" id="output_select" class="form-control" required>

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
class="form-control"
required
placeholder="Contoh : 001">

</div>



<div class="form-group mb-20">

<label>Uraian Sub Output</label>

<input type="text"
name="uraian_sub_output"
class="form-control"
required
placeholder="Masukkan uraian sub output">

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