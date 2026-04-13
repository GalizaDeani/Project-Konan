<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">➕ Tambah Pengguna Baru</h3>
        <form action="{{ route('kelola-pengguna.store') }}" method="POST">
            @csrf
            <div class="form-group mb-15">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required placeholder="Contoh: Budi Santoso">
            </div>
            <div class="form-group mb-15">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" required placeholder="Masukkan NIP">
            </div>
            <div class="form-group mb-15">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan Username">
            </div>
            <div class="form-group mb-15">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
            </div>
            <div class="form-group mb-20">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Role --</option>
                    <option value="user">User Biasa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>