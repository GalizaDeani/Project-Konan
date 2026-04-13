<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Template Surat</h3>
        
        <form id="editForm" action="#" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group mb-15">
                <label>Kode Template</label>
                <input type="text" name="kode_template" id="edit_kode_template" class="form-control" required>
            </div>
            
            <div class="form-group mb-15">
                <label>Nama Template</label>
                <input type="text" name="nama_template" id="edit_nama_template" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>Jenis Dokumen</label>
                <select name="jenis_template" id="edit_jenis_template" class="form-control" required>
                    <option value="Kontrak">Surat Kontrak</option>
                    <option value="Pesanan">Surat Pesanan</option>
                </select>
            </div>

            <div class="form-group mb-20">
                <label>File Word (.docx) <small class="text-muted">(Kosongkan jika tidak ingin mengganti file)</small></label>
                <input type="file" name="file_template" class="form-control" accept=".doc,.docx">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>