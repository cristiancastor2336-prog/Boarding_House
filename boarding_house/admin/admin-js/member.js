function showPropertyDetail(property) {
    $('#modalTitle').val(property.title);
    $('#modalLocation').val(property.location);
    $('#modalType').val(property.type || 'Not specified');
    $('#modalPrice').val('₱' + parseFloat(property.property_price).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + '/month');
    $('#modalBalance').val('₱' + parseFloat(property.balance).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }));
    $('#modalStartDate').val(new Date(property.start_date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }));
    $('#modalDueDate').val(new Date(property.due_date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }));
    $('#modalStatus').val(property.status);
    $('#modalDescription').val(property.description || 'No description available.');

    $('#propertyDetailModal').modal('show');
}

function toggleDropdown(button) {
    const dropdown = button.nextElementSibling;
    dropdown.classList.toggle('show');
}

function updateStatus(approveid, action) {
    if (confirm(`Are you sure you want to update this property status to "${action}"? This will update both tables.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'admin-php/member_update.php';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'property_addid';
        idInput.value = approveid;
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = action;
        
        form.appendChild(idInput);
        form.appendChild(actionInput);
        document.body.appendChild(form);
        form.submit();
    }
}

document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
        if (!dropdown.parentElement.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const dropdowns = document.querySelectorAll('.dropdown-menu');
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }
});

$('#propertyDetailModal').on('show.bs.modal', function() {
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
        dropdown.classList.remove('show');
    });
});

$(document).ready(function() {
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
});