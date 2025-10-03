function fetchContacts() {
    $.ajax({
        url: '/apiRoute/contactRoute.php?action=getAll',
        method: 'GET',
        dataType: 'json',
        xhrFields: { withCredentials: true },
        success: function(response) {
            if (response.success) {
                renderContacts(response.contacts);
            } else {
                showMessage('Session expired or unauthorized.', true);
                window.location.href = '/frontend/login.php';
            }
        },
        error: function() {
            showMessage('Failed to fetch contacts.', true);
        }
    });
}

function renderContacts(contacts) {
    const container = $('#contactsContainer');
    container.empty();
    if (!contacts || contacts.length === 0) {
        container.append('<div>No contacts found.</div>');
    } else {
        contacts.forEach(contact => {
            container.append(`
                <div>
                    <strong>${contact.name}</strong> - ${contact.email} - ${contact.phone}
                    <button onclick="editContact(${contact.id}, '${escapeQuotes(contact.name)}', '${escapeQuotes(contact.email)}', '${escapeQuotes(contact.phone)}')">Edit</button>
                    <button onclick="deleteContact(${contact.id})">Delete</button>
                </div>
            `);
        });
    }
}

function escapeQuotes(str) {
    return String(str).replace(/'/g, "\\'");
}

// Add or update contact
$('#contactForm').on('submit', function(e) {
    e.preventDefault();
    const id = $('#contactId').val();
    const name = $('#contactName').val();
    const email = $('#contactEmail').val();
    const phone = $('#contactPhone').val();
    const action = id ? 'editContacts' : 'addContacts';
    $.ajax({
        url: `/apiRoute/contactRoute.php?action=${action}`,
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ id, name, email, phone }),
        success: function(response) {
            if (response.success) {
                fetchContacts();
                $('#contactForm')[0].reset();
                $('#contactId').val('');
                $('#saveContactBtn').text('Add Contact');
                $('#cancelEditBtn').hide();
                showMessage(response.message);
            } else {
                showMessage(response.message || 'Operation failed.', true);
            }
        }
    });
});

// Edit contact (populate form)
window.editContact = function(id, name, email, phone) {
    $('#contactId').val(id);
    $('#contactName').val(name);
    $('#contactEmail').val(email);
    $('#contactPhone').val(phone);
    $('#saveContactBtn').text('Update Contact');
    $('#cancelEditBtn').show();
};

// Cancel edit
$('#cancelEditBtn').on('click', function() {
    $('#contactForm')[0].reset();
    $('#contactId').val('');
    $('#saveContactBtn').text('Add Contact');
    $(this).hide();
});

// Delete contact
window.deleteContact = function(id) {
    if (confirm('Are you sure you want to delete this contact?')) {
        $.ajax({
            url: '/apiRoute/contactRoute.php?action=deleteContacts',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ id }),
            success: function(response) {
                if (response.success) {
                    fetchContacts();
                    showMessage(response.message);
                } else {
                    showMessage(response.message || 'Delete failed.', true);
                }
            }
        });
    }
};

function showMessage(msg, isError = false) {
    $('#message').text(msg).css('color', isError ? 'red' : 'green').show();
    setTimeout(() => { $('#message').fadeOut(); }, 3000);
}

$(document).ready(function() {
    fetchContacts();
});