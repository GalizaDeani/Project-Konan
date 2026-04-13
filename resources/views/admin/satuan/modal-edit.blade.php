<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Satuan</h3>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group mb-20">
                <label>Satuan</label>
                <input type="text" 
                       name="nama_satuan" 
                       id="edit_nama"
                       class="form-control" 
                       required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>