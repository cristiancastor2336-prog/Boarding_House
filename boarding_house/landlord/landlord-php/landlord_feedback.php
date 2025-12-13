<?php
session_start();
include('conn-php/landlord_conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: ../../tenant_login.php");
    exit();
}

if (isset($_POST['submit_feedback'])) {
    $landlordid = $_SESSION['landlordid'] ?? null;
    $firstname = $_SESSION['firstname'] ?? '';
    $lastname = $_SESSION['lastname'] ?? '';
    $role = $_SESSION['user_type'] ?? 'landlord';
    $description = $_POST['description'] ?? '';
    $rate = $_POST['rating'] ?? 0;

    if (!$landlordid) {
        die("User not logged in properly. Please log in again.");
    }

    $sql = "INSERT INTO admin_review (userid, firstname, lastname, role, description, rate)
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssi", $landlordid, $firstname, $lastname, $role, $description, $rate);

    if ($stmt->execute()) {
        echo "<script>
                alert('Thank you for your feedback!');
                window.location.href = '../landlord_dashboard.php';
              </script>";
    } else {
        echo "Database error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
