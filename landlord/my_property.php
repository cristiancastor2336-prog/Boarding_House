<?php
session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

include('landlord-php/add_conn.php');
include('landlord-php/my_property_func.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord | My Properties</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="landlord-style/landlord_property.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    
</head>
<body style="background-color: #f4f4f4;">

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>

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
                <a href="my_property.php" class="active">
                    <i class="fi fi-tr-house-building"></i>
                    My Properties
                </a>
            </li>

            <li>
                <a href="add_property.php">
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
        <div class="container-fluid">
            <h2 class="">My Properties</h2>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                    <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                    ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (empty($properties)): ?>
                <div class="text-center py-5">
                    <i class="fi fi-tr-house-building" style="font-size: 4rem; color: #bdc3c7;"></i> 
                    <h4 class="mt-3 text-muted">No Properties Found</h4>
                    <p class="text-muted">You haven't added any properties yet.</p>
                    <a href="add_property.php" class="btn btn-primary mt-2">
                        <i class='bx bx-plus-circle'></i> Add Your First Property
                    </a>
                </div>
            <?php else: ?>

                <div class="property-list">
                    <div class="property-header">
                        <div>Image</div>
                        <div style="padding-left: 130px;">Title</div>
                        <div style="margin-left: -70px;">Price</div>
                        <div style="margin-left: -20px;">Status</div>
                        <div style="padding-left: 33px;">Action</div>
                    </div>

                    <?php foreach ($properties as $property): ?>
                        <div class="property-item">
                            <div>
                                <?php 
                                $upload_path = "uploads/";
                                $image_file = $upload_path . htmlspecialchars($property['featured']);
                                
                                $image_found = false;
                                
                                if (!empty($property['featured'])) {
                                    if (file_exists($image_file)) {
                                        $image_found = true;
                                    }
                                }
                                ?>
                                
                                <?php if ($image_found): ?>
                                    <img src="<?php echo $image_file; ?>" 
                                         alt="<?php echo htmlspecialchars($property['title']); ?>" 
                                         class="property-image">
                                <?php else: ?>
                                    <div class="property-image-placeholder">
                                        <i class='bx bx-building-house' style="font-size: 2rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div>
                                <div class="property-title"><?php echo htmlspecialchars($property['title']); ?></div>
                                <div class="property-location">
                                    <i class='bx bx-map'></i>
                                    <?php echo htmlspecialchars($property['location']); ?>
                                </div>
                            </div>

                            <div class="property-price">
                                ₱<?php echo number_format($property['price']); ?><span style="font-weight: normal; opacity:0.8;">/mo</span>
                            </div>

                            <div>
                                <span class="property-status status-<?php echo strtolower($property['status']); ?>">
                                    <?php echo htmlspecialchars($property['status']); ?>
                                </span>
                            </div>

                            <div class="property-actions">
                                <button class="action-btn btn-edit" title="Edit" data-toggle="modal" data-target="#editPropertyModal" 
                                        data-id="<?php echo $property['property_addid']; ?>"
                                        data-title="<?php echo htmlspecialchars($property['title']); ?>"
                                        data-location="<?php echo htmlspecialchars($property['location']); ?>"
                                        data-price="<?php echo $property['price']; ?>"
                                        data-description="<?php echo htmlspecialchars($property['description']); ?>"
                                        data-status="<?php echo $property['status']; ?>"
                                        data-featured="<?php echo htmlspecialchars($property['featured']); ?>">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <a href="my_property.php?delete_id=<?php echo $property['property_addid']; ?>" 
                                    class="action-btn btn-delete" 
                                    title="Delete"
                                    onclick="return confirm('Are you sure you want to delete this property? This action cannot be undone.');">
                                    <i class='bx bx-trash'></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="modal fade" id="editPropertyModal" tabindex="-1" role="dialog" aria-labelledby="editPropertyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPropertyModalLabel">Edit Property</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editPropertyForm" action="landlord-php/property_update.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="property_id" name="property_id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_title" class="form-label">Property Title</label>
                                    <input type="text" class="form-control" id="edit_title" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_location" class="form-label">Location</label>
                                    <input type="text" class="form-control" id="edit_location" name="location" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_price" class="form-label">Monthly Price (₱)</label>
                                    <input type="number" class="form-control" id="edit_price" name="price" min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_status" class="form-label">Status</label>
                                    <input type="text" class="form-control" id="edit_status" name="status" value="<?php echo htmlspecialchars($property['status']); ?>" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                        </div>
                                                
                        <div class="form-group">
                            <img id="featuredPreview" class="image-preview" alt="Featured Image Preview">
                            <label for="edit_featured" class="form-label custom-file-upload">Change Featured Image (Optional)</label>
                            <input type="file" class="form-control-file" id="edit_featured" name="featured" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="landlord-style/my_property.js"></script>
</body>
</html>