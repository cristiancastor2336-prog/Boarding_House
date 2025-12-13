<?php
session_start();
include('admin-php/conn.php');

try {
    $stmt = $conn->prepare("SELECT landlordid, property_addid, title, type, description, price, location, status, permit 
    FROM landlord_add 
    WHERE status = 'Pending'
    ORDER BY property_addid DESC");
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
    <title>Admin | Listing Requests</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="admin-style/accept_property.css?=v1.0">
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
            <!-- <li>
                <a href="">
                    <i class="fi fi-tr-envelope"></i>
                    Messages
                </a>
            </li> -->
            <li>
                <a href="accept_property.php" class="active">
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
        <h2>Listing Requests</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']); ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="table-container">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Permit</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($properties)): ?>
                        <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td>
                                    <?php
                                    $upload_path = "../landlord/uploads/";
                                    $image_file = $upload_path . htmlspecialchars($prop['permit']);
                                    $image_found = false;

                                    if (!empty($prop['permit'])) {
                                        if (file_exists($image_file)) {
                                            $image_found = true;
                                        }
                                    }
                                    ?>

                                    <?php if ($image_found): ?>
                                        <img src="<?php echo $image_file; ?>"
                                            alt="<?php echo htmlspecialchars($prop['title']); ?>"
                                            class="property-image"
                                            data-toggle="modal"
                                            data-target="#imageModal"
                                            data-image="<?php echo $image_file; ?>"
                                            data-title="<?php echo htmlspecialchars($prop['title']); ?>">
                                    <?php else: ?>
                                        <div class="property-image-placeholder">
                                            <i class='bx bx-building-house' style="font-size: 2rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($prop['title']); ?></td>
                                <td><?= htmlspecialchars($prop['type']); ?></td>
                                <td>
                                    <button type="button" class="btn-description" data-toggle="modal" data-target="#descriptionModal" 
                                            data-title="<?= htmlspecialchars($prop['title']); ?>" 
                                            data-description="<?= htmlspecialchars($prop['description']); ?>">
                                        <i class="fi fi-tr-description-alt"></i>
                                    </button>
                                </td>
                                <td>₱<?= number_format($prop['price'], 2); ?>/mo</td>
                                <td><?= htmlspecialchars($prop['location']); ?></td>
                                <td>
                                    <form action="admin-php/accept.php" method="POST" style="display:inline-block;">
                                        <input type="hidden" name="property_addid" value="<?= $prop['property_addid']; ?>">
                                        <input type="hidden" name="landlordid" value="<?= $prop['landlordid']; ?>">
                                        <button type="submit" name="approve" class="btn-approve">Approve</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No pending listings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade image-modal" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="descriptionModal" tabindex="-1" role="dialog" aria-labelledby="descriptionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Property Description</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <textarea id="modalPropertyDescription" class="description-textarea" readonly></textarea>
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
    
    <script>
        $(document).ready(function() {
            $('#descriptionModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var title = button.data('title');
                var description = button.data('description');
                
                var modal = $(this);
                modal.find('#descriptionModalLabel').text('Property Description - ' + title);
                modal.find('#modalPropertyDescription').val(description);
            });

            $('#imageModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var imageSrc = button.data('image');
                var imageAlt = button.data('title');
                
                var modal = $(this);
                var modalImage = modal.find('#modalImage');
                modalImage.attr('src', imageSrc);
                modalImage.attr('alt', imageAlt);
            });

            $(document).keydown(function(e) {
                if (e.keyCode === 27) {
                    $('.modal').modal('hide');
                }
            });
        });
    </script>
</body>
</html>