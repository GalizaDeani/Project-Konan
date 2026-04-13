@push('scripts')
<script>
    const updateRouteBase = "{{ route('templates.update', ':id') }}";

    function openAddModal() {
        document.getElementById('addModal').style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            
            document.getElementById('edit_kode_template').value = this.getAttribute('data-kode');
            document.getElementById('edit_nama_template').value = this.getAttribute('data-nama');
            document.getElementById('edit_jenis_template').value = this.getAttribute('data-jenis');
            
            let actionUrl = updateRouteBase.replace(':id', id);
            document.getElementById('editForm').action = actionUrl;
            
            document.getElementById('editModal').style.display = 'flex';
        });
    });

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const editModal = document.getElementById('editModal');
        const addModal = document.getElementById('addModal');
        
        if (event.target == editModal) {
            closeEditModal();
        }
        if (event.target == addModal) {
            closeAddModal();
        }
    }

    function searchTable() {
        let input = document.getElementById("searchInput");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("templateTable");
        let tr = table.getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { 
            let tdKode = tr[i].getElementsByTagName("td")[1]; 
            let tdNama = tr[i].getElementsByTagName("td")[2];
            
            if (tdKode && tdNama) {
                totalCount++;
                let txtValueKode = tdKode.textContent || tdKode.innerText;
                let txtValueNama = tdNama.textContent || tdNama.innerText;
                
                if (txtValueKode.toLowerCase().indexOf(filter) > -1 || txtValueNama.toLowerCase().indexOf(filter) > -1) {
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