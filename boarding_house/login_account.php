<?php
session_start();
include('register_conn.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $tenant_query = "SELECT * FROM tenant_register WHERE email = :email AND password = :password LIMIT 1";
    $tenant_stmt = $pdo->prepare($tenant_query);
    $tenant_stmt->execute([':email' => $email, ':password' => $password]);
    $tenant = $tenant_stmt->fetch(PDO::FETCH_ASSOC);

    if ($tenant) {
        $_SESSION['user_type'] = 'tenant';
        $_SESSION['tenantid'] = $tenant['tenantid'];
        $_SESSION['firstname'] = $tenant['firstname'];
        $_SESSION['lastname'] = $tenant['lastname'];
        $_SESSION['tenant_name'] = $tenant['firstname'] . ' ' . $tenant['lastname'];

        echo "<script>
            alert('Dashboard');
            window.location.href = 'tenant/dashboard.php';
        </script>";
        exit();
    }

    $landlord_query = "SELECT * FROM landlord WHERE email = :email AND password = :password LIMIT 1";
    $landlord_stmt = $pdo->prepare($landlord_query);
    $landlord_stmt->execute([':email' => $email, ':password' => $password]);
    $landlord = $landlord_stmt->fetch(PDO::FETCH_ASSOC);

    if ($landlord) {
        $_SESSION['user_type'] = 'landlord';
        $_SESSION['landlordid'] = $landlord['landlordid'];
        $_SESSION['firstname'] = $landlord['firstname'];
        $_SESSION['lastname'] = $landlord['lastname'];
        $_SESSION['landlord_name'] = $landlord['firstname'] . ' ' . $landlord['lastname'];


        echo "<script>
            alert('Dashboard');
            window.location.href = 'landlord/landlord_dashboard.php';
        </script>";
        exit();
    }

    $admin_query = "Select * FROM admin WHERE email =:email AND password = :password LIMIT 1";
    $admin_stmt = $pdo->prepare($admin_query);
    $admin_stmt->execute([':email' => $email,  'password' => $password]);
    $admin = $admin_stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $_SESSION['user_type'] = 'admin';
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['firstname'] = $admin['firstname'];
        $_SESSION['lastname'] = $admin['lastname'];
        $_SESSION['admin_name'] = $admin['firstname'] . ' ' . $admin['lastname'];



        echo "<script>
            alert('Dashboard');
            window.location.href = 'admin/admin_dashboard.php';
        </script>";
        exit();
    }
}

echo "<script>
        alert('Incorrect email or password.');
        window.location.href = 'tenant_login.php';
    </script>";
exit();
