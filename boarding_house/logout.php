<?php
session_start();

if (isset($_SESSION['user_type'])) {

    if ($_SESSION['user_type'] === 'landlord') {
        unset($_SESSION['user_type']);
        unset($_SESSION['landlord_id']);
        unset($_SESSION['landlord_name']);
        
        header("Location: tenant_login.php?logout=landlord");
        exit();
    }

    if ($_SESSION['user_type'] === 'tenant') {
        unset($_SESSION['user_type']);
        unset($_SESSION['tenant_id']);
        unset($_SESSION['tenant_name']);
        
        header("Location: tenant_login.php?logout=tenant");
        exit();
    }
}

header("Location: tenant_login.php");
exit();
?>
