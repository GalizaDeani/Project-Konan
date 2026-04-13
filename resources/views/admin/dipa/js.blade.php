@push('scripts')
<script>
    const updateRouteBase = "{{ route('dipa.update', ':id') }}";

    function openAddModal() { document.getElementById('addModal').style.display = 'flex'; }
    function closeAddModal() { document.getElementById('addModal').style.display = 'none'; }

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_tahun').value = this.getAttribute('data-tahun');
            document.getElementById('edit_no_dipa').value = this.getAttribute('data-nodipa');
            document.getElementById('edit_tanggal_dipa').value = this.getAttribute('data-tanggal');

            let actionUrl = updateRouteBase.replace(':id', id);
            document.getElementById('editForm').action = actionUrl;
            document.getElementById('editModal').style.display = 'flex';
        });
    });

    function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }

    window.onclick = function(event) {
        if (event.target.className === 'modal-overlay') {
            closeAddModal();
            closeEditModal();
        }
    }

    function searchTable() {
        let filter = document.getElementById("searchInput").value.toLowerCase();
        let tr = document.getElementById("dipaTable").getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { 
            let tdNoDipa = tr[i].getElementsByTagName("td")[2]; 
            if (tdNoDipa) {
                totalCount++;
                if (tdNoDipa.textContent.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    visibleCount++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
        document.getElementById("searchCount").innerText = filter !== "" ? `Ditemukan ${visibleCount} dari ${totalCount} data` : "";
    }
</script>
@endpush