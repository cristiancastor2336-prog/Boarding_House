document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdownMenu = this.nextElementSibling;

            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                if (menu !== dropdownMenu) {
                    menu.classList.remove('show');
                }
            });

            dropdownMenu.classList.toggle('show');
        });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    });

    const viewButtons = document.querySelectorAll('.view-details-btn');
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const viewPropertyTitle = document.getElementById('viewPropertyTitle');
    const viewTenantName = document.getElementById('viewTenantName');
    const viewRoom = document.getElementById('viewRoom');
    const viewTotalPrice = document.getElementById('viewTotalPrice');
    const viewCheckin = document.getElementById('viewCheckin');

    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const title = this.getAttribute('data-title');
            const tenant = this.getAttribute('data-tenant');
            const totalprice = this.getAttribute('data-totalprice');
            const room = this.getAttribute('data-room');
            const checkin = this.getAttribute('data-checkin');

            viewPropertyTitle.value = title;
            viewTenantName.value = tenant;
            viewTotalPrice.value = totalprice;
            viewRoom.value = room;
            viewCheckin.value = checkin;

            viewModal.show();
        });
    });

    const editButtons = document.querySelectorAll('.edit-btn');
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const editModalPropertyTitle = document.getElementById('editModalPropertyTitle');
    const editModalTenantName = document.getElementById('editModalTenantName');
    const editBookingIdInput = document.getElementById('editBookingId');
    const editStatusSelect = document.getElementById('editStatus');
    const editCheckinInput = document.getElementById('editCheckin');
    const confirmEditBtn = document.getElementById('confirmEdit');
    const loadingOverlay = document.getElementById('loadingOverlay');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const tenant = this.getAttribute('data-tenant');
            const status = this.getAttribute('data-status');
            const checkin = this.getAttribute('data-checkin');

            editModalPropertyTitle.textContent = title;
            editModalTenantName.textContent = tenant;
            editBookingIdInput.value = id;

            if (status === 'Occupied') {
                editStatusSelect.innerHTML = '<option value="Occupied" selected>Occupied</option>';
                editStatusSelect.disabled = true;
            } else {
                editStatusSelect.innerHTML = `
                    <option value="Reserved" ${status === 'Reserved' ? 'selected' : ''}>Reserved</option>
                    <option value="Occupied" ${status === 'Occupied' ? 'selected' : ''}>Occupied</option>
                `;
                editStatusSelect.disabled = false;
            }

            editCheckinInput.value = checkin;

            editModal.show();
        });
    });

    confirmEditBtn.addEventListener('click', function() {
        const form = document.getElementById('editForm');
        if (form.checkValidity()) {
            loadingOverlay.style.display = 'flex';

            const formData = new FormData(form);

            fetch('landlord-php/update_status.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.style.display = 'none';

                    if (data.success) {
                        alert('Booking updated successfully!');

                        editModal.hide();

                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    loadingOverlay.style.display = 'none';

                    console.error('Error:', error);
                    alert('An error occurred while updating the booking.');
                });
        } else {
            form.reportValidity();
        }
    });

    const archiveButtons = document.querySelectorAll('.archive-btn');
    const archiveModal = new bootstrap.Modal(document.getElementById('archiveModal'));
    const modalPropertyTitle = document.getElementById('modalPropertyTitle');
    const modalTenantName = document.getElementById('modalTenantName');
    const bookingIdInput = document.getElementById('bookingId');
    const confirmArchiveBtn = document.getElementById('confirmArchive');

    archiveButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const tenant = this.getAttribute('data-tenant');

            modalPropertyTitle.textContent = title;
            modalTenantName.textContent = tenant;
            bookingIdInput.value = id;

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('archiveDate').value = today;

            archiveModal.show();
        });
    });

    confirmArchiveBtn.addEventListener('click', function() {
        const form = document.getElementById('archiveForm');
        if (form.checkValidity()) {
            loadingOverlay.style.display = 'flex';

            const formData = new FormData(form);

            fetch('landlord-php/archive_move.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    loadingOverlay.style.display = 'none';

                    if (data.success) {
                        alert('Booking archived successfully!');

                        archiveModal.hide();

                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    loadingOverlay.style.display = 'none';

                    console.error('Error:', error);
                    alert('An error occurred while archiving the booking.');
                });
        } else {
            form.reportValidity();
        }
    });
});