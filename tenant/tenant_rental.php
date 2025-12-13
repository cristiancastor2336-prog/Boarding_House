<?php
session_start();
include('../landlord/landlord-php/add_conn.php');
include('tenant-connection/dashboard_func.php');
include('tenant-connection/tenant-conn/conn.php');
include('tenant-connection/rental_func.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'tenant') {
    header("Location: tenant_login.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rental Properties</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="tenant-style/rental.css?=v1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>

<body>
    <header class="simple-header">
        <div class="header-content">
            <div class="logo">
                <a href="dashboard.php">Lily Luxury</a>
            </div>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class='bx bx-menu'></i>
            </button>

            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['firstname'], 0, 1)); ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']); ?></span>
                    <span class="user-role">Tenant</span>
                </div>
            </div>

            <nav class="main-nav" id="mainNav">
                <ul>
                    <li class="blue"><a href="dashboard.php">HOME</a></li>
                    <li class="blue"><a href="tenant_rental.php" class="active">RENTAL</a></li>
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
                            <form id="feedbackForm" action="tenant-connection/property_review.php" method="POST">
                                <input type="hidden" name="property_addid" id="modalPropertyId">
                                <input type="hidden" name="landlordid" id="modalLandlordId">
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

    <section class="fullscreen-map">
        <div class="map-container">
            <?php if (!empty($properties) && $propertiesWithCoords > 0): ?>
                <div id="map"></div>
            <?php else: ?>
                <div class="no-map-data">
                    <i class='bx bx-map-alt'></i>
                    <h3>No Location Data Available</h3>
                    <p>Your rented properties don't have location coordinates yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="modal-overlay" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Make Payment</h5>
                <button class="close-modal" id="closePaymentModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="paymentForm" method="POST">
                    <input type="hidden" name="room_status_id" id="paymentRoomStatusId">
                    <input type="hidden" name="pay_property" value="1">

                    <div class="form-group">
                        <label>Property Title</label>
                        <div class="form-control-static" id="paymentPropertyTitle"></div>
                    </div>

                    <div class="form-group">
                        <label>Property Balance</label>
                        <div class="form-control-static" id="paymentPropertyBalance"></div>
                    </div>

                    <div class="form-group">
                        <label>Your Total Balance</label>
                        <div class="form-control-static" id="paymentTotalBalance">₱<?= number_format($tenant_balance, 2) ?></div>
                    </div>

                    <div class="form-group">
                        <label for="paymentAmount">Payment Amount (₱)</label>
                        <input type="number"
                            class="form-control"
                            id="paymentAmount"
                            name="payment_amount"
                            min="0.01"
                            step="0.01"
                            required>
                        <small class="form-text text-muted">
                            <span id="dueDateWarning" style="display: none;" class="due-date-warning">
                                Full payment is required as the due date has been reached.
                            </span>
                            <div class="partial-payment-note" id="partialPaymentNote">
                            </div>
                        </small>
                    </div>

                    <!-- <div class="form-group">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnPayFull">
                            Pay Full Amount
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnPayMinimum">
                            Pay Minimum (₱1.00)
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnPayHalf">
                            Pay Half
                        </button>
                    </div> -->

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block" id="submitPayment">
                            Process Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section class="table-section">
        <div class="alert-container">
            <div class="alert alert-info">
                <strong>Your Total Balance:</strong> ₱<?= number_format($tenant_balance, 2) ?>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($properties)): ?>
                <div class="no-properties">
                    <i class="fas fa-home"></i>
                    <h3>No Rental Properties Found</h3>
                    <p>You don't have any active rental properties. Please contact your landlord or browse available properties.</p>
                    <a href="dashboard.php" class="btn btn-primary">Browse Properties</a>
                </div>
            <?php else: ?>
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Property ID</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Check-in</th>
                            <th>Room</th>
                            <th>Monthly Price</th>
                            <th>Property Balance</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $prop): ?>
                            <?php
                            $property_balance = isset($prop['property_balance']) ? floatval($prop['property_balance']) : 0;
                            $total_balance = isset($prop['total_balance']) ? floatval($prop['total_balance']) : 0;
                            $property_price = isset($prop['price']) ? floatval($prop['price']) : 0;

                            $property_status = isset($prop['room_status']) ? $prop['room_status'] : 'Active';

                            $checkin_date = isset($prop['checkin']) ? $prop['checkin'] : null;
                            $due_date = $checkin_date ? date('Y-m-d', strtotime($checkin_date . ' +1 month')) : date('Y-m-d', strtotime('+1 month'));

                            $today = date('Y-m-d');
                            $is_due_date = ($today >= $due_date);

                            $can_pay = ($total_balance >= 1.00 && $property_balance > 0);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($prop['property_addid']); ?></td>
                                <td><?= htmlspecialchars($prop['title']); ?></td>
                                <td><?= htmlspecialchars($prop['location']); ?></td>
                                <td>
                                    <?php if (!empty($checkin_date)): ?>
                                        <?= htmlspecialchars(date('M d, Y', strtotime($checkin_date))); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($prop['room_number']); ?></td>
                                <td class="balance-highlight">₱<?= number_format($property_price, 2); ?></td>
                                <td>
                                    <?php if ($property_balance <= 0): ?>
                                        <span class="text-success" style="font-weight: bold;">Fully Paid</span>
                                    <?php else: ?>
                                        <span class="balance-highlight">
                                            ₱<?= number_format($property_balance, 2); ?>
                                        </span>
                                        <?php if ($is_due_date): ?>
                                            <br><small class="text-danger">Due Date Reached</small>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($property_balance <= 0): ?>
                                        <span class="status-badge status-active" style="background-color: #d4edda; color: #155724;">
                                            Fully Paid
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-<?= strtolower($property_status); ?>">
                                            <?= htmlspecialchars($property_status); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($property_balance > 0): ?>
                                            <?php if ($can_pay): ?>
                                                <button class="rate open-feedback-modal"
                                                    data-property-id="<?= htmlspecialchars($prop['property_addid']); ?>"
                                                    data-landlord-id="<?= htmlspecialchars($prop['landlordid']); ?>">
                                                    <i class="fi fi-tr-feedback-review"></i>
                                                </button>
                                                <button class="pay-btn"
                                                    data-id="<?= $prop['room_status_id']; ?>"
                                                    data-title="<?= htmlspecialchars($prop['title']); ?>"
                                                    data-balance="<?= $property_balance; ?>"
                                                    data-is-due-date="<?= $is_due_date ? '1' : '0'; ?>">
                                                    Pay Now
                                                </button>
                                            <?php else: ?>
                                                <button class="pay-btn disabled" disabled title="Insufficient total balance">
                                                    Pay Now
                                                </button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <button class="rate open-feedback-modal"
                                                data-property-id="<?= htmlspecialchars($prop['property_addid']); ?>"
                                                data-landlord-id="<?= htmlspecialchars($prop['landlordid']); ?>">
                                                <i class="fi fi-tr-feedback-review"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        window.propertiesData = <?php echo json_encode($properties); ?>;
        window.tenantBalance = <?php echo $tenant_balance; ?>;
        
        console.log("Properties loaded:", window.propertiesData);
        console.log("Tenant balance:", window.tenantBalance);
    </script>
    <script src="tenant-js/rental.js"></script>
    
</body>

</html>