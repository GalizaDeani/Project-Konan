<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">➕ Tambah Penandatangan Baru</h3>
        
        <form action="{{ route('penandatangan.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-15">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required placeholder="Contoh: Dr. Budi Santoso, M.Pd">
            </div>

            <div class="form-group mb-15">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" required placeholder="Masukkan NIP">
            </div>

            <div class="form-group mb-20">
                <label>Jabatan</label>
                <select name="jabatan" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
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
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>