<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Data DIPA</h3>
        <form id="editForm" action="#" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group mb-15">
                <label>Tahun Anggaran</label>
                <input type="text" name="tahun" id="edit_tahun" class="form-control" required>
            </div>
            
            <div class="form-group mb-15">
                <label>Nomor DIPA</label>
                <input type="text" name="no_dipa" id="edit_no_dipa" class="form-control" required>
            </div>
            
            <div class="form-group mb-20">
                <label>Tanggal DIPA</label>
                <input type="date" name="tanggal_dipa" id="edit_tanggal_dipa" class="form-control" required>
            </div>
            
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>