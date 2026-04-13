@push('scripts')
<script>
    const updateRouteBase = "{{ route('satuan.update', ':id') }}";

    // ================= TAMBAH =================
    function openAddModal() { 
        document.getElementById('addModal').style.display = 'flex'; 
    }

    function closeAddModal() { 
        document.getElementById('addModal').style.display = 'none'; 
    }

    // ================= EDIT =================
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {

            const id = this.getAttribute('data-id');

            // isi input satuan
            document.getElementById('edit_nama').value = this.getAttribute('data-nama');

            // set action
            let actionUrl = updateRouteBase.replace(':id', id);
            document.getElementById('editForm').action = actionUrl;

            // tampilkan modal
            document.getElementById('editModal').style.display = 'flex';
        });
    });

    function closeEditModal() { 
        document.getElementById('editModal').style.display = 'none'; 
    }

    // ================= KLIK LUAR MODAL =================
    window.onclick = function(event) {
        if (event.target.className === 'modal-overlay') {
            closeAddModal();
            closeEditModal();
        }
    }

    // ================= SEARCH =================
    function searchTable() {
        let filter = document.getElementById("searchInput").value.toLowerCase();
        let tr = document.getElementById("satuanTable").getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { 
            let tdSatuan = tr[i].getElementsByTagName("td")[1]; 

            if (tdSatuan) {
                totalCount++;

                if (tdSatuan.textContent.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    visibleCount++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }

        document.getElementById("searchCount").innerText = 
            filter !== "" 
            ? `Ditemukan ${visibleCount} dari ${totalCount} data` 
            : "";
    }
</script>
@endpush