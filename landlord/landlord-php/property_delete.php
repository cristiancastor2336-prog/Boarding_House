<?php
session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

include('conn-php/delete_conn.php');

if (isset($_GET['id'])) {
    $property_id = $_GET['id'];

    try {
        $stmt = $conn->prepare("SELECT featured, gallery, permit FROM landlord_add WHERE property_addid = ?");
        $stmt->execute([$property_id]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($property) {
            $images = [
                $property['featured'],
                $property['gallery']

            ];

            foreach ($images as $img) {
                if (!empty($img)) {
                    $upload_paths = [
                        "uploads/" . $img,
                        "../uploads/" . $img,
                        "landlord-php/uploads/" . $img,
                        "../landlord-php/uploads/" . $img
                    ];

                    foreach ($upload_paths as $path) {
                        if (file_exists($path)) {
                            unlink($path);
                            break;
                        }
                    }
                }
            }

            $deleteAmenitiesStmt = $conn->prepare("DELETE FROM amenities WHERE property_addid = ?");
            $deleteAmenitiesStmt->execute([$property_id]);

            $deletePropertyStmt = $conn->prepare("DELETE FROM landlord_add WHERE property_addid = ?");
            $deletePropertyStmt->execute([$property_id]);

        } else {
            $_SESSION['message'] = "Property not found!";
            $_SESSION['message_type'] = "danger";
        }

    } catch (Exception $e) {
        $_SESSION['message'] = "Error deleting property: " . $e->getMessage();
        $_SESSION['message_type'] = "danger";
    }
} else {
    $_SESSION['message'] = "No property ID specified!";
    $_SESSION['message_type'] = "danger";
}

header("Location: ../my_property.php");
exit();
?>