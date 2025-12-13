<?php
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    try {
        $stmt = $conn->prepare("SELECT featured FROM landlord_add WHERE property_addid = :id");
        $stmt->bindParam(':id', $delete_id);
        $stmt->execute();
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($property) {
            if (!empty($property['featured'])) {
                $image_path = "uploads/" . $property['featured'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            
            $stmt = $conn->prepare("DELETE FROM landlord_add WHERE property_addid = :id");
            $stmt->bindParam(':id', $delete_id);
            $stmt->execute();
            
            $_SESSION['message_type'] = 'success';
        }
        
        header("Location: my_property.php");
        exit();
        
    } catch (Exception $e) {
        $_SESSION['message'] = 'Error deleting property: ' . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
    }
}

try {
    $stmt = $conn->prepare("SELECT * FROM landlord_add ORDER BY property_addid DESC");
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $properties = [];
}
?>