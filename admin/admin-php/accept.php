<?php
session_start();
include('conn.php');

if (isset($_POST['approve'])) {
    $property_addid = $_POST['property_addid'];
    $landlordid = $_POST['landlordid'];

    try {
        $stmt = $conn->prepare("SELECT * FROM landlord_add WHERE property_addid = :property_addid");
        $stmt->bindParam(':property_addid', $property_addid, PDO::PARAM_INT);
        $stmt->execute();
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($property) {
            $insert = $conn->prepare("
                INSERT INTO listing_approval 
                (property_addid, landlordid, title, type, description, price, location, start_date, due_date, property_price, balance, status) 
                VALUES (:property_addid, :landlordid,  :title, :type, :description, :price, :location, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), '10000', '10000', 'Approved')
            ");
            
            $insert->execute([
                ':property_addid' => $property['property_addid'],
                ':landlordid' => $landlordid,
                ':title' => $property['title'],
                ':type' => $property['type'],
                ':description' => $property['description'],
                ':price' => $property['price'],
                ':location' => $property['location']
            ]);

            $update = $conn->prepare("UPDATE landlord_add SET status = 'Approved' WHERE property_addid = :property_addid");
            $update->bindParam(':property_addid', $property_addid, PDO::PARAM_INT);
            $update->execute();
        }
    } catch (Exception $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
    }

    header("Location: ../accept_property.php");
    exit();
}
?>
