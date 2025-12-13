<?php
session_start();
include('tenant-conn/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'tenant') {
    echo "<script>
        alert('Access denied. Please login as tenant.');
        window.location.href = '../../tenant_login.php';
    </script>";
    exit();
}

if (isset($_POST['addproperty'])) {

    $tenantid = $_SESSION['tenantid'] ?? null;
    $firstname = $_SESSION['firstname'] ?? '';
    $lastname = $_SESSION['lastname'] ?? '';

    $property_addid = $_POST['property_addid'] ?? '';
    $latitude = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';
    $check_in = $_POST['checkin'] ?? '';
    $payment = $_POST['type'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $balance = $_POST['balance'] ?? '';
    $number = $_POST['number'] ?? '';
    $selectroom = $_POST['selectroom'] ?? '';
    $totalBeds = $_POST['bed'] ?? 1;
    $total_price = $_POST['total_price'] ?? '';

    if (
        empty($property_addid) || empty($check_in) || empty($payment) ||
        empty($number) || empty($selectroom)
    ) {

        echo "<script>
            alert('Complete all fields.');
            window.location.href = '../inquiry.php';
        </script>";
        exit();
    }

    $amount = floatval($amount);
    if ($amount <= 0) {
        echo "<script>
            alert('Please enter a valid amount.');
            window.location.href = '../inquiry.php';
        </script>";
        exit();
    }

    try {

        $stmt_tenant = $conn->prepare("
            SELECT balance 
            FROM tenant_register 
            WHERE tenantid = ?
        ");
        $stmt_tenant->execute([$tenantid]);
        $tenantData = $stmt_tenant->fetch(PDO::FETCH_ASSOC);

        if (!$tenantData) {
            echo "<script>
                alert('Tenant account not found.');
                window.location.href = '../inquiry.php';
            </script>";
            exit();
        }

        $tenantBalance = floatval($tenantData['balance']);


        $stmt = $conn->prepare("
            SELECT landlordid, bed, price 
            FROM landlord_add 
            WHERE property_addid = ?
        ");
        $stmt->execute([$property_addid]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$property) {
            echo "<script>
                alert('Property not found.');
                window.location.href = '../inquiry.php';
            </script>";
            exit();
        }

        $landlordid = $property['landlordid'];
        $totalBeds = intval($property['bed']);
        $roomPrice = floatval($property['price']);


        $stmt_room = $conn->prepare("
            SELECT bed_quantity
            FROM room_status
            WHERE property_addid = ? AND room = ?
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt_room->execute([$property_addid, $selectroom]);
        $roomData = $stmt_room->fetch(PDO::FETCH_ASSOC);

        if (!$roomData) {
            $current_bed_quantity = $totalBeds;
        } else {
            $current_bed_quantity = intval($roomData['bed_quantity']);
        }


        if ($current_bed_quantity <= 0) {
            echo "<script>
                alert('No available beds in this room.\\\\nPlease select a different room.');
                window.location.href = '../inquiry.php';
            </script>";
            exit();
        }


        $tenantsInRoom = $totalBeds - $current_bed_quantity + 1;
        $splitBalance = $roomPrice / $tenantsInRoom;


        if ($amount > $splitBalance) {
            $formattedSplit = number_format($splitBalance, 2);
            $formattedAmount = number_format($amount, 2);

            echo "<script>
                alert('ga surubra bayad moh (₱$formattedSplit)! Panubaa lang.');
                window.location.href = '../inquiry.php';
            </script>";
            exit();
        }

        
        if ($tenantBalance < $amount) {
            $formattedTenantBalance = number_format($tenantBalance, 2);
            $formattedAmount = number_format($amount, 2);

            echo "<script>
                alert('Insufficient balance! Your current balance: ₱$formattedTenantBalance');
                window.location.href = '../inquiry.php';
            </script>";
            exit();
        }

        
        $finalBalance = $splitBalance - $amount;

        if ($finalBalance < 0) {
            $finalBalance = 0;
        }

        
        $conn->beginTransaction();

        
        $newTenantBalance = $tenantBalance - $amount;

        $updateTenant = $conn->prepare("
            UPDATE tenant_register 
            SET balance = :new_balance
            WHERE tenantid = :tenantid
        ");

        $updateTenant->execute([
            'new_balance' => $newTenantBalance,
            'tenantid' => $tenantid
        ]);

      
        $new_bed_quantity = $current_bed_quantity - 1;

        
        $updateBalances = $conn->prepare("
            UPDATE room_status 
            SET balance = :new_balance,
                total_price = :new_total_price
            WHERE property_addid = :property_addid 
            AND room = :room 
            AND status IN ('Reservation', 'Checked-in')
            AND balance > 0
        ");

        $newIndividualBalance = $roomPrice / ($tenantsInRoom);
        $updateBalances->execute([
            'new_balance' => $newIndividualBalance,
            'new_total_price' => $roomPrice,
            'property_addid' => $property_addid,
            'room' => $selectroom
        ]);

      
        $insert = $conn->prepare("
            INSERT INTO room_status
            (landlordid, property_addid, tenantid, latitude, longitude, firstname, lastname,
             checkin, payment, amount, balance, total_price, number, room, bed, bed_quantity, status)
            VALUES
            (:landlordid, :property_addid, :tenantid, :latitude, :longitude, :firstname, :lastname,
             :checkin, :payment, :amount, :balance, :total_price, :number, :room, :bed, :bed_quantity, 'Reservation')
        ");

        $insert->bindParam(':landlordid', $landlordid);
        $insert->bindParam(':property_addid', $property_addid);
        $insert->bindParam(':tenantid', $tenantid);
        $insert->bindParam('latitude', $latitude);
        $insert->bindParam('longitude', $longitude);
        $insert->bindParam(':firstname', $firstname);
        $insert->bindParam(':lastname', $lastname);
        $insert->bindParam(':checkin', $check_in);
        $insert->bindParam(':payment', $payment);
        $insert->bindParam(':amount', $amount);
        $insert->bindParam(':balance', $finalBalance);
        $insert->bindParam(':total_price', $roomPrice);
        $insert->bindParam(':number', $number);
        $insert->bindParam(':room', $selectroom);
        $insert->bindParam(':bed', $totalBeds);
        $insert->bindParam(':bed_quantity', $new_bed_quantity);

        $insert->execute();

        $conn->commit();

        $formattedSplit = number_format($splitBalance, 2);
        $formattedAmount = number_format($amount, 2);
        $formattedFinalBalance = number_format($finalBalance, 2);
        $formattedNewTenantBalance = number_format($newTenantBalance, 2);

        echo "<script>
            alert('BOOKING SUCCESSFUL! Your Share: ₱$formattedSplit');
            window.location.href = '../inquiry.php';
        </script>";
        exit();
    } catch (Exception $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log("Booking error: " . $e->getMessage());
        echo "<script>
            alert('BOOKING FAILED! Error: " . addslashes($e->getMessage()) . "');
            window.location.href = '../inquiry.php';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('Invalid request. Please submit the booking form.');
        window.location.href = '../inquiry.php';
    </script>";
    exit();
}
