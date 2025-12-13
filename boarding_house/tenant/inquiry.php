<?php
session_start();
include('tenant-connection/tenant-conn/conn.php');
include('tenant-connection/inquiry_func.php');

if (!isset($_GET['id'])) {
    $_SESSION['message_type'] = "danger";
    header("Location: dashboard.php");
    exit();
}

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
    <link rel="stylesheet" href="tenant-style/inquiry.css">
</head>

<body>

    <section class="first">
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


                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class='bx bx-menu'></i>
                </button>

                <nav class="main-nav" id="mainNav">
                    <ul>
                        <li class="blue"><a href="dashboard.php">HOME</a></li>
                        <li class="blue"><a href="tenant_rental.php">RENTAL</a></li>
                        <li><a href="../logout.php" class="logout-link">LOGOUT</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <div class="container">
            <div class="row">
                <div class="image-1 col-md-6">
                    <img id="mainImage" src="<?php echo $featured; ?>" alt="Featured Property">
                </div>
            </div>
            <div class="image-2 col-md-3">
                <img class="small-img" id="smallImage1" src="<?php echo $featured; ?>" alt="Property Image 1">
            </div>
            <div class="image-2 col-md-3 pt-3">
                <img class="small-img" id="smallImage2" src="<?php echo $gallery; ?>" alt="Property Image 2">
            </div>
        </div>
    </section>

    <section class="second">
        <div class="room-detail">
            <div class="property-type"><?php echo htmlspecialchars($property['title']); ?></div>
            <div class="property-location"><?php echo htmlspecialchars($property['location']); ?></div>
            <div class="property-price">₱<?php echo number_format($property['price']); ?><span class="mo">/mo</span></div>
            <div class="container-detail">
                <div class="row">
                    <div class="property-decoration col-md-3">
                        <i class="fi fi-tr-bed-alt"></i>
                        <?php echo htmlspecialchars($property['bed']); ?> Beds
                    </div>
                    <div class="property-lot col-md-3">
                        <i class="fi fi-tr-land-layers"></i>
                        <?php echo htmlspecialchars($property['lot']); ?> Area Size
                    </div>
                    <div class="property-bed col-md-3">
                        <i class="fi fi-tr-dorm-room"></i>
                        <?php echo htmlspecialchars($property['rooms']); ?> Rooms
                    </div>
                    <div class="property-bed col-md-3">
                        <i class="fi fi-tr-ruler-triangle"></i>
                        <?php echo htmlspecialchars($property['room']); ?> Sqft
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content-wrapper">
            <div class="property-details">
                <div class="room-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>

                <div class="room-amenities">
                    <h3>Room Amenities</h3>
                    <p style="margin-bottom: 50px;">
                        A cozy and well-maintained room designed for comfort and
                        convenience. It provides a relaxing atmosphere with essential features that make
                        daily living easy. The space is bright, clean, and thoughtfully arranged to ensure a
                        pleasant stay.
                    </p>
                    <div class="container">
                        <?php
                        $feature_icons = [
                            "Aircon" => "fi fi-tr-wind",
                            "Fan" => "fi fi-tr-fan",
                            "Bathtub" => "fi fi-tr-bath",
                            "WiFi" => "fi fi-tr-router-wifi-alt",
                            "Private CR" => "fi fi-tr-toilet",
                            "TV" => "fi fi-tr-screen"
                        ];

                        $amenityCount = 0;
                        echo '<div class="row">';

                        for ($i = 1; $i <= 6; $i++) {
                            $featureKey = "feature" . $i;
                            $featureValue = $amenities[$featureKey] ?? "";

                            if ($featureValue && $featureValue != "No Property Selected") {
                                $iconClass = $feature_icons[$featureValue] ?? "fi fi-sr-circle";

                                echo '<div class="col-md-4 text-center mb-4">';
                                echo "<i class='$iconClass' style='font-size:30px;'></i>";
                                echo "<div>$featureValue</div>";
                                echo '</div>';

                                $amenityCount++;

                                if ($amenityCount % 3 == 0 && $amenityCount < 6) {
                                    echo '</div><div class="row">';
                                }
                            }
                        }

                        echo '</div>';
                        ?>
                    </div>
                </div>
            </div>

            <div class="booking-section">
                <div class="book-room">
                    <h3>Book Room</h3>
                    <div class="container-book">
                        <form action="tenant-connection/book_room.php" method="POST" id="bookingForm">
                            <input type="hidden" name="property_addid" value="<?php echo $id; ?>">
                            <input type="hidden" name="bed" value="<?php echo $property['bed']; ?>">
                            <input type="hidden" id="total_price" name="total_price" value="<?php echo $property['price']; ?>">
                            <input type="hidden" id="latitude" name="latitude" value="<?php echo $property['latitude']; ?>">
                            <input type="hidden" id="longitude" name="longitude" value="<?php echo $property['longitude']; ?>">

                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="checkin">Check-in Date</label>
                                    <input type="date" name="checkin" id="checkin" placeholder="Select your check-in date" required>
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="type">Payment Method</label>
                                    <select name="type" id="type" required>
                                        <option value="" disabled selected>Select Payment Method</option>
                                        <option>Gcash</option>
                                        <option>PayPal</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="amount">Send Amount</label>
                                    <input type="number" name="amount" id="amount" placeholder="Enter the amount you are sending" required>
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="number">Phone Number</label>
                                    <input type="text" name="number" id="number" placeholder="Enter your phone number" required>
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="select-room">Select Room</label>
                                    <select name="selectroom" id="select-room" required>
                                        <option value="" disabled selected>Select Room</option>
                                        <?php
                                        $roomCount = intval($property['rooms']);
                                        $totalBeds = intval($property['bed']);
                                        $roomPrice = floatval($property['price']);

                                        for ($r = 1; $r <= $roomCount; $r++) {
                                            $roomName = "Room $r";
                                            $roomData = calculateRoomSplitBalance($conn, $id, $roomName, $totalBeds, $roomPrice);

                                            $availableBeds = $roomData['available_beds'];
                                            $splitBalance = $roomData['split_balance'];
                                            $currentTenants = $roomData['current_tenants'];

                                            $disabled = ($availableBeds <= 0) ? "disabled" : "";
                                            $statusText = ($availableBeds <= 0) ? " - Fully Booked" : " - $availableBeds bed(s) available";
                                            $balanceText = ($currentTenants > 0) ? " (Your share: ₱" . number_format($splitBalance, 2) . ")" : "";

                                            echo "<option value='$roomName' $disabled data-balance='$splitBalance'>$roomName$statusText$balanceText</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group col-md-12">
                                    <div class="balance-info">
                                        <strong>Your Balance:</strong>
                                        <span id="displayBalance">₱<?php echo number_format($property['price'], 2); ?></span>
                                        <br>
                                        <small id="balanceDescription">Full room price if you are the first tenant</small>
                                    </div>
                                    <input type="hidden" name="balance" id="balance" value="<?php echo $property['price']; ?>">
                                </div>

                                <div class="form-group col-md-12">
                                    <button type="submit" name="addproperty" class="book-btn" id="bookButton">Book Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function changeMain(src) {
            document.getElementById("mainImage").src = src;
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.small-img').forEach(img => {
                img.addEventListener('click', function() {
                    changeMain(this.src);
                });
            });

            const roomSelect = document.getElementById('select-room');
            const bookButton = document.getElementById('bookButton');
            const balanceInput = document.getElementById('balance');
            const displayBalance = document.getElementById('displayBalance');
            const balanceDescription = document.getElementById('balanceDescription');

            roomSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.disabled) {
                    bookButton.disabled = true;
                    bookButton.textContent = 'Room Fully Booked';
                } else {
                    bookButton.disabled = false;
                    bookButton.textContent = 'Book Now';

                    const splitBalance = selectedOption.getAttribute('data-balance');
                    balanceInput.value = splitBalance;
                    displayBalance.textContent = '₱' + parseFloat(splitBalance).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    const roomText = selectedOption.text;
                    if (roomText.includes('(Your share:')) {
                        balanceDescription.textContent = 'Split among room tenants';
                    } else {
                        balanceDescription.textContent = 'Full room price (you\'ll be the first tenant)';
                    }
                }
            });

            roomSelect.dispatchEvent(new Event('change'));
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

</html>