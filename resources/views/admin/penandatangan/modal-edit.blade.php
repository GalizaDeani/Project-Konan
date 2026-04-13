<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Data Penandatangan</h3>
        
        <form id="editForm" action="#" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group mb-15">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="edit_nama" class="form-control" required>
            </div>

            <div class="form-group mb-15">
                <label>NIP</label>
                <input type="text" name="nip" id="edit_nip" class="form-control" required>
            </div>

            <div class="form-group mb-20">
                <label>Jabatan</label>
                <select name="jabatan" id="edit_jabatan" class="form-control" required>
                    <option value="" disabled>-- Pilih Jabatan --</option>
                    <option value="KPA">KPA</option>
                    <option value="PPK">PPK</option>
                    <option value="Ka Subag Umum">Ka Subag Umum</option>
                    <option value="PBJ">PBJ</option>
                    <option value="Ketua Tim PBJ">Ketua Tim PBJ</option>
                    <option value="Anggota Tim PBJ">Anggota Tim PBJ</option>
                    <option value="Bendahara">Bendahara</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>