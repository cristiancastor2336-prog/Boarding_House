<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord' || !isset($_SESSION['landlordid'])) {
    header("Location: tenant_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord | Add Property</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="landlord-style/add_property.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
</head>

<body style="background-color: #f4f4f4;">

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>
        <button class="rate" id="openFeedbackModal">
            <!-- <i class="fi fi-tr-feedback-review"></i> -->
        </button>
        <div class="user-profile">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1)); ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></span>
                <span class="user-role">Landlord</span>
            </div>
        </div>

    </header>

    <div class="modal-overlay" id="feedbackModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Feedback & Reviews</h5>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-columns">
                    <div class="add-review-col">
                        <div class="card p-4 add-review">
                            <h5>Add a Review</h5>
                            <form action="landlord-php/landlord_feedback.php" method="POST">
                                <div class="form-group">
                                    <label>Add Your Rating</label>
                                    <div class="star-input">
                                        <input type="radio" id="star5" name="rating" value="5" checked>
                                        <label for="star5"><i class="bx bxs-star"></i></label>
                                        <input type="radio" id="star4" name="rating" value="4">
                                        <label for="star4"><i class="bx bxs-star"></i></label>
                                        <input type="radio" id="star3" name="rating" value="3">
                                        <label for="star3"><i class="bx bxs-star"></i></label>
                                        <input type="radio" id="star2" name="rating" value="2">
                                        <label for="star2"><i class="bx bxs-star"></i></label>
                                        <input type="radio" id="star1" name="rating" value="1">
                                        <label for="star1"><i class="bx bxs-star"></i></label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="5" placeholder="Write your experience..." required></textarea>
                                </div>
                                <button type="submit" name="submit_feedback" class="btn submit-btn btn-block">Submit Review</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <aside class="sidebar">
        <ul class="menu">
            <li>
                <a href="landlord_dashboard.php">
                    <i class="fi fi-tr-house-window"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="landlord_profile.php">
                    <i class="fi fi-tr-user-gear"></i>
                    Manage
                </a>
            </li>
            <li>
                <a href="landlord_record.php">
                    <i class="fi fi-tr-legal"></i>
                    Records
                </a>
            </li>
            <li>
                <a href="my_property.php">
                    <i class="fi fi-tr-house-building"></i>
                    My Properties
                </a>
            </li>
            <li>
                <a href="add_property.php" class="active">
                    <i class="fi fi-tr-add"></i>
                    Add Property
                </a>
            </li>

            <li>
                <a href="landlord_subscription.php">
                    <i class="fi fi-tr-subscription"></i>
                    Subscription
                </a>
            </li>

            <li>
                <a href="landlord_review.php">
                    <i class="fi fi-tr-user-experience"></i>
                    Reviews
                </a>
            </li>

            <li>
                <!-- <a href="landlord_rate.php">
                    <i class="fi fi-tr-feedback-review"></i>
                    Rate Us
                </a> -->
            </li>
        </ul>
        <a style="text-decoration: none; bottom: 0px; position: absolute;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            Logout
        </a>
    </aside>

    <section class="content mt-4">
        <h2>New Property</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> mt-3">
                <?= $_SESSION['message'] ?>
            </div>
            <?php unset($_SESSION['message']);
            unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <form id="propertyForm" action="landlord-php/add_connection.php" method="POST" enctype="multipart/form-data">

            <div class="listing">
                <h5 class="mb-4 font-weight-bold">Basic Information</h5>
                <input type="hidden" name="landlordid" value="<?= $_SESSION['landlordid'] ?>">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" placeholder="Property Title" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="type">Type</label>
                        <select name="type" id="type" required>
                            <option value="" disabled selected>Select Property Type</option>
                            <option>Bed Space</option>
                            <option>Family Room</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Property Description"></textarea>
                </div>

                <div class="form-group">
                    <label for="bed">Beds</label>
                    <input type="number" name="bed" id="bed" placeholder="1" required>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="rooms">Rooms</label>
                        <input type="number" name="rooms" id="rooms" placeholder="1" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="price">Price</label>
                        <input type="text" name="price" id="price" placeholder="Monthly Price" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="lot">Lot Area</label>
                        <input type="text" name="lot" id="lot" placeholder="Sqft" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="room">Room Area</label>
                        <input type="text" name="room" id="room" placeholder="Sqft" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" placeholder="Your Boarding House Location" required>
                </div>
            </div>

            <div class="listing">
                <h5 class="mb-4 font-weight-bold">Room Amenities</h5>
                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="feature1">Feature 1</label>
                        <select name="feature1" id="feature1" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="feature2">Feature 2</label>
                        <select name="feature2" id="feature2" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="feature3">Feature 3</label>
                        <select name="feature3" id="feature3" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="feature4">Feature 4</label>
                        <select name="feature4" id="feature4" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="feature5">Feature 5</label>
                        <select name="feature5" id="feature5" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="feature6">Feature 6</label>
                        <select name="feature6" id="feature6" required>
                            <option>No Property Selected</option>
                            <option>Aircon</option>
                            <option>Fan</option>
                            <option>Bathtub</option>
                            <option>WiFi</option>
                            <option>Private CR</option>
                            <option>TV</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="listing">
                <h5 class="mb-4 font-weight-bold">Media</h5>

                <div class="form-group">
                    <label for="featured">Featured</label><br>
                    <img id="featuredPreview" class="image-preview" alt="Featured Preview">
                    <label class="custom-file-upload">
                        <input type="file" name="featured" id="featured" accept="image/*" required>
                        Upload Image
                    </label>
                </div>

                <div class="form-group">
                    <label for="gallery">Gallery</label><br>
                    <img id="galleryPreview" class="image-preview" alt="Gallery Preview">
                    <label class="custom-file-upload">
                        <input type="file" name="gallery" id="gallery" accept="image/*" required>
                        Upload Images
                    </label>
                </div>

                <div class="form-group">
                    <label for="permit">Permit</label><br>
                    <img id="permitPreview" class="image-preview" alt="Permit Preview">
                    <label class="custom-file-upload">
                        <input type="file" name="permit" id="permit" accept="image/*" required>
                        Upload Image
                    </label>
                </div>
            </div>

            <div class="listing">
                <h5 class="mb-4 font-weight-bold">Property Location</h5>

                <div class="map-container" id="propertyMap"></div>
                <div class="coordinates-display mt-3">
                    Latitude: <span id="latitudeDisplay">11.0525</span>,
                    Longitude: <span id="longitudeDisplay">122.4750</span>
                </div>
                <input type="hidden" name="latitude" id="latitude" value="11.0525">
                <input type="hidden" name="longitude" id="longitude" value="122.4750">
            </div>

            <div class="button-container" style="margin-left: 40px; margin-bottom: 40px;">
                <button name="addproperty" type="submit">Add Property</button>
            </div>

        </form>
    </section>

    <script>
        function previewImage(inputId, imgId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(imgId);
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    preview.style.display = "block";
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.style.display = "none";
                    preview.removeAttribute("src");
                }
            });
        }

        previewImage("featured", "featuredPreview");
        previewImage("gallery", "galleryPreview");
        previewImage("permit", "permitPreview");
    </script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="landlord-js/add_property.js"></script>

    <script src="landlord-js/feedback_modal.js"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>