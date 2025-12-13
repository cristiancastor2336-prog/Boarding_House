<?php
// tenant_dashboard.php (or insert into your existing file)
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'tenant') {
    header("Location: tenant_login.php");
    exit();
}

include('../landlord/landlord-php/add_conn.php');
include('tenant-connection/dashboard_func.php');
include('tenant-connection/tenant-conn/conn.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Properties Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="tenant-style/dashboard.css?=v1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>


<body>
    <header class="simple-header">
        <div class="header-content">
            <div class="logo">
                <a href="dashboard.php">Lily Luxury</a>
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1)); ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></span>
                    <span class="user-role">Tenant</span>
                </div>
            </div>

            <button class="rate" id="openFeedbackModal">
                <i class="fi fi-tr-feedback-review"></i>
            </button>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class='bx bx-menu'></i>
            </button>

            <nav class="main-nav" id="mainNav">
                <ul>
                    <li class="blue"><a href="#" class="active">HOME</a></li>
                    <li class="blue"><a href="tenant_rental.php">RENTAL</a></li>
                    <li><a href="../logout.php" class="logout-link">LOGOUT</a></li>
                </ul>
            </nav>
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
                            <form action="tenant-connection/tenant_feedback.php" method="POST">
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

    <!-- first page -->
    <section class="first">
        <div class="map-background">
            <div id="map"></div>
        </div>
    </section>

    <!-- second page -->
    <section class="second">
        <h2>Discover Our Featured Boarding Rooms</h2>
        <p class="sub-title">Comfortable And Affordable Spaces Designed For Your Stay</p>

        <div class="properties-container">
            <div class="scroll-nav prev hidden">
                <i class='bx bx-chevron-left'></i>
            </div>

            <div class="properties-grid <?php echo count($properties) > 4 ? 'scrollable' : ''; ?>" id="propertiesGrid">
                <?php if (count($properties) > 0): ?>
                    <?php foreach ($properties as $property): ?>
                        <div class="property-card" id="property-<?php echo (int)$property['property_addid']; ?>">
                            <div class="property-image">
                                <div class="property-type-overlay"><?php echo htmlspecialchars($property['type'] ?? 'Property'); ?></div>

                                <?php
                                $all_images = $property['all_images'] ?? [];
                                $hasMultipleImages = count($all_images) > 1;

                                if ($hasMultipleImages):
                                ?>
                                    <div class="property-carousel" id="carousel-<?php echo (int)$property['property_addid']; ?>">
                                        <div class="carousel-images">
                                            <?php foreach ($all_images as $image): ?>
                                                <?php
                                                $image_path1 = "uploads/" . $image;
                                                $image_path2 = "../landlord/uploads/" . $image;
                                                $image_to_use = '';
                                                if (!empty($image) && file_exists($image_path1)) {
                                                    $image_to_use = $image_path1;
                                                } elseif (!empty($image) && file_exists($image_path2)) {
                                                    $image_to_use = $image_path2;
                                                } else {
                                                    $image_to_use = '';
                                                }
                                                ?>
                                                <div class="carousel-slide">
                                                    <?php if ($image_to_use): ?>
                                                        <a href="inquiry.php?id=<?php echo (int)$property['property_addid']; ?>">
                                                            <img src="<?php echo $image_to_use; ?>" alt="<?php echo htmlspecialchars($property['title']); ?>" class="carousel-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                            <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; background-color:#e9ecef; color:#6c757d; flex-direction:column;">
                                                                <i class='bx bx-building-house' style="font-size:2rem"></i>
                                                                <span>Image not available</span>
                                                            </div>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="inquiry.php?id=<?php echo (int)$property['property_addid']; ?>">
                                                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background-color:#e9ecef; color:#6c757d; flex-direction:column;">
                                                                <i class='bx bx-building-house' style="font-size:2rem"></i>
                                                                <span>No image available</span>
                                                            </div>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="carousel-nav">
                                            <button class="carousel-btn prev-btn" data-carousel="carousel-<?php echo (int)$property['property_addid']; ?>">
                                                <i class='bx bx-chevron-left'></i>
                                            </button>
                                            <button class="carousel-btn next-btn" data-carousel="carousel-<?php echo (int)$property['property_addid']; ?>">
                                                <i class='bx bx-chevron-right'></i>
                                            </button>
                                        </div>
                                        <div class="carousel-indicators">
                                            <?php for ($i = 0; $i < count($all_images); $i++): ?>
                                                <div class="carousel-indicator <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>" data-carousel="carousel-<?php echo (int)$property['property_addid']; ?>"></div>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                <?php else:
                                    $featured_image = $all_images[0] ?? '';
                                    $image_path1 = "uploads/" . $featured_image;
                                    $image_path2 = "../landlord/uploads/" . $featured_image;
                                    $image_to_use = '';

                                    if (!empty($featured_image) && file_exists($image_path1)) {
                                        $image_to_use = $image_path1;
                                    } elseif (!empty($featured_image) && file_exists($image_path2)) {
                                        $image_to_use = $image_path2;
                                    }
                                ?>
                                    <?php if ($image_to_use): ?>
                                        <a href="inquiry.php?id=<?php echo (int)$property['property_addid']; ?>">
                                            <img src="<?php echo $image_to_use; ?>" alt="<?php echo htmlspecialchars($property['title']); ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; background-color:#e9ecef; color:#6c757d; flex-direction:column;">
                                                <i class='bx bx-building-house' style="font-size:2rem"></i>
                                                <span>Image not available</span>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <a href="inquiry.php?id=<?php echo (int)$property['property_addid']; ?>">
                                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background-color:#e9ecef; color:#6c757d; flex-direction:column;">
                                                <i class='bx bx-building-house' style="font-size:2rem"></i>
                                                <span>No image available</span>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="property-details">
                                <h3 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h3>
                                <div class="property-location">
                                    <i class='bx bx-map'></i>
                                    <?php echo htmlspecialchars($property['location']); ?>
                                </div>
                                <div class="container-between">
                                    <div class="row">
                                        <div class="property-decoration col-md-4">
                                            <i class="fi fi-tr-bed-alt"></i>
                                            <?php echo htmlspecialchars($property['rooms'] ?? 'N/A'); ?> Rooms
                                        </div>
                                        <div class="property-bed col-md-4">
                                            <i class="fi fi-tr-bed-alt"></i>
                                            <?php echo htmlspecialchars($property['bed'] ?? 'N/A'); ?> Beds
                                        </div>
                                        <div class="property-lot col-md-4">
                                            <i class="fi fi-tr-ruler-triangle"></i>
                                            <?php echo htmlspecialchars($property['room'] ?? 'N/A'); ?> Sqft
                                        </div>
                                    </div>
                                </div>
                                <div class="container-bottom">
                                    <div class="row align-items-center">
                                        <div class="property-price col-md-6">
                                            ₱<?php echo number_format($property['price']); ?><span>/mo</span>
                                        </div>
                                        <div class="property-inquiry col-md-6 text-right">
                                            <a href="inquiry.php?id=<?php echo (int)$property['property_addid']; ?>" class="inquiry-link">Inquire Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No properties available at the moment. Please check back later.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="scroll-nav next <?php echo count($properties) > 4 ? '' : 'hidden'; ?>">
                <i class='bx bx-chevron-right'></i>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        window.propertiesData = <?php echo json_encode($properties); ?>;
        <?php if (count($properties) > 0): ?>
            console.log("PHP Properties loaded:", <?php echo count($properties); ?>);
        <?php endif; ?>
    </script>
    <script src="tenant-js/rental.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('feedbackModal');
            const openBtn = document.getElementById('openFeedbackModal');
            const closeBtn = document.getElementById('closeModal');

            openBtn.addEventListener('click', function() {
                modal.style.display = 'block';
            });

            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
</body>

</html>