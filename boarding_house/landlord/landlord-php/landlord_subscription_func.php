<?php 
$landlord_id = $_SESSION['landlordid'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_property'])) {
    $property_id = $_POST['property_id'];
    $payment_amount = floatval($_POST['payment_amount']);

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("SELECT balance, property_price, due_date FROM listing_approval WHERE property_addid = :property_id AND landlordid = :landlord_id");
        $stmt->bindParam(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
        $stmt->execute();
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$property) {
            throw new Exception("Property not found.");
        }

        $current_balance = floatval($property['balance']);
        $property_price = floatval($property['property_price']);
        $due_date = $property['due_date'];

        $today = date('Y-m-d');
        $is_due_date = ($today >= $due_date);

        if ($payment_amount <= 0) {
            throw new Exception("Payment amount must be greater than zero.");
        }

        if ($payment_amount > $current_balance) {
            throw new Exception("Payment amount cannot exceed the remaining balance.");
        }

        $stmt = $conn->prepare("SELECT balance FROM landlord WHERE landlordid = :landlord_id");
        $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
        $stmt->execute();
        $landlord = $stmt->fetch(PDO::FETCH_ASSOC);

        $landlord_balance = floatval($landlord['balance']);

        if ($payment_amount > $landlord_balance) {
            throw new Exception("Insufficient landlord balance.");
        }

        $new_property_balance = $current_balance - $payment_amount;

        $stmt = $conn->prepare("UPDATE listing_approval SET balance = :new_balance WHERE property_addid = :property_id");
        $stmt->bindParam(':new_balance', $new_property_balance, PDO::PARAM_STR);
        $stmt->bindParam(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->execute();

        $new_landlord_balance = $landlord_balance - $payment_amount;

        $stmt = $conn->prepare("UPDATE landlord SET balance = :new_balance WHERE landlordid = :landlord_id");
        $stmt->bindParam(':new_balance', $new_landlord_balance, PDO::PARAM_STR);
        $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
        $stmt->execute();

        // Record payment transaction (uncomment if you have this table)
        // $stmt = $conn->prepare("INSERT INTO payment_transactions (property_addid, landlordid, amount_paid, payment_date, previous_balance, new_balance) 
        //                        VALUES (:property_id, :landlord_id, :amount, NOW(), :prev_balance, :new_balance)");
        // $stmt->bindParam(':property_id', $property_id, PDO::PARAM_INT);
        // $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
        // $stmt->bindParam(':amount', $payment_amount, PDO::PARAM_STR);
        // $stmt->bindParam(':prev_balance', $current_balance, PDO::PARAM_STR);
        // $stmt->bindParam(':new_balance', $new_property_balance, PDO::PARAM_STR);
        // $stmt->execute();

        $conn->commit();

        $_SESSION['success_message'] = "Payment of ₱" . number_format($payment_amount, 2) . " successfully processed!";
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
    $stmt = $conn->prepare("SELECT la.property_addid, la.title, la.type, la.description, 
    la.property_price, la.balance, la.location, la.status, 
    la.start_date, la.due_date,
    ld.balance as landlord_balance
    FROM listing_approval la
    LEFT JOIN landlord ld ON la.landlordid = ld.landlordid
    WHERE la.status = 'Approved' 
    AND la.landlordid = :landlord_id
    ORDER BY la.property_addid DESC");
    $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "Error fetching properties: " . $e->getMessage();
    $properties = [];
}

$landlord_balance = 0;
try {
    $stmt = $conn->prepare("SELECT balance FROM landlord WHERE landlordid = :landlord_id");
    $stmt->bindParam(':landlord_id', $landlord_id, PDO::PARAM_INT);
    $stmt->execute();
    $landlord_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($landlord_data) {
        $landlord_balance = floatval($landlord_data['balance']);
    }
} catch (Exception $e) {
    echo "Error fetching landlord balance: " . $e->getMessage();
}

?>