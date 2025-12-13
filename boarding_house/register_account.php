<?php
session_start();
include('register_conn.php');

if (isset($_POST['create'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $number = $_POST['number'];
    $address = $_POST['address'];
    $user_type = $_POST['user_type'];

    $tenant_sql = "INSERT INTO tenant_register 
        (firstname, lastname, email, password, age, number, address)
        VALUES (:firstname, :lastname, :email, :password, :age, :number, :address)";

    $landlord_sql = "INSERT INTO landlord 
        (firstname, lastname, email, password, age, number, address)
        VALUES (:firstname, :lastname, :email, :password, :age, :number, :address)";

    $data = [
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':password' => $password,
        ':age' => $age,
        ':number' => $number,
        ':address' => $address
    ];

    if ($user_type === 'tenant') {
        $query_run = $pdo->prepare($tenant_sql);
    } elseif ($user_type === 'landlord') {
        $query_run = $pdo->prepare($landlord_sql);
    } else {
        $_SESSION['message'] = "Invalid user type.";
        header('Location: tenant_register.php');
        exit(0);
    }

    $query_execute = $query_run->execute($data);

    if ($query_execute) {
        if ($user_type === 'tenant') {
            header('Location: tenant_login.php');
        } else {
            header('Location: tenant_login.php');
        }
        exit(0);
    } else {
        header('Location: tenant_register.php');
        exit(0);
    }
}
