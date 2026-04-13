<div id="addModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">

        <h3 class="modal-title">➕ Tambah Satuan</h3>

        <form action="{{ route('satuan.store') }}" method="POST">
            @csrf
            
            {{-- FORM GROUP --}}
            <div class="form-group mb-20">
                <label>Satuan</label>
                <input type="text" 
                       name="nama_satuan" 
                       class="form-control" 
                       required 
                       placeholder="Contoh: Lembar"
                       oninput="this.value = this.value.toUpperCase()">
            </div>

            {{-- ACTION BUTTON --}}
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