@push('scripts')
<script>
    const updateRouteBase = "{{ route('kelola-pengguna.update', ':id') }}";

    function openAddModal() { document.getElementById('addModal').style.display = 'flex'; }
    function closeAddModal() { document.getElementById('addModal').style.display = 'none'; }
    function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_name').value = this.getAttribute('data-name');
            document.getElementById('edit_nip').value = this.getAttribute('data-nip');
            document.getElementById('edit_username').value = this.getAttribute('data-username');
            document.getElementById('edit_role').value = this.getAttribute('data-role');

            let actionUrl = updateRouteBase.replace(':id', id);
            document.getElementById('editForm').action = actionUrl;
            document.getElementById('editModal').style.display = 'flex';
        });
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('editModal')) closeEditModal();
        if (event.target == document.getElementById('addModal')) closeAddModal();
    }

    function searchTable() {
        let input = document.getElementById("searchInput");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("userTable");
        let tr = table.getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { 
            let tdName = tr[i].getElementsByTagName("td")[1]; 
            let tdNip = tr[i].getElementsByTagName("td")[2];
            let tdUsername = tr[i].getElementsByTagName("td")[3];
            
            if (tdName || tdNip || tdUsername) {
                totalCount++;
                let txtValueName = tdName ? (tdName.textContent || tdName.innerText) : "";
                let txtValueNip = tdNip ? (tdNip.textContent || tdNip.innerText) : "";
                let txtValueUsername = tdUsername ? (tdUsername.textContent || tdUsername.innerText) : "";
                
                if (txtValueName.toLowerCase().indexOf(filter) > -1 || 
                    txtValueNip.toLowerCase().indexOf(filter) > -1 ||
                    txtValueUsername.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    visibleCount++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
        
        const counter = document.getElementById("searchCount");
        counter.innerText = filter !== "" ? `Ditemukan ${visibleCount} dari ${totalCount} data` : "";
    }
</script>
@endpush