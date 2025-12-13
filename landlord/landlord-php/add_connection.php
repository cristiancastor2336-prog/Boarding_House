<?php
session_start();
include('add_conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: ../../tenant_login.php");
    exit();
}

if (isset($_POST['addproperty'])) {
    $landlordid = $_SESSION['landlordid'] ?? null;
    
    if (!$landlordid) {
        $_SESSION['message'] = "Invalid landlord ID.";
        $_SESSION['message_type'] = "danger";
        header("Location: ../my_property.php");
        exit();
    }

    $title = $_POST['title'] ?? '';
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';
    $bed = $_POST['bed'] ?? '';
    $rooms = $_POST['rooms'] ?? '';
    $price = $_POST['price'] ?? '';
    $lot = $_POST['lot'] ?? '';
    $room = $_POST['room'] ?? '';
    $location = $_POST['location'] ?? '';
    $latitude = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';

    $feature1 = $_POST['feature1'] ?? '';
    $feature2 = $_POST['feature2'] ?? '';
    $feature3 = $_POST['feature3'] ?? '';
    $feature4 = $_POST['feature4'] ?? '';
    $feature5 = $_POST['feature5'] ?? '';
    $feature6 = $_POST['feature6'] ?? '';

    try {
        $conn->beginTransaction();

        $upload_dir = "../uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $featured = $_FILES['featured']['name'] ?? '';
        $gallery = $_FILES['gallery']['name'] ?? '';
        $permit = $_FILES['permit']['name'] ?? '';

        $featured_path = $upload_dir . basename($featured);
        $gallery_path = $upload_dir . basename($gallery);
        $permit_path = $upload_dir . basename($permit);

        $featured_uploaded = move_uploaded_file($_FILES['featured']['tmp_name'], $featured_path);
        $gallery_uploaded = move_uploaded_file($_FILES['gallery']['tmp_name'], $gallery_path);
        $permit_uploaded = move_uploaded_file($_FILES['permit']['tmp_name'], $permit_path);

        if ($featured_uploaded && $gallery_uploaded && $permit_uploaded) {
            $stmt = $conn->prepare("INSERT INTO landlord_add 
                (landlordid, title, type, rooms, description, bed, price, lot, room, location, latitude, longitude, featured, gallery, permit, status)
                VALUES (:landlordid, :title, :type, :rooms, :description, :bed, :price, :lot, :room, :location, :latitude, :longitude, :featured, :gallery, :permit, 'Pending')");

            $stmt->bindParam(':landlordid', $landlordid);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':rooms', $rooms);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':bed', $bed);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':lot', $lot);
            $stmt->bindParam(':room', $room);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':featured', $featured);
            $stmt->bindParam(':gallery', $gallery);
            $stmt->bindParam(':permit', $permit);
            $stmt->bindParam(':latitude', $latitude);
            $stmt->bindParam(':longitude', $longitude);

            $stmt->execute();

            $property_addid = $conn->lastInsertId();

            $stmt2 = $conn->prepare("INSERT INTO amenities 
                (landlordid, property_addid, feature1, feature2, feature3, feature4, feature5, feature6)
                VALUES (:landlordid, :property_addid, :feature1, :feature2, :feature3, :feature4, :feature5, :feature6)");

            $stmt2->bindParam(':landlordid', $landlordid);
            $stmt2->bindParam(':property_addid', $property_addid);
            $stmt2->bindParam(':feature1', $feature1);
            $stmt2->bindParam(':feature2', $feature2);
            $stmt2->bindParam(':feature3', $feature3);
            $stmt2->bindParam(':feature4', $feature4);
            $stmt2->bindParam(':feature5', $feature5);
            $stmt2->bindParam(':feature6', $feature6);

            $stmt2->execute();

            $conn->commit();

            

        } else {
            throw new Exception("Error uploading one or more images.");
        }

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        
        $_SESSION['message'] = "Error adding property: " . $e->getMessage();
        $_SESSION['message_type'] = "danger";
    }

    header("Location: ../my_property.php");
    exit();
}
?>