<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">➕ Tambah DIPA Baru</h3>
        <form action="{{ route('dipa.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-15">
                <label>Tahun Anggaran</label>
                <input type="text" name="tahun" class="form-control" required placeholder="Contoh: 2024">
            </div>
            
            <div class="form-group mb-15">
                <label>Nomor DIPA</label>
                <input type="text" name="no_dipa" class="form-control" required placeholder="Masukkan nomor DIPA">
            </div>
            
            <div class="form-group mb-20">
                <label>Tanggal DIPA</label>
                <input type="date" name="tanggal_dipa" class="form-control" required>
            </div>
            
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>