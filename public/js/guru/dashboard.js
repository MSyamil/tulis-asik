// LOGIC MODAL TAMBAH
function openAddModal() {
    const modal = document.getElementById('addModal');
    modal.classList.remove('opacity-0', 'pointer-events-none');
    document.body.classList.add('modal-active');
}
function closeAddModal() {
    const modal = document.getElementById('addModal');
    modal.classList.add('opacity-0', 'pointer-events-none');
    document.body.classList.remove('modal-active');
}

// LOGIC MODAL EDIT
function openEditModal(id, name) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    const input = document.getElementById('editNameInput');
    
    // Set Action URL form secara dinamis
    form.action = `/kelas/${id}`; 
    input.value = name;

    modal.classList.remove('opacity-0', 'pointer-events-none');
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('opacity-0', 'pointer-events-none');
}

// LOGIC MODAL DELETE
function openDeleteModal(id, name) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const textName = document.getElementById('deleteClassName');

    form.action = `/kelas/${id}`;
    textName.innerText = name;

    modal.classList.remove('opacity-0', 'pointer-events-none');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('opacity-0', 'pointer-events-none');
}