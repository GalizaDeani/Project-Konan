<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">➕ Tambah Rekanan</h3>

        <form action="{{ route('rekanan.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-15">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" required placeholder="Nama Perusahaan">
            </div>

            <div class="form-group mb-15">
                <label>Alamat Perusahaan</label>
                <input type="text" name="alamat_perusahaan" class="form-control" required placeholder="Alamat">
            </div>

            <div class="form-group mb-15">
                <label>Bidang Kegiatan</label>
                <input type="text" name="bidang_kegiatan" class="form-control" required placeholder="Bidang">
            </div>

            <div class="form-group mb-15">
                <label>NPWP</label>
                <input type="text" name="npwp" class="form-control" placeholder="NPWP">
            </div>

            <div class="form-group mb-15">
                <label>Penanggungjawab</label>
                <input type="text" name="penanggungjawab" class="form-control" required placeholder="Penanggungjawab">
            </div>

            <div class="form-group mb-15">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" placeholder="Jabatan">
            </div>

            <div class="form-group mb-15">
                <label>No Telpon / WA</label>
                <input type="text" name="no_telp" class="form-control" placeholder="No HP">
            </div>

            <div class="form-group mb-15">
                <label>Nama Bank</label>
                <input type="text" name="nama_bank" class="form-control" placeholder="Bank">
            </div>

            <div class="form-group mb-20">
                <label>Nomor Rekening</label>
                <input type="text" name="no_rekening" class="form-control" placeholder="Rekening">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>

        </form>
    </div>
</div>