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
// EDIT KOMPONEN
// =============================
const updateRouteBase = "{{ route('komponen.update', ':id') }}"

document.querySelectorAll('.btn-edit').forEach(button => {

button.addEventListener('click', function(){

let id = this.dataset.id
let sub_output = this.dataset.sub_output
let kode = this.dataset.kode
let uraian = this.dataset.uraian

const subOutputSelect = document.getElementById('edit_sub_output_select')
const kodeInput = document.getElementById('edit_kode_komponen')
const uraianInput = document.getElementById('edit_uraian_komponen')

// SET VALUE
if(subOutputSelect) subOutputSelect.value = sub_output
if(kodeInput) kodeInput.value = kode
if(uraianInput) uraianInput.value = uraian

// SET ACTION
let actionUrl = updateRouteBase.replace(':id', id)
document.getElementById('editForm').action = actionUrl

document.getElementById('editModal').style.display = 'flex'

})

})


// =============================
// FILTER TAMBAH
// =============================

// Program → Kegiatan
document.getElementById('program_select')?.addEventListener('change', function () {

let programId = this.value
let kegiatanOptions = document.querySelectorAll('#kegiatan_select option')

kegiatanOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.program == programId ? 'block' : 'none'

})

})

// Kegiatan → Output
document.getElementById('kegiatan_select')?.addEventListener('change', function () {

let kegiatanId = this.value
let outputOptions = document.querySelectorAll('#output_select option')

outputOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.kegiatan == kegiatanId ? 'block' : 'none'

})

})

// Output → Sub Output 🔥
document.getElementById('output_select')?.addEventListener('change', function () {

let outputId = this.value
let subOptions = document.querySelectorAll('#sub_output_select option')

subOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.output == outputId ? 'block' : 'none'

})

})


// =============================
// FILTER EDIT
// =============================

// Program → Kegiatan
document.getElementById('edit_program_select')?.addEventListener('change', function () {

let programId = this.value
let kegiatanOptions = document.querySelectorAll('#edit_kegiatan_select option')

kegiatanOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.program == programId ? 'block' : 'none'

})

})

// Kegiatan → Output
document.getElementById('edit_kegiatan_select')?.addEventListener('change', function () {

let kegiatanId = this.value
let outputOptions = document.querySelectorAll('#edit_output_select option')

outputOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.kegiatan == kegiatanId ? 'block' : 'none'

})

})

// Output → Sub Output (EDIT) 🔥
document.getElementById('edit_output_select')?.addEventListener('change', function () {

let outputId = this.value
let subOptions = document.querySelectorAll('#edit_sub_output_select option')

subOptions.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset.output == outputId ? 'block' : 'none'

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
let tr = document.getElementById("komponenTable").getElementsByTagName("tr")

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