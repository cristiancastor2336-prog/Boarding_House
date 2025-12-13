<?php
session_start();
include('admin-php/conn.php');

try {
    $stmt = $conn->prepare("SELECT approveid, title, start_date, due_date, balance, property_price, location, status, description, type, property_addid
    FROM listing_approval 
    WHERE status = 'Approved' Or status = 'No Payment'
    ORDER BY approveid DESC");
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "Error fetching properties: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Approved Listings</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="admin-style/member.css?=v1.0">
</head>

<body>

    <header>
        <div class="logo">
            <p style="font-family: cursive; color: #007bff;">LILY LUXURY</p>
        </div>
        <div class="user-profile">
            <div class="user-avatar">
                A
            </div>
            <div class="user-info">
                <span class="user-role">Admin</span>
            </div>
        </div>
    </header>

    <aside class="sidebar">
        <ul class="menu">
            <li>
                <a href="admin_dashboard.php">
                    <i class="fi fi-tr-house-window"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="accept_property.php">
                    <i class="fi fi-tr-bars-sort"></i>
                    Listing Requests
                </a>
            </li>

            <li>
                <a href="member.php" class="active">
                    <i class="fi fi-tr-users-alt"></i>
                    Members
                </a>
            </li>

             <li>
                <a href="cash_in.php">
                    <i class="fi fi-tr-deposit"></i>
                    Cash in
                </a>
            </li>

            <li>
                <a href="admin_review.php">
                    <i class="fi fi-tr-feedback"></i>
                    Review
                </a>
            </li>
        </ul>
        <a style="text-decoration: none; bottom: 0px; position: absolute;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            Logout
        </a>
    </aside>

    <section class="content container mt-4">
        <h2>Members</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['message']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Balance</th>
                        <th>Start</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($properties)): ?>
                        <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td><?= htmlspecialchars($prop['title']); ?></td>
                                <td><?= htmlspecialchars($prop['location']); ?></td>
                                <td>₱<?= number_format($prop['property_price'], 2); ?>/mo</td>
                                <td>₱<?= number_format($prop['balance'], 2); ?></td>
                                <td><?= date("F Y", strtotime($prop['start_date'])); ?></td>
                                <td><?= date("F Y", strtotime($prop['due_date'])); ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch($prop['status']) {
                                        case 'Approved':
                                            $statusClass = 'status-approved';
                                            break;
                                        case 'No Payment':
                                            $statusClass = 'status-no-payment';
                                            break;
                                        default:
                                            $statusClass = 'status-pending';
                                    }
                                    ?>
                                    <span class="property-status <?= $statusClass ?>">
                                        <?= htmlspecialchars($prop['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn-view" onclick="showPropertyDetail(<?= htmlspecialchars(json_encode($prop), ENT_QUOTES, 'UTF-8'); ?>)">
                                            View
                                        </button>
                                        <div class="dropdown-container">
                                            <button type="button" class="btn-update" onclick="toggleDropdown(this)">
                                                Update
                                            </button>
                                            <div class="dropdown-menu">
                                                <button type="button" class="dropdown-item no-payment" onclick="updateStatus(<?= $prop['approveid']; ?>, 'No Payment')">
                                                    Mark as No Payment
                                                </button>
                                                <button type="button" class="dropdown-item approve" onclick="updateStatus(<?= $prop['approveid']; ?>, 'Approved')">
                                                    Keep Approved
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No approved listings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade" id="propertyDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Property Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="property-detail-group">
                        <label class="property-detail-label">Title</label>
                        <input type="text" id="modalTitle" class="property-detail-value" readonly>
                    </div>
                    
                    <div class="property-detail-group">
                        <label class="property-detail-label">Location</label>
                        <input type="text" id="modalLocation" class="property-detail-value" readonly>
                    </div>
                    
                    <div class="property-detail-group">
                        <label class="property-detail-label">Property Type</label>
                        <input type="text" id="modalType" class="property-detail-value" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="property-detail-group">
                                <label class="property-detail-label">Monthly Price</label>
                                <input type="text" id="modalPrice" class="property-detail-value" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="property-detail-group">
                                <label class="property-detail-label">Balance</label>
                                <input type="text" id="modalBalance" class="property-detail-value" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="property-detail-group">
                                <label class="property-detail-label">Start Date</label>
                                <input type="text" id="modalStartDate" class="property-detail-value" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="property-detail-group">
                                <label class="property-detail-label">Due Date</label>
                                <input type="text" id="modalDueDate" class="property-detail-value" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="property-detail-group">
                        <label class="property-detail-label">Status</label>
                        <input type="text" id="modalStatus" class="property-detail-value" readonly>
                    </div>
                    
                    <div class="property-detail-group">
                        <label class="property-detail-label">Description</label>
                        <textarea id="modalDescription" class="property-detail-textarea" readonly></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="admin-js/member.js"></script>
</body>

</html>