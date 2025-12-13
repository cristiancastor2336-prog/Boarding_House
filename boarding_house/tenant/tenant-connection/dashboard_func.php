<?php 
try {
    $stmt = $conn->prepare("SHOW COLUMNS FROM landlord_add");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $selectColumns = ["property_addid", "title", "type", "price", "location", "featured", "status"];
    
    if (in_array('bed', $columns)) $selectColumns[] = "bed";
    if (in_array('rooms', $columns)) $selectColumns[] = "rooms";
    if (in_array('room', $columns)) $selectColumns[] = "room";
    if (in_array('latitude', $columns)) $selectColumns[] = "latitude";
    if (in_array('longitude', $columns)) $selectColumns[] = "longitude";
    
    $columnList = implode(", ", $selectColumns);
    
    $stmt = $conn->prepare("SELECT $columnList FROM landlord_add WHERE status = 'Approved' ORDER BY property_addid DESC");
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($properties as &$property) {
        $propertyId = $property['property_addid'];
        
        try {
            $imageStmt = $conn->prepare("SELECT image_path FROM property_images WHERE property_id = ? ORDER BY id");
            $imageStmt->execute([$propertyId]);
            $propertyImages = $imageStmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (!empty($propertyImages)) {
                $property['all_images'] = $propertyImages;
            } else {
                $property['all_images'] = !empty($property['featured']) ? [$property['featured']] : [];
            }
        } catch (Exception $e) {
            $property['all_images'] = !empty($property['featured']) ? [$property['featured']] : [];
        }
    }
    unset($property);
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    $properties = [];
}

$feedbacks = [];

try {
    $columnCheck = $conn->query("SHOW COLUMNS FROM admin_review LIKE 'created_at'");
    $hasCreatedAt = $columnCheck->rowCount() > 0;

    if ($hasCreatedAt) {
        $sql = "SELECT firstname, lastname, description, rate, DATE_FORMAT(created_at, '%b %d, %Y') AS date_posted
        FROM admin_review
        WHERE role = 'tenant'
        ORDER BY created_at DESC";
    } else {
        $sql = "SELECT firstname, lastname, description, rate, 'Unknown Date' AS date_posted
        FROM admin_review
        WHERE role = 'tenant'
        ORDER BY rate DESC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $feedbacks = $stmt->fetchAll();
} catch (Exception $e) {
    $feedbacks = [];
}

?>