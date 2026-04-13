<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">📂 Tambah Template Baru</h3>
        
        <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group mb-15">
                <label>Kode Template</label>
                <input type="text" name="kode_template" class="form-control" required placeholder="Contoh: TPL-001">
            </div>
            
            <div class="form-group mb-15">
                <label>Nama Template</label>
                <input type="text" name="nama_template" class="form-control" required placeholder="Contoh: Surat Kontrak 2024">
            </div>

            <div class="form-group mb-15">
                <label>Jenis Dokumen</label>
                <select name="jenis_template" class="form-control" required>
                    <option value="" disabled {{ !$jenis ? 'selected' : '' }}>-- Pilih Jenis Dokumen --</option>
                    <option value="Kontrak" {{ (isset($jenis) && strtolower($jenis) == 'kontrak') ? 'selected' : '' }}>Surat Kontrak</option>
                    <option value="Pesanan" {{ (isset($jenis) && strtolower($jenis) == 'pesanan') ? 'selected' : '' }}>Surat Pesanan</option>
                </select>
            </div>

            <div class="form-group mb-20">
                <label>File Word (.docx)</label>
                <input type="file" name="file_template" class="form-control" required accept=".doc,.docx">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Upload Sekarang</button>
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary btn-cancel">Batal</button>
            </div>
        </form>
    </div>
</div>