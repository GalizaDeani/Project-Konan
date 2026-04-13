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
// EDIT DETIL 🔥
// =============================
const updateRouteBase = "{{ route('detil.update', ':id') }}"

document.querySelectorAll('.btn-edit').forEach(button => {

button.addEventListener('click', function(){

let id = this.dataset.id
let akun = this.dataset.akun
let kode = this.dataset.kode
let uraian = this.dataset.uraian

const akunSelect = document.getElementById('edit_akun_select')
const kodeInput = document.getElementById('edit_kode')
const uraianInput = document.getElementById('edit_uraian')

// SET VALUE
if(akunSelect) akunSelect.value = akun
if(kodeInput) kodeInput.value = kode
if(uraianInput) uraianInput.value = uraian

// SET ACTION
let actionUrl = updateRouteBase.replace(':id', id)
document.getElementById('editForm').action = actionUrl

document.getElementById('editModal').style.display = 'flex'

})

})


// =============================
// FILTER TAMBAH (CHAINING 🔥)
// =============================

// Program → Kegiatan
document.getElementById('program_select')?.addEventListener('change', function () {
filterOption('#kegiatan_select','program',this.value)
})

// Kegiatan → Output
document.getElementById('kegiatan_select')?.addEventListener('change', function () {
filterOption('#output_select','kegiatan',this.value)
})

// Output → Sub Output
document.getElementById('output_select')?.addEventListener('change', function () {
filterOption('#sub_output_select','output',this.value)
})

// Sub Output → Komponen
document.getElementById('sub_output_select')?.addEventListener('change', function () {
filterOption('#komponen_select','sub',this.value)
})

// Komponen → Sub Komponen
document.getElementById('komponen_select')?.addEventListener('change', function () {
filterOption('#sub_komponen_select','komponen',this.value)
})

// 🔥 Sub Komponen → Akun (TAMBAHAN PENTING)
document.getElementById('sub_komponen_select')?.addEventListener('change', function () {
filterOption('#akun_select','subkomponen',this.value)
})


// =============================
// FILTER EDIT (CHAINING 🔥)
// =============================

// Program → Kegiatan
document.getElementById('edit_program_select')?.addEventListener('change', function () {
filterOption('#edit_kegiatan_select','program',this.value)
})

// Kegiatan → Output
document.getElementById('edit_kegiatan_select')?.addEventListener('change', function () {
filterOption('#edit_output_select','kegiatan',this.value)
})

// Output → Sub Output
document.getElementById('edit_output_select')?.addEventListener('change', function () {
filterOption('#edit_sub_output_select','output',this.value)
})

// Sub Output → Komponen
document.getElementById('edit_sub_output_select')?.addEventListener('change', function () {
filterOption('#edit_komponen_select','sub',this.value)
})

// Komponen → Sub Komponen
document.getElementById('edit_komponen_select')?.addEventListener('change', function () {
filterOption('#edit_sub_komponen_select','komponen',this.value)
})

// 🔥 Sub Komponen → Akun
document.getElementById('edit_sub_komponen_select')?.addEventListener('change', function () {
filterOption('#edit_akun_select','subkomponen',this.value)
})


// =============================
// FUNCTION FILTER 🔥
// =============================
function filterOption(selector, attr, value){

let options = document.querySelectorAll(selector + ' option')

options.forEach(option => {

if(option.value === ""){
option.style.display = 'block'
return
}

option.style.display = option.dataset[attr] == value ? 'block' : 'none'

})

}


// =============================
// KLIK LUAR MODAL
// =============================
window.onclick = function(event){

if(event.target.classList.contains('modal-overlay')){

document.getElementById('addModal').style.display = 'none'
document.getElementById('editModal').style.display = 'none'

}

}


// =============================
// SEARCH TABLE (DETIL 🔥)
// =============================
window.searchTable = function(){

let filter = document.getElementById("searchInput").value.toLowerCase()
let tr = document.getElementById("detilTable").getElementsByTagName("tr")

let visible = 0
let total = 0

for(let i=1;i<tr.length;i++){

let td = tr[i].getElementsByTagName("td")[1]

if(td){

total++

if(td.textContent.toLowerCase().includes(filter)){
tr[i].style.display = ""
visible++
}else{
tr[i].style.display = "none"
}

}

}

document.getElementById("searchCount").innerText =
filter ? `Ditemukan ${visible} dari ${total} data` : ""

}

})

</script>
@endpush