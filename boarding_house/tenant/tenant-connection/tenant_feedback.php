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
    $description = $_POST['description'] ?? '';
    $rate = $_POST['rating'] ?? 0;

    if (!$tenantid) {
        die("User not logged in properly. Please log in again.");
    }

    $sql = "INSERT INTO admin_review (userid, firstname, lastname, role, description, rate)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(1, $tenantid, PDO::PARAM_INT);
    $stmt->bindParam(2, $firstname, PDO::PARAM_STR);
    $stmt->bindParam(3, $lastname, PDO::PARAM_STR);
    $stmt->bindParam(4, $role, PDO::PARAM_STR);
    $stmt->bindParam(5, $description, PDO::PARAM_STR);
    $stmt->bindParam(6, $rate, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "<script>
                alert('Thank you for your feedback!');
                window.location.href = '../dashboard.php';
              </script>";
    } else {
        echo "Database error: " . implode(" ", $stmt->errorInfo());
    }
}
