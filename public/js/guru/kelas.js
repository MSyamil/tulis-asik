// ADD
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

// EDIT
function openEditModal(id, name, gender) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    
    form.action = `/siswa/${id}`;
    document.getElementById('editName').value = name;
    
    // Set Radio Button Gender
    if(gender === 'L') document.getElementById('genderL').checked = true;
    else document.getElementById('genderP').checked = true;

    modal.classList.remove('opacity-0', 'pointer-events-none');
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('opacity-0', 'pointer-events-none');
}

// DELETE
function openDeleteModal(id, name) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    
    form.action = `/siswa/${id}`;
    document.getElementById('deleteName').innerText = name;

    modal.classList.remove('opacity-0', 'pointer-events-none');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('opacity-0', 'pointer-events-none');
}