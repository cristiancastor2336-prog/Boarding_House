<?php
session_start();
include('../tenant/tenant-connection/tenant-conn/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

$stmt = $conn->prepare("
    SELECT rs.*, la.title AS property_title, la.permit, la.price AS total_price
    FROM room_status rs
    JOIN landlord_add la ON rs.property_addid = la.property_addid
    WHERE rs.landlordid = ? AND rs.status != 'Archived'
    ORDER BY rs.checkin DESC
");
$stmt->execute([$_SESSION['landlordid']]);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

$rooms_stmt = $conn->prepare("
    SELECT DISTINCT room 
    FROM room_status 
    WHERE landlordid = ? AND status IN ('Reservation')
    ORDER BY room
");
$rooms_stmt->execute([$_SESSION['landlordid']]);
$available_rooms = $rooms_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord | Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="landlord-style/landlord_profile.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <style>
        <?php include('landlord-style/landlord_profile.css') ?>
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>
        <button class="rate" id="openFeedbackModal">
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
                <a href="landlord_profile.php" class="active">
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

    <section class="content container mt-4">
        <h2>Bookings</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']); ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Tenant Name</th>
                        <th>Downpayment</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($properties)): ?>
                        <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td>
                                    <div><?= htmlspecialchars($prop['property_title']); ?></div>
                                </td>
                                <td><?= htmlspecialchars($prop['firstname'] . ' ' . $prop['lastname']); ?></td>
                                <td>₱<?= number_format($prop['amount']); ?></td>
                                <td>
                                    <?php if ($prop['balance'] == 0): ?>
                                        <span style="color: green; font-weight: bold;">Fully Paid</span>
                                    <?php else: ?>
                                        ₱<?= number_format($prop['balance']); ?>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="status-badge status-<?= strtolower($prop['status']); ?>">
                                        <?= htmlspecialchars($prop['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="view-btn view-details-btn"
                                            data-id="<?= $prop['id']; ?>"
                                            data-title="<?= htmlspecialchars($prop['property_title']); ?>"
                                            data-tenant="<?= htmlspecialchars($prop['firstname'] . ' ' . $prop['lastname']); ?>"
                                            data-downpayment="₱<?= number_format($prop['amount']); ?>"
                                            data-balance="<?= $prop['balance'] == 0 ? 'Fully Paid' : '₱' . number_format($prop['balance']); ?>"
                                            data-totalprice="₱<?= number_format($prop['total_price']); ?>"
                                            data-room="<?= htmlspecialchars($prop['room']); ?>"
                                            data-checkin="<?= htmlspecialchars(date("F d, Y", strtotime($prop['checkin']))); ?>"
                                            data-status="<?= htmlspecialchars($prop['status']); ?>">
                                            View <i class="fi fi-tr-eye"></i>
                                        </button>
                                        <div class="dropdown">
                                            <button class="dropdown-toggle" type="button">
                                                More <i class='bx bx-dots-vertical-rounded'></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <button class="dropdown-item edit-btn"
                                                    data-id="<?= $prop['id']; ?>"
                                                    data-title="<?= htmlspecialchars($prop['property_title']); ?>"
                                                    data-tenant="<?= htmlspecialchars($prop['firstname'] . ' ' . $prop['lastname']); ?>"
                                                    data-room="<?= htmlspecialchars($prop['room']); ?>"
                                                    data-status="<?= htmlspecialchars($prop['status']); ?>"
                                                    data-checkin="<?= htmlspecialchars($prop['checkin']); ?>">
                                                    Edit
                                                </button>
                                                <div class="dropdown-divider"></div>
                                                <button class="dropdown-item archive-btn"
                                                    data-id="<?= $prop['id']; ?>"
                                                    data-title="<?= htmlspecialchars($prop['property_title']); ?>"
                                                    data-tenant="<?= htmlspecialchars($prop['firstname'] . ' ' . $prop['lastname']); ?>">
                                                    Archive
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="loading-overlay" id="loadingOverlay">
        <!-- <div class="loading-spinner"></div> -->
    </div>

    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Booking Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="viewForm">
                        <div class="container">
                            <div class="row">
                                <div style="margin-left: -12px;" class="detail-item col-md-6">
                                    <label for="viewPropertyTitle" class="detail-label">Property:</label>
                                    <input type="text" class="detail-input" id="viewPropertyTitle" readonly>
                                </div>
                                <div style="margin-left: 12px;" class="detail-item col-md-6">
                                    <label for="viewTenantName" class="detail-label">Tenant Name:</label>
                                    <input type="text" class="detail-input" id="viewTenantName" readonly>
                                </div>
                                <div style="margin-left: -12px;" class="detail-item col-md-6">
                                    <label for="viewRoom" class="detail-label">Room:</label>
                                    <input type="text" class="detail-input" id="viewRoom" value="<?= htmlspecialchars($prop['room']); ?>" readonly>
                                </div>
                                <div style="margin-left: 12px;" class="detail-item col-md-6">
                                    <label for="viewTotalPrice" class="detail-label">Total Price:</label>
                                    <input type="text" class="detail-input" id="viewTotalPrice" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <label for="viewCheckin" class="detail-label">Check-in Date:</label>
                            <input type="text" class="detail-input" id="viewCheckin" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Booking</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Update booking details:</p>
                    <div class="booking-details mb-3 p-3 bg-light rounded">
                        <p class="mb-1"><strong>Property:</strong> <span id="editModalPropertyTitle"></span></p>
                        <p class="mb-0"><strong>Tenant:</strong> <span id="editModalTenantName"></span></p>
                    </div>
                    <form id="editForm">
                        <input type="hidden" id="editBookingId" name="editBookingId">
                        <div class="form-group">
                            <label for="editStatus">Booking Status</label>
                            <select class="form-control" id="editStatus" name="editStatus" required>
                                <option value="Reserved">Reserved</option>
                                <option value="Occupied">Occupied</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="editCheckin">Check-in Date</label>
                            <input type="date" class="form-control" id="editCheckin" name="editCheckin" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmEdit">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="archiveModal" tabindex="-1" role="dialog" aria-labelledby="archiveModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="archiveModalLabel">Archive Booking</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to archive this booking?</p>
                    <div class="booking-details mb-3 p-3 bg-light rounded">
                        <p class="mb-1"><strong>Property:</strong> <span id="modalPropertyTitle"></span></p>
                        <p class="mb-0"><strong>Tenant:</strong> <span id="modalTenantName"></span></p>
                    </div>
                    <form id="archiveForm">
                        <input type="hidden" id="bookingId" name="bookingId">
                        <div class="form-group">
                            <label for="reason">Reason for Archiving</label>
                            <select class="form-control" id="reason" name="reason" required>
                                <option value="">Select a reason</option>
                                <option value="No Payment">No Payment</option>
                                <option value="Leave">Leave</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="archiveDate">Archive Date</label>
                            <input type="date" class="form-control" id="archiveDate" name="archiveDate" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmArchive">Archive</button>
                </div>
            </div>
        </div>
    </div>

    <script src="landlord-js/landlord_profile.js"></script>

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
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>