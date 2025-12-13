<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

include('../tenant/tenant-connection/tenant-conn/conn.php');
include('landlord-php/landlord_subscription_func.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord | Subscription</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="landlord-style/landlord_dashboard.css">
    <link rel="stylesheet" href="landlord-style/landlord_subscription.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
</head>

<body>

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
                <button class="close-modal" id="closeFeedbackModal">&times;</button>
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

    <div class="modal-overlay" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Make Payment</h5>
                <button class="close-modal" id="closePaymentModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="paymentForm" method="POST">
                    <input type="hidden" name="property_id" id="paymentPropertyId">
                    <input type="hidden" name="pay_property" value="1">

                    <div class="form-group">
                        <label>Property Title</label>
                        <div class="form-control-static" id="paymentPropertyTitle"></div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label>Remaining Balance</label>
                                <div class="form-control-static" id="paymentRemainingBalance"></div>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label>Your Current Balance</label>
                                <div class="form-control-static">₱<?= number_format($landlord_balance, 2) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="paymentAmount">Payment Amount (₱)</label>
                        <input type="number"
                            class="form-control amount-input"
                            id="paymentAmount"
                            name="payment_amount"
                            min="0.01"
                            step="0.01"
                            required>
                        <small class="form-text text-muted">
                            <span id="dueDateWarning" style="display: none;" class="due-date-warning">
                            </span>
                            <div class="partial-payment-note" id="partialPaymentNote">
                            </div>
                        </small>
                    </div>

                    <div class="form-group">
                        
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block" id="submitPayment">
                            Process Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="viewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Property Details</h5>
                <button class="close-modal" id="closeViewModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Property ID</label>
                    <div class="form-control-static" id="viewPropertyId"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <div class="form-control-static" id="viewTitle"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <div class="form-control-static" id="viewType"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="form-control-static" id="viewDescription"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <div class="form-control-static" id="viewLocation"></div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label class="form-label">Property Price</label>
                            <div class="form-control-static" id="viewPropertyPrice"></div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label class="form-label">Remaining Balance</label>
                            <div class="form-control-static" id="viewBalance"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label class="form-label">Start Date</label>
                            <div class="form-control-static" id="viewStartDate"></div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label class="form-label">Due Date</label>
                            <div class="form-control-static" id="viewDueDate"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-control-static" id="viewStatus"></div>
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
                <a href="add_property.php">
                    <i class="fi fi-tr-add"></i>
                    Add Property
                </a>
            </li>
            <li>
                <a href="landlord_subscription.php" class="active">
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
        </ul>
        <a style="text-decoration: none; bottom: 0px; position: absolute;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            Logout
        </a>
    </aside>

    <section class="content mt-4">
        <h2>Subscription</h2>


        <div class="alert alert-info">
            <strong>Current Balance:</strong> ₱<?= number_format($landlord_balance, 2) ?>
        </div>

        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Property ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Subscription Price</th>
                        <th>Balance</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($properties)): ?>
                        <?php foreach ($properties as $prop): ?>
                            <?php
                            $balance_to_pay = floatval($prop['balance']);
                            $property_price = floatval($prop['property_price']);
                            $due_date = $prop['due_date'];
                            $today = date('Y-m-d');
                            $is_due_date = ($today >= $due_date);
                            
                            $can_pay = ($landlord_balance >= 1.00 && $balance_to_pay > 0);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($prop['property_addid']); ?></td>
                                <td><?= htmlspecialchars($prop['title']); ?></td>
                                <td><?= htmlspecialchars($prop['type']); ?></td>
                                <td>₱<?= number_format($property_price, 2); ?></td>
                                <td>
                                    <?php if ($balance_to_pay == 0): ?>
                                        <span style="color: green; font-weight: bold;">Fully Paid</span>
                                    <?php else: ?>
                                        ₱<?= number_format($balance_to_pay, 2); ?>
                                        <?php if ($is_due_date): ?>
                                            <br><small class="text-danger">Due Date Reached</small>
                                        <?php endif; ?>
                                        <?php if (!$can_pay): ?>
                                            <br><small class="text-danger">Need at least ₱1.00 balance</small>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= date("M d, Y", strtotime($due_date)); ?>
                                    <?php if ($is_due_date): ?>
                                        <br><small class="text-danger">PAYMENT DUE</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($prop['status']); ?>">
                                        <?= htmlspecialchars($prop['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="view-property-btn" 
                                            data-id="<?= $prop['property_addid']; ?>"
                                            data-title="<?= htmlspecialchars($prop['title']); ?>"
                                            data-type="<?= htmlspecialchars($prop['type']); ?>"
                                            data-description="<?= htmlspecialchars($prop['description']); ?>"
                                            data-location="<?= htmlspecialchars($prop['location']); ?>"
                                            data-property-price="<?= number_format($property_price, 2); ?>"
                                            data-balance="<?= number_format($balance_to_pay, 2); ?>"
                                            data-start-date="<?= date("M d, Y", strtotime($prop['start_date'])); ?>"
                                            data-due-date="<?= date("M d, Y", strtotime($due_date)); ?>"
                                            data-status="<?= htmlspecialchars($prop['status']); ?>">
                                            View
                                        </button>
                                        
                                        <?php if ($balance_to_pay > 0): ?>
                                            <?php if ($can_pay): ?>
                                                <button class="pay-btn"
                                                    data-id="<?= $prop['property_addid']; ?>"
                                                    data-title="<?= htmlspecialchars($prop['title']); ?>"
                                                    data-balance="<?= $balance_to_pay; ?>"
                                                    data-due-date="<?= $due_date; ?>"
                                                    data-is-due-date="<?= $is_due_date ? '1' : '0'; ?>">
                                                    <i class="fi fi-tr-expense"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="pay-btn disabled" disabled>
                                                    Pay Now
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No approved properties found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="landlord-js/landlord_subscription.js"></script>
</body>

</html>