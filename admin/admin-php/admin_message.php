<?php 
session_start();
include('conn.php');

if (isset($_SESSION['user_type']) || $_SESSION['user_type'] !=='admin') {
    header("Location: ../../tenant_login.php");
    exit();
}

if (isset($_POST['send'])) {
    $admin_id = $_SESSION['admin_id'] ?? null;

    if (!$admin_id) {
        header("Location: ../admin_chat.php");
    }

    
}
?>
