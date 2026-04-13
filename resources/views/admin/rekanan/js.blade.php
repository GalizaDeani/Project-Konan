@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const updateRouteBase = "{{ route('rekanan.update', ':id') }}";

    function openAddModal() {
        document.getElementById('addModal').style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }

    window.openAddModal = openAddModal;
    window.closeAddModal = closeAddModal;

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {

            const id = this.dataset.id;

            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_alamat').value = this.dataset.alamat;
            document.getElementById('edit_bidang').value = this.dataset.bidang;
            document.getElementById('edit_npwp').value = this.dataset.npwp;
            document.getElementById('edit_pj').value = this.dataset.pj;
            document.getElementById('edit_jabatan').value = this.dataset.jabatan;
            document.getElementById('edit_telp').value = this.dataset.telp;
            document.getElementById('edit_bank').value = this.dataset.bank;
            document.getElementById('edit_rekening').value = this.dataset.rekening;

            document.getElementById('editForm').action = updateRouteBase.replace(':id', id);

            document.getElementById('editModal').style.display = 'flex';
        });
    });

    window.closeEditModal = function() {
        document.getElementById('editModal').style.display = 'none';
    }

    // SEARCH
    window.searchTable = function() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#rekananTable tbody tr");

        rows.forEach(row => {
            let nama = row.children[1].textContent.toLowerCase();
            row.style.display = nama.includes(input) ? "" : "none";
        });
    }

});
</script>
@endpush