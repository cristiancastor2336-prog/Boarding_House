<?php
session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

include('add_conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $property_id = $_POST['property_id'];
        $title = $_POST['title'];
        $location = $_POST['location'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $status = $_POST['status'];

        $featured_image = '';
        if (isset($_FILES['featured']) && $_FILES['featured']['error'] === 0) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['featured']['name']);
            $targetFile = $uploadDir . $fileName;

            $check = getimagesize($_FILES['featured']['tmp_name']);
            if ($check !== false) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (in_array($check['mime'], $allowedTypes)) {
                    if (move_uploaded_file($_FILES['featured']['tmp_name'], $targetFile)) {
                        $featured_image = $fileName;

                        $stmt = $conn->prepare("SELECT featured FROM landlord_add WHERE property_addid = :id");
                        $stmt->bindParam(':id', $property_id);
                        $stmt->execute();
                        $old_image = $stmt->fetchColumn();

                        if ($old_image && file_exists($uploadDir . $old_image)) {
                            unlink($uploadDir . $old_image);
                        }
                    } else {
                        $_SESSION['message'] = 'Failed to upload image.';
                        $_SESSION['message_type'] = 'danger';
                        header("Location: ../my_property.php");
                        exit();
                    }
                } else {
                    $_SESSION['message_type'] = 'danger';
                    header("Location: ../my_property.php");
                    exit();
                }
            } else {
                $_SESSION['message'] = 'File is not an image.';
                $_SESSION['message_type'] = 'danger';
                header("Location: ../my_property.php");
                exit();
            }
        }

        if (!empty($featured_image)) {
            $stmt = $conn->prepare("UPDATE landlord_add SET title = :title, location = :location, price = :price, description = :description, status = :status, featured = :featured WHERE property_addid = :id");
            $stmt->bindParam(':featured', $featured_image);
        } else {
            $stmt = $conn->prepare("UPDATE landlord_add SET title = :title, location = :location, price = :price, description = :description, status = :status WHERE property_addid = :id");
        }

        $stmt->bindParam(':id', $property_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);

        $stmt->execute();
    } catch (Exception $e) {
        $_SESSION['message'] = 'Error updating property: ' . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
    }

    echo "<script>
        alert('successfully edit');
        window.location.href = '../my_property.php';
      </script>";
    exit();
} else {
    header("Location: ../my_property.php");
    exit();
}
