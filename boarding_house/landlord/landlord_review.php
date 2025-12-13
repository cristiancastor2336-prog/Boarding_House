<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

include('../tenant/tenant-connection/tenant-conn/conn.php');

$landlord_id = isset($_SESSION['landlordid']) ? $_SESSION['landlordid'] : 0;

$feedbacks = [];
try {
    $columnCheck = $conn->query("SHOW COLUMNS FROM landlord_review LIKE 'date_posted'");
    $hasDatePosted = $columnCheck->rowCount() > 0;

    if ($hasDatePosted) {
        $sql = "SELECT lr.property_addid, lr.landlordid, lr.firstname, lr.lastname, lr.description, lr.rate, lr.date_posted 
        FROM landlord_review lr
        WHERE lr.role = 'tenant' 
        AND lr.landlordid = :landlord_id
        ORDER BY lr.date_posted DESC";
    } else {
        $sql = "SELECT lr.landlordid, lr.firstname, lr.lastname, lr.description, lr.rate
        FROM landlord_review lr
        WHERE lr.role = 'tenant' 
        AND lr.landlordid = :landlord_id
        ORDER BY lr.rate DESC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
    $stmt->execute();
    $feedbacks = $stmt->fetchAll();

} catch (Exception $e) {
    $feedbacks = [];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord | Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"crossorigin="anonymous">
    <link rel="stylesheet" href="landlord-style/landlord_dashboard.css?=v1.0">
    <link rel="stylesheet" href="landlord-style/landlord_review.css?=v1.0">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    
    
</head>
<body>
    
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
                <a href="" class="active">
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
        <h2 style="margin-left: 40px;">Review</h2>
        <div class="rating-container">

            <div class="rating-summary">
                <?php
                $rating_counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                $total_ratings = 0;
                $total_score = 0;

                foreach ($feedbacks as $fb) {
                    $rating = (int)$fb['rate'];
                    if ($rating >= 1 && $rating <= 5) {
                        $rating_counts[$rating]++;
                        $total_ratings++;
                        $total_score += $rating;
                    }
                }

                $average_rating = $total_ratings > 0 ? round($total_score / $total_ratings, 1) : 0;
                $full_stars = floor($average_rating);
                $has_half_star = ($average_rating - $full_stars) >= 0.5;
                ?>

                <div class="overall-rating">
                    <div class="overall-number"><?php echo number_format($average_rating, 1); ?></div>
                    <div class="overall-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= $full_stars): ?>
                                <i class="bx bxs-star"></i>
                            <?php elseif ($has_half_star && $i == $full_stars + 1): ?>
                                <i class="bx bxs-star-half"></i>
                            <?php else: ?>
                                <i class="bx bx-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <div class="overall-count">
                        <?php echo $total_ratings; ?> rating<?php echo $total_ratings != 1 ? 's' : ''; ?>
                    </div>
                </div>

                <div class="rating-bars">
                    <?php for ($rating = 5; $rating >= 1; $rating--): 
                        $count = $rating_counts[$rating];
                        $percentage = $total_ratings > 0 ? ($count / $total_ratings) * 100 : 0;
                        $star_label = '';
                        
                        switch ($rating) {
                            case 5: $star_label = 'Excellent'; break;
                            case 4: $star_label = 'Good'; break;
                            case 3: $star_label = 'Average'; break;
                            case 2: $star_label = 'Poor'; break;
                            case 1: $star_label = 'Terrible'; break;
                        }
                    ?>
                        <div class="rating-bar-item">
                            <div class="rating-label"><?php echo $star_label; ?></div>
                            <div class="rating-star">
                                <?php for ($i = 1; $i <= $rating; $i++): ?>
                                    <i class="bx bxs-star"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="rating-progress">
                                <div class="rating-fill" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                            <div class="rating-count"><?php echo $count; ?></div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="feedbacks-section">
                <h3 class="section-title">Recent Reviews</h3>
                
                <?php if (!empty($feedbacks)): ?>
                    <?php foreach ($feedbacks as $fb): 
                        $initials = strtoupper(substr($fb['firstname'], 0, 1) . substr($fb['lastname'], 0, 1));
                    ?>
                        <div class="feedback-card card p-4">
                            <div class="feedback-header">
                                <div class="feedback-user">
                                    <div class="feedback-avatar">
                                        <?php echo $initials; ?>
                                    </div>
                                    <div class="feedback-user-info">
                                        <h6><?php echo htmlspecialchars($fb['firstname'] . ' ' . $fb['lastname']); ?></h6>
                                        <div class="feedback-date">
                                            <?php echo isset($fb['date_posted']) ?date("F j, Y h:i A",strtotime($fb['date_posted'])) : 'Unknown Date'; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="feedback-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $fb['rate']): ?>
                                            <i class="bx bxs-star"></i>
                                        <?php else: ?>
                                            <i class="bx bx-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="feedback-contentt mt-3">
                                property: <?php echo htmlspecialchars($fb['property_addid']); ?>
                            </div>
                            <div class="feedback-content mt-3">
                                <?php echo htmlspecialchars($fb['description']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-feedback">
                        <i class="bx bx-message-detail"></i>
                        <p>No reviews yet. Reviews will appear here once tenants rate your properties.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"crossorigin="anonymous"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.rating-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        });
    </script>
</body>
</html>