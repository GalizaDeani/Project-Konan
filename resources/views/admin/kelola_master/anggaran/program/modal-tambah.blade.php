<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <h3 class="modal-title">➕ Tambah Program Baru</h3>

        <form action="{{ route('program.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-15">
                <label>Kode Program</label>
                <input type="text" 
                       name="kode_program" 
                       class="form-control" 
                       required 
                       placeholder="Contoh: 054.01">
            </div>
            
            <div class="form-group mb-20">
                <label>Uraian Program</label>
                <input type="text" 
                       name="uraian_program" 
                       class="form-control" 
                       required 
                       placeholder="Masukkan uraian program">
            </div>
            
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <button type="button"
                        onclick="closeAddModal()"
                        class="btn btn-secondary btn-cancel">
                    Batal
                </button>
            </div>

        </form>
    </div>
</div>