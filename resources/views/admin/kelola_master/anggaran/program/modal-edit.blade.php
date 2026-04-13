<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Data Program</h3>

        <form id="editForm" action="#" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-15">
                <label>Kode Program</label>
                <input type="text" 
                       name="kode_program" 
                       id="edit_kode_program" 
                       class="form-control" 
                       required>
            </div>

            <div class="form-group mb-20">
                <label>Uraian Program</label>
                <input type="text" 
                       name="uraian_program" 
                       id="edit_uraian_program" 
                       class="form-control" 
                       required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <button type="button"
                        onclick="closeEditModal()"
                        class="btn btn-secondary btn-cancel">
                    Batal
                </button>
            </div>

        </form>
    </div>
</div>