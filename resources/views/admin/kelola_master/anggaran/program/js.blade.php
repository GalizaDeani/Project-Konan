@push('scripts')
<script>

const updateRouteBase = "{{ route('program.update', ':id') }}";

function openAddModal() { 
    document.getElementById('addModal').style.display = 'flex'; 
}

function closeAddModal() { 
    document.getElementById('addModal').style.display = 'none'; 
}

document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function() {

        const id = this.getAttribute('data-id');

        document.getElementById('edit_kode_program').value = this.getAttribute('data-kode');
        document.getElementById('edit_uraian_program').value = this.getAttribute('data-uraian');

        let actionUrl = updateRouteBase.replace(':id', id);
        document.getElementById('editForm').action = actionUrl;

        document.getElementById('editModal').style.display = 'flex';
    });
});

function closeEditModal() { 
    document.getElementById('editModal').style.display = 'none'; 
}

window.onclick = function(event) {
    if (event.target.className === 'modal-overlay') {
        closeAddModal();
        closeEditModal();
    }
}

function searchTable() {

    let filter = document.getElementById("searchInput").value.toLowerCase();
    let tr = document.getElementById("programTable").getElementsByTagName("tr");

    let visibleCount = 0;
    let totalCount = 0;

    for (let i = 1; i < tr.length; i++) {

        let tdKode = tr[i].getElementsByTagName("td")[1];

        if (tdKode) {

            totalCount++;

            if (tdKode.textContent.toLowerCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
                visibleCount++;
            } else {
                tr[i].style.display = "none";
            }

        }

    }

    document.getElementById("searchCount").innerText =
        filter !== "" ? `Ditemukan ${visibleCount} dari ${totalCount} data` : "";
}

</script>
@endpush