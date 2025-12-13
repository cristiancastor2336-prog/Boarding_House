<?php 
$tenant_id = $_SESSION['tenantid'] ?? null;

if (!$tenant_id) {
    header("Location:tenant_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_property'])) {
    $room_status_id = $_POST['room_status_id'];
    $payment_amount = floatval($_POST['payment_amount']);

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("SELECT 
        la.price as property_price,
        la.title,
        la.landlordid,
        r.balance as property_balance,
        r.checkin,
        r.id,
        r.room,
        t.balance as total_balance,
        t.firstname,
        t.lastname
        FROM landlord_add la
        JOIN room_status r ON la.property_addid = r.property_addid
        JOIN tenant_register t ON r.tenantid = t.tenantid
        WHERE r.id = :room_status_id 
        AND r.tenantid = :tenant_id");
        $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
        $stmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
        $stmt->execute();
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$property) {
            throw new Exception("Property not found or not assigned to you.");
        }

        $property_balance = floatval($property['property_balance']);
        $total_balance = floatval($property['total_balance']);
        $property_price = floatval($property['property_price']);
        $landlord_id = $property['landlordid'];

        if ($payment_amount <= 0) {
            throw new Exception("Payment amount must be greater than zero.");
        }

        if ($payment_amount > $property_balance) {
            throw new Exception("Payment amount cannot exceed your remaining balance for this property.");
        }

        if ($payment_amount > $total_balance) {
            throw new Exception("Payment amount exceeds your available total balance.");
        }

        $new_property_balance = $property_balance - $payment_amount;
        $new_total_balance = $total_balance - $payment_amount;

        $new_property_balance = max(0, round($new_property_balance, 2));
        $new_total_balance = max(0, round($new_total_balance, 2));

        $stmt = $conn->prepare("UPDATE room_status 
        SET balance = :new_balance 
        WHERE id = :room_status_id 
        AND tenantid = :tenant_id");
        $stmt->bindParam(':new_balance', $new_property_balance, PDO::PARAM_STR);
        $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
        $stmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE tenant_register 
        SET balance = :new_balance 
        WHERE tenantid = :tenant_id");
        $stmt->bindParam(':new_balance', $new_total_balance, PDO::PARAM_STR);
        $stmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
        $stmt->execute();

        
        
        $stmt = $conn->prepare("SELECT amount FROM room_status WHERE id = :room_status_id");
        $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
        $stmt->execute();
        $current_amount_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $current_amount = 0;
        if ($current_amount_data && isset($current_amount_data['amount'])) {
            $current_amount = floatval($current_amount_data['amount']);
        }
        
        $new_total_amount = $current_amount + $payment_amount;
        
        $stmt = $conn->prepare("UPDATE room_status 
        SET amount = :new_amount 
        WHERE id = :room_status_id");
        $stmt->bindParam(':new_amount', $new_total_amount, PDO::PARAM_STR);
        $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
        $stmt->execute();

        // Alternative approach if you want to append to a text field (like CSV of payments):
        // $stmt = $conn->prepare("UPDATE room_status 
        //                        SET amount = CONCAT(COALESCE(amount, ''), :payment_amount, ',')
        //                        WHERE id = :room_status_id");
        // $stmt->bindParam(':payment_amount', $payment_amount, PDO::PARAM_STR);
        // $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
        // $stmt->execute();

        if ($landlord_id) {
            $stmt = $conn->prepare("SELECT balance FROM landlord WHERE landlordid = :landlord_id");
            $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
            $stmt->execute();
            $landlord_data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($landlord_data) {
                $landlord_current_balance = floatval($landlord_data['balance']);
                $landlord_new_balance = $landlord_current_balance + $payment_amount;

                $stmt = $conn->prepare("UPDATE landlord 
                SET balance = :new_balance 
                WHERE landlordid = :landlord_id");
                $stmt->bindParam(':new_balance', $landlord_new_balance, PDO::PARAM_STR);
                $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
                $stmt->execute();
            }
        }

        if ($new_property_balance <= 0) {
            $stmt = $conn->prepare("UPDATE room_status 
            SET status = 'Paid' 
            WHERE id = :room_status_id 
            AND tenantid = :tenant_id");
            $stmt->bindParam(':room_status_id', $room_status_id, PDO::PARAM_INT);
            $stmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        $conn->commit();

        $_SESSION['success_message'] = "Payment of ₱" . number_format($payment_amount, 2) . " successfully processed for " . htmlspecialchars($property['title']) . "!";
        if ($new_property_balance <= 0) {
            $_SESSION['success_message'] .= " This property is now fully paid!";
        }
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error_message'] = "Payment failed: " . $e->getMessage();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

try {
    $tenantStmt = $conn->prepare("SELECT balance FROM tenant_register WHERE tenantid = :tenant_id");
    $tenantStmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
    $tenantStmt->execute();
    $tenantData = $tenantStmt->fetch(PDO::FETCH_ASSOC);

    $tenant_balance = $tenantData ? floatval($tenantData['balance']) : 0;

    $stmt = $conn->prepare("SELECT 
    la.property_addid, 
    la.title, 
    la.location, 
    la.price,
    la.landlordid, 
    la.room,
    la.bed,
    la.latitude,
    la.longitude,
    r.id as room_status_id,
    r.status as room_status,
    r.checkin,
    r.room as room_number,
    r.balance as property_balance,
    r.amount as total_paid_amount,
    t.balance as total_balance
    FROM landlord_add la
    JOIN room_status r ON la.property_addid = r.property_addid
    JOIN tenant_register t ON r.tenantid = t.tenantid
    WHERE r.tenantid = :tenant_id
    ORDER BY la.property_addid DESC");

    $stmt->bindParam(':tenant_id', $tenant_id, PDO::PARAM_INT);
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $propertiesWithCoords = 0;
    foreach ($properties as $property) {
        if (isset($property['latitude']) && isset($property['longitude']) && !empty($property['latitude']) && !empty($property['longitude'])) {
            $propertiesWithCoords++;
        }
    }
} catch (Exception $e) {
    echo "Error fetching data: " . $e->getMessage();
    $tenant_balance = 0;
    $properties = [];
    $propertiesWithCoords = 0;
}

include('tenant-connection/tenant-conn/conn.php');

$feedbacks = [];
try {
    $columnCheck = $conn->query("SHOW COLUMNS FROM admin_review LIKE 'created_at'");
    $hasCreatedAt = $columnCheck->rowCount() > 0;

    if ($hasCreatedAt) {
        $sql = "SELECT firstname, lastname, description, rate, DATE_FORMAT(created_at, '%b %d, %Y') AS date_posted
        FROM landlord_review
        WHERE role = 'tenant'
        ORDER BY created_at DESC";
    } else {
        $sql = "SELECT firstname, lastname, description, rate, 'Unknown Date' AS date_posted
        FROM landlord_review
        WHERE role = 'tenant'
        ORDER BY rate DESC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $feedbacks = $stmt->fetchAll();
} catch (Exception $e) {
    $feedbacks = [];
}


?>