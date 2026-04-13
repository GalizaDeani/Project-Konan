@push('scripts')
<script>

document.addEventListener("DOMContentLoaded", function(){

// =============================
// MODAL TAMBAH
// =============================

window.openAddModal = function(){
    const modal = document.getElementById('addModal')
    if(modal) modal.style.display = 'flex'
}

window.closeAddModal = function(){
    const modal = document.getElementById('addModal')
    if(modal) modal.style.display = 'none'
}


// =============================
// MODAL EDIT
// =============================

window.closeEditModal = function(){
    const modal = document.getElementById('editModal')
    if(modal) modal.style.display = 'none'
}


// =============================
// EDIT OUTPUT
// =============================

const updateRouteBase = "{{ route('output.update', ':id') }}"

document.querySelectorAll('.btn-edit').forEach(button => {

button.addEventListener('click', function(){

let id = this.dataset.id
let program = this.dataset.program
let kegiatan = this.dataset.kegiatan
let kode = this.dataset.kode
let uraian = this.dataset.uraian

const programSelect = document.getElementById('edit_program_select')
const kegiatanSelect = document.getElementById('edit_kegiatan_select')
const kodeInput = document.getElementById('edit_kode_output')
const uraianInput = document.getElementById('edit_uraian_output')

if(programSelect) programSelect.value = program
if(kegiatanSelect) kegiatanSelect.value = kegiatan
if(kodeInput) kodeInput.value = kode
if(uraianInput) uraianInput.value = uraian

let actionUrl = updateRouteBase.replace(':id', id)
document.getElementById('editForm').action = actionUrl

document.getElementById('editModal').style.display = 'flex'

})

})

})


// =============================
// KLIK LUAR MODAL
// =============================

window.onclick = function(event){

if(event.target.classList.contains('modal-overlay')){

const addModal = document.getElementById('addModal')
const editModal = document.getElementById('editModal')

if(addModal) addModal.style.display = 'none'
if(editModal) editModal.style.display = 'none'

}

}


// =============================
// SEARCH TABLE
// =============================

function searchTable(){

let filter = document.getElementById("searchInput").value.toLowerCase()
let tr = document.getElementById("outputTable").getElementsByTagName("tr")

let visibleCount = 0
let totalCount = 0

for(let i=1;i<tr.length;i++){

let td = tr[i].getElementsByTagName("td")[1]

if(td){

totalCount++

if(td.textContent.toLowerCase().indexOf(filter) > -1){
tr[i].style.display = ""
visibleCount++
}else{
tr[i].style.display = "none"
}

}

}

document.getElementById("searchCount").innerText =
filter !== "" ? `Ditemukan ${visibleCount} dari ${totalCount} data` : ""

}

</script>
@endpush