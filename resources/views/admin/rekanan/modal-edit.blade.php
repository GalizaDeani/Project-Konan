<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Rekanan</h3>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-15">
                <label>Nama Perusahaan</label>
                <input type="text" id="edit_nama" name="nama_perusahaan" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>Alamat Perusahaan</label>
                <input type="text" id="edit_alamat" name="alamat_perusahaan" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>Bidang Kegiatan</label>
                <input type="text" id="edit_bidang" name="bidang_kegiatan" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>NPWP</label>
                <input type="text" id="edit_npwp" name="npwp" class="form-control">
            </div>

            <div class="form-group mb-15">
                <label>Penanggungjawab</label>
                <input type="text" id="edit_pj" name="penanggungjawab" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>Jabatan</label>
                <input type="text" id="edit_jabatan" name="jabatan" class="form-control">
            </div>

            <div class="form-group mb-15">
                <label>No Telpon / WA</label>
                <input type="text" id="edit_telp" name="no_telp" class="form-control">
            </div>

            <div class="form-group mb-15">
                <label>Nama Bank</label>
                <input type="text" id="edit_bank" name="nama_bank" class="form-control">
            </div>

            <div class="form-group mb-20">
                <label>Nomor Rekening</label>
                <input type="text" id="edit_rekening" name="no_rekening" class="form-control">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>

        </form>
    </div>
</div>