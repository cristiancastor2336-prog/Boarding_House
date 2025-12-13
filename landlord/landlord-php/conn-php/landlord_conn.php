<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "boarding_house";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
