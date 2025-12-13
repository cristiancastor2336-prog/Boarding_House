$('#editPropertyModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var propertyId = button.data('id');
    var propertyTitle = button.data('title');
    var propertyLocation = button.data('location');
    var propertyPrice = button.data('price');
    var propertyDescription = button.data('description');
    var propertyStatus = button.data('status');
    var propertyFeatured = button.data('featured');
    
    var modal = $(this);
    modal.find('#property_id').val(propertyId);
    modal.find('#edit_title').val(propertyTitle);
    modal.find('#edit_location').val(propertyLocation);
    modal.find('#edit_price').val(propertyPrice);
    modal.find('#edit_description').val(propertyDescription);
    modal.find('#edit_status').val(propertyStatus);
    
    var imageContainer = modal.find('#currentImageContainer');
    if (propertyFeatured) {
        imageContainer.html(`
            <img src="uploads/${propertyFeatured}" alt="${propertyTitle}" class="current-image">
            <p class="mt-2 text-muted">Current featured image</p>
        `);
    } else {
        imageContainer.html(`
            <div class="property-image-placeholder">
                <i class='bx bx-building-house' style="font-size: 2rem;"></i>
            </div>
            <p class="mt-2 text-muted">No featured image uploaded</p>
        `);
    }
    
    modal.find('#edit_featured').val('');
    modal.find('#featuredPreview').hide().attr('src', '');
});

$('#editPropertyForm').on('submit', function(e) {
    var price = parseFloat($('#edit_price').val());
    if (price < 0) {
        alert('Price cannot be negative!');
        e.preventDefault();
        return false;
    }
    return true;
});

$(document).ready(function() {
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
    
    $('#edit_featured').on('change', function() {
        const file = this.files[0];
        const preview = $('#featuredPreview');
        
        if (file) {
            const reader = new FileReader();
            preview.css("display", "block");
            
            reader.onload = function(e) {
                preview.attr("src", e.target.result);
            };
            reader.readAsDataURL(file);
        } else {
            preview.css("display", "none");
            preview.removeAttr("src");
        }
    });
});