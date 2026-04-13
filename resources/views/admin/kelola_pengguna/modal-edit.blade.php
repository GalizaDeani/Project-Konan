<div id="editModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">✏️ Edit Data Pengguna</h3>
        <form id="editForm" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-15">
                <label>Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>
            <div class="form-group mb-15">
                <label>NIP</label>
                <input type="text" name="nip" id="edit_nip" class="form-control" required>
            </div>
            <div class="form-group mb-15">
                <label>Username</label>
                <input type="text" name="username" id="edit_username" class="form-control" required>
            </div>
            <div class="form-group mb-15">
                <label>Role</label>
                <select name="role" id="edit_role" class="form-control" required>
                    <option value="user">User Biasa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group mb-20">
                <label>Password Baru <small class="text-muted">(Opsional)</small></label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>