@push('scripts')
<script>

document.addEventListener("DOMContentLoaded", function(){

const updateRouteBase = "{{ route('kegiatan.update', ':id') }}";

// ================= TAMBAH MODAL =================
window.openAddModal = function(){
    document.getElementById('addModal').style.display='flex';
}

window.closeAddModal = function(){
    document.getElementById('addModal').style.display='none';
}


// ================= EDIT MODAL =================
document.querySelectorAll('.btn-edit').forEach(button => {

    button.addEventListener('click', function(){

        const id = this.dataset.id;

        document.getElementById('edit_program_id').value = this.dataset.program;
        document.getElementById('edit_kode_kegiatan').value = this.dataset.kode;
        document.getElementById('edit_uraian_kegiatan').value = this.dataset.uraian;

        let actionUrl = updateRouteBase.replace(':id', id);

        document.getElementById('editForm').action = actionUrl;
        document.getElementById('editModal').style.display = 'flex';

    });

});

window.closeEditModal = function(){
    document.getElementById('editModal').style.display='none';
}


// ================= SEARCH =================
window.searchTable = function(){

let filter = document.getElementById("searchInput").value.toLowerCase();
let tr = document.getElementById("kegiatanTable").getElementsByTagName("tr");

for(let i=1;i<tr.length;i++){

let td = tr[i].getElementsByTagName("td")[2];

if(td){

if(td.textContent.toLowerCase().indexOf(filter)>-1){
tr[i].style.display="";
}else{
tr[i].style.display="none";
}

}

}

}

});

</script>
@endpush