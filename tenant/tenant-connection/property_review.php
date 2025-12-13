<?php
session_start();
include('tenant-conn/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'tenant') {
    header("Location: tenant_login.php");
    exit();
}

if (isset($_POST['submit_feedback'])) {
    $tenantid = $_SESSION['tenantid'] ?? null;
    $firstname = $_SESSION['firstname'] ?? '';
    $lastname = $_SESSION['lastname'] ?? '';
    $role = $_SESSION['user_type'] ?? 'tenant';
    $landlordid = $_POST['landlordid'] ?? null;
    $property_addid = $_POST['property_addid'] ?? null;
    $description = $_POST['description'] ?? '';
    $rate = $_POST['rating'] ?? 0;

    if (!$tenantid) {
        die("User not logged in properly. Please log in again.");
    }

    // Debug: Check if landlordid is received
    error_log("Landlord ID received: " . $landlordid);
    error_log("Property ID received: " . $property_addid);

    $sql = "INSERT INTO landlord_review (userid, property_addid, landlordid, firstname, lastname, role, description, rate)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    // CORRECT ORDER: userid, property_addid, landlordid, firstname, lastname, role, description, rate
    $stmt->bindParam(1, $tenantid, PDO::PARAM_INT);
    $stmt->bindParam(2, $property_addid, PDO::PARAM_STR);
    $stmt->bindParam(3, $landlordid, PDO::PARAM_STR);  // Fixed: landlordid at position 3
    $stmt->bindParam(4, $firstname, PDO::PARAM_STR);
    $stmt->bindParam(5, $lastname, PDO::PARAM_STR);
    $stmt->bindParam(6, $role, PDO::PARAM_STR);
    $stmt->bindParam(7, $description, PDO::PARAM_STR);
    $stmt->bindParam(8, $rate, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<script>
                alert('Thank you for your feedback!');
                window.location.href = '../tenant_rental.php';
              </script>";
    } else {
        // Better error reporting
        $errorInfo = $stmt->errorInfo();
        echo "Database error: " . $errorInfo[2];
        error_log("Database error: " . implode(" ", $errorInfo));
    }
}
?>