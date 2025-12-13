<?php
session_start();
include('landlord-php/conn-php/landlord_conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: ../tenant_login.php");
    exit();
}

$firstname = $_SESSION['firstname'] ?? '';
$lastname = $_SESSION['lastname'] ?? '';

// --- Fetch all feedbacks ---
$feedbacks = [];
try {
    // Check if column 'created_at' exists
    $columnCheck = $pdo->query("SHOW COLUMNS FROM admin_review LIKE 'created_at'");
    $hasCreatedAt = $columnCheck->rowCount() > 0;

    if ($hasCreatedAt) {
        $sql = "SELECT firstname, lastname, description, rate, DATE_FORMAT(created_at, '%b %d, %Y') AS date_posted
                FROM admin_review
                WHERE role = 'landlord'
                ORDER BY created_at DESC";
    } else {
        // fallback if 'created_at' doesn't exist
        $sql = "SELECT firstname, lastname, description, rate, 'Unknown Date' AS date_posted
                FROM admin_review
                WHERE role = 'landlord'
                ORDER BY rate DESC";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $feedbacks = $stmt->fetchAll();
} catch (Exception $e) {
    die("Error fetching feedbacks: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Landlord | Feedback</title>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
        crossorigin="anonymous">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <style>
        body {
            padding: 0;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #070707;
            padding: 15px 40px;
            background-color: #fff;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo p {
            text-decoration: none;
            color: rgb(11, 11, 11);
            padding-top: 20px;
        }

        .sidebar {
            width: 260px;
            background-color: #fff;
            border-right: 1px solid #e0e0e0;
            border-top: 1px solid #e0e0e0;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            align-items: start;
            position: fixed;
            top: 70px;
            height: calc(100% - 70px);
            overflow-y: auto;
        }

        .menu {
            list-style: none;
            width: 100%;
            padding: 0;
            margin: 0;
            padding-top: 30px;
        }

        .menu li {
            width: 100%;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            text-decoration: none;
            color: #1e1e1e;
            font-weight: 500;
            transition: 0.3s;
            border-radius: 8px;
            margin: 4px 10px;
        }

        .menu a i {
            font-size: 20px;
            transition: color 0.3s;
        }

        .menu a:hover {
            background-color: #007bff;
            color: white;
        }

        .menu a:hover i {
            color: #f1f3f5;
        }

        .menu a.active {
            background-color: #007bff;
            color: white;
        }

        .menu a.active i {
            color: white;
        }

        .content {
            margin-left: 260px;
            padding: 100px 40px 40px;
            flex: 1;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            text-decoration: none;
            color: #1e1e1e;
            font-weight: 500;
            border-radius: 8px;
            margin: 10px;
            width: calc(100% - 20px);
            background: none;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            text-align: left;
            margin-top: 50px;
        }

        .logout-btn i {
            font-size: 20px;
            transition: color 0.3s;
        }

        .logout-btn a {
            text-decoration: none;
        }

        .logout-btn:hover {
            background-color: #fe0b14;
            color: white;
        }

        .logout-btn:hover i {
            color: #f1f3f5;
        }

        /* Rating distribution bars */
        .bar {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-inner {
            height: 100%;
            background-color: #FFC107;
        }

        .avg {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .recent-item {
            display: flex;
            align-items: flex-start;
        }

        .star-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-input input {
            display: none;
        }

        .star-input label {
            font-size: 24px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }

        .star-input input:checked~label i,
        .star-input label:hover i,
        .star-input label:hover~label i {
            color: #FFC107;
        }

        .submit-btn {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <header>
        <p style="font-family: cursive;">LILY LUXURY</p>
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
                <a href="landlord_message.php">
                    <i class="fi fi-tr-envelope"></i>
                    Messages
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
                <a href="#" class="active">
                    <i class="fi fi-tr-user-experience"></i>
                    Reviews
                </a>
            </li>
        </ul>
        <a style="text-decoration: none;" href="../logout.php" class="logout-btn">
            <i class="fi fi-tr-user-logout"></i>
            Logout
        </a>
    </aside>

    <section class="content mt-4">
        <div class="row">
            <div class="col-md-7">
                <div class="row">
                    <div class="col-md-7">
                        <div class="rating-distribution card p-3">
                            <h5>Ratings</h5>
                            <?php
                            // Calculate rating distribution
                            $rating_counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                            $total_ratings = 0;

                            foreach ($feedbacks as $fb) {
                                $rating = (int)$fb['rate'];
                                if ($rating >= 1 && $rating <= 5) {
                                    $rating_counts[$rating]++;
                                    $total_ratings++;
                                }
                            }

                            // Calculate percentages for bar widths
                            $rating_percentages = [];
                            foreach ($rating_counts as $rating => $count) {
                                $percentage = $total_ratings > 0 ? ($count / $total_ratings) * 100 : 0;
                                $rating_percentages[$rating] = $percentage;
                            }

                            // Display rating bars in reverse order (5 to 1)
                            for ($rating = 5; $rating >= 1; $rating--):
                                $count = $rating_counts[$rating];
                                $percentage = $rating_percentages[$rating];
                                $star_label = '';

                                switch ($rating) {
                                    case 5:
                                        $star_label = 'Five';
                                        break;
                                    case 4:
                                        $star_label = 'Four';
                                        break;
                                    case 3:
                                        $star_label = 'Three';
                                        break;
                                    case 2:
                                        $star_label = 'Two';
                                        break;
                                    case 1:
                                        $star_label = 'One';
                                        break;
                                }
                            ?>
                                <div class="dist-row d-flex align-items-center mb-2">
                                    <div class="label mr-2"><?= $star_label ?></div>
                                    <div class="star mr-2">
                                        <i class="bx bxs-star" style="color:#FFC107"></i>
                                    </div>
                                    <div class="bar flex-grow-1 mr-2">
                                        <div class="bar-inner" style="width:<?= $percentage ?>%;"></div>
                                    </div>
                                    <div class="count text-muted"><?= $count ?></div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="avg-card card p-4 text-center">
                            <?php
                            // Calculate average rating
                            $total_score = 0;
                            $rating_count = 0;

                            foreach ($feedbacks as $fb) {
                                $rating = (int)$fb['rate'];
                                if ($rating >= 1 && $rating <= 5) {
                                    $total_score += $rating;
                                    $rating_count++;
                                }
                            }

                            $average_rating = $rating_count > 0 ? round($total_score / $rating_count, 1) : 0;
                            $full_stars = floor($average_rating);
                            $has_half_star = ($average_rating - $full_stars) >= 0.5;
                            ?>

                            <div class="avg"><?= number_format($average_rating, 1) ?></div>
                            <div class="stars mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= $full_stars): ?>
                                        <i class="bx bxs-star" style="color:#FFC107; font-size:22px;"></i>
                                    <?php elseif ($has_half_star && $i == $full_stars + 1): ?>
                                        <i class="bx bxs-star-half" style="color:#FFC107; font-size:22px;"></i>
                                    <?php else: ?>
                                        <i class="bx bx-star" style="color:#FFC107; font-size:22px;"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <div class="text-muted"><?= $rating_count ?> Rating<?= $rating_count != 1 ? 's' : '' ?></div>
                        </div>
                    </div>
                </div>

                <!-- The rest of your recent feedbacks code remains the same -->
                <h5 class="mt-4">Recent Feedbacks</h5>
                <div class="recent-list">
                    <?php if (!empty($feedbacks)): ?>
                        <?php foreach ($feedbacks as $fb): ?>
                            <div class="recent-item card mb-3 p-3 d-flex align-items-start" style="gap: 15px;">
                                <!-- Avatar with initials -->
                                <?php
                                $initials = strtoupper(substr($fb['firstname'], 0, 1) . substr($fb['lastname'], 0, 1));
                                ?>
                                <div style="
                                    width: 50px;
                                    height: 50px;
                                    background-color: #007bff;
                                    color: white;
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    font-weight: bold;
                                    font-size: 18px;
                                    flex-shrink: 0;
                                ">
                                    <?= $initials ?>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= htmlspecialchars($fb['firstname'] . ' ' . $fb['lastname']) ?></strong>
                                        </div>
                                        <div class="stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $fb['rate']): ?>
                                                    <i class="bx bxs-star" style="color:#FFC107"></i>
                                                <?php else: ?>
                                                    <i class="bx bx-star" style="color:#FFC107"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="mb-0 mt-2 text-muted" style="font-size: 14px; line-height: 1.4;">
                                        <?= htmlspecialchars($fb['description']) ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No feedbacks yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script>
        // star highlighting
        document.querySelectorAll('.star-input input').forEach(function(radio) {
            radio.addEventListener('change', function() {
                highlightStars(this.value);
            });
        });

        function highlightStars(value) {
            document.querySelectorAll('.star-input label i').forEach(function(icon, idx) {
                if (5 - idx <= value) {
                    icon.className = 'bx bxs-star';
                } else {
                    icon.className = 'bx bx-star';
                }
            });
        }

        // default highlight
        var checked = document.querySelector('.star-input input:checked');
        if (checked) highlightStars(checked.value);
    </script>

</body>

</html>