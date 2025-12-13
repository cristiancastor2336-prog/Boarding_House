<?php
session_start();
include('admin-php/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin' || !isset($_SESSION['admin_id'])) {
    header("Location: tenant_login.php");
    exit();
}
include('admin-php/cash_in_func.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Cash In</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="admin-style/cash_in.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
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
                <a href="member.php">
                    <i class="fi fi-tr-users-alt"></i>
                    Members
                </a>
            </li>
            <li>
                <a href="cash_in.php" class="active">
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

    <section class="content mt-4">
        <h2>Cash In</h2>

        <h4 style="color: #007bff; margin-top: 30px; margin-bottom: 20px;">Landlords</h4>
        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Number</th>
                        <th>Address</th>
                        <th>Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($landlords)): ?>
                        <?php foreach ($landlords as $landlord): ?>
                            <tr>
                                <td>L-<?= htmlspecialchars($landlord['landlordid']); ?></td>
                                <td><?= htmlspecialchars($landlord['firstname'] . ' ' . $landlord['lastname']); ?></td>
                                <td><?= htmlspecialchars($landlord['number']); ?></td>
                                <td><?= htmlspecialchars($landlord['address']); ?></td>
                                <td class="balance">₱<?= number_format($landlord['balance'], 2); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#cashinModalLandlord<?= $landlord['landlordid']; ?>">
                                            Cash In
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No landlords found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h4 style="color: #007bff; margin-top: 30px; margin-bottom: 20px;">Tenants</h4>
        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Number</th>
                        <th>Address</th>
                        <th>Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tenants)): ?>
                        <?php foreach ($tenants as $tenant): ?>
                            <tr>
                                <td>T-<?= htmlspecialchars($tenant['tenantid']); ?></td>
                                <td><?= htmlspecialchars($tenant['firstname'] . ' ' . $tenant['lastname']); ?></td>
                                <td><?= htmlspecialchars($tenant['number']); ?></td>
                                <td><?= htmlspecialchars($tenant['address']); ?></td>
                                <td class="balance">₱<?= number_format($tenant['balance'], 2); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#cashinModalTenant<?= $tenant['tenantid']; ?>">
                                            Cash In
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No tenants found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php foreach ($landlords as $landlord): ?>
    <div class="modal fade" id="cashinModalLandlord<?= $landlord['landlordid']; ?>" tabindex="-1" role="dialog" aria-labelledby="cashinModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cash In for <?= htmlspecialchars($landlord['firstname'] . ' ' . $landlord['lastname']); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="landlordid" value="<?= $landlord['landlordid']; ?>">
                        <div class="form-group">
                            <label for="cashin_amount">Amount to Add:</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" class="form-control" name="cashin_amount" min="1" step="0.01" required placeholder="Enter amount" oninput="updateNewBalance('landlord', <?= $landlord['landlordid']; ?>, <?= $landlord['balance']; ?>, this.value)">
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <strong>Current Balance:</strong> ₱<?= number_format($landlord['balance'], 2); ?><br>
                                <strong>After Cash In:</strong> ₱<span id="newBalanceLandlord<?= $landlord['landlordid']; ?>"><?= number_format($landlord['balance'], 2); ?></span>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="cashin_landlord" class="btn btn-primary">Add to Balance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php foreach ($tenants as $tenant): ?>
    <div class="modal fade" id="cashinModalTenant<?= $tenant['tenantid']; ?>" tabindex="-1" role="dialog" aria-labelledby="cashinModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cash In for <?= htmlspecialchars($tenant['firstname'] . ' ' . $tenant['lastname']); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="tenantid" value="<?= $tenant['tenantid']; ?>">
                        <div class="form-group">
                            <label for="cashin_amount">Amount to Add:</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="number" class="form-control" name="cashin_amount" min="1" step="0.01" required placeholder="Enter amount" oninput="updateNewBalance('tenant', <?= $tenant['tenantid']; ?>, <?= $tenant['balance']; ?>, this.value)">
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <strong>Current Balance:</strong> ₱<?= number_format($tenant['balance'], 2); ?><br>
                                <strong>After Cash In:</strong> ₱<span id="newBalanceTenant<?= $tenant['tenantid']; ?>"><?= number_format($tenant['balance'], 2); ?></span>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="cashin_tenant" class="btn btn-primary">Add to Balance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    
    <script>
        function updateNewBalance(type, id, currentBalance, amount) {
            const cashInAmount = parseFloat(amount) || 0;
            const newBalance = currentBalance + cashInAmount;
            
            if (type === 'landlord') {
                document.getElementById('newBalanceLandlord' + id).textContent = newBalance.toFixed(2);
            } else if (type === 'tenant') {
                document.getElementById('newBalanceTenant' + id).textContent = newBalance.toFixed(2);
            }
        }
        
        $(document).ready(function() {
            $('.modal').on('hidden.bs.modal', function() {
                $(this).find('input[name="cashin_amount"]').val('');
                const id = $(this).find('input[name="landlordid"], input[name="tenantid"]').val();
                const currentBalance = parseFloat($(this).find('.alert strong:first').text().replace('₱', '').replace(',', ''));
                const type = $(this).find('input[name="landlordid"]').length > 0 ? 'landlord' : 'tenant';
                
                if (type === 'landlord') {
                    document.getElementById('newBalanceLandlord' + id).textContent = currentBalance.toFixed(2);
                } else {
                    document.getElementById('newBalanceTenant' + id).textContent = currentBalance.toFixed(2);
                }
            });
        });
    </script>
</body>

</html>