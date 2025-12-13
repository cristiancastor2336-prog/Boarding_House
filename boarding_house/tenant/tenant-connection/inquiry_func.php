<?php

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT featured, gallery, type, price, location, bed, rooms, lot, title, room, description, landlordid, latitude, longitude FROM landlord_add WHERE property_addid = ?");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    $_SESSION['message_type'] = "danger";
    header("Location: dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT feature1, feature2, feature3, feature4, feature5, feature6 FROM amenities WHERE property_addid = ?");
$stmt->execute([$id]);
$amenities = $stmt->fetch(PDO::FETCH_ASSOC);

$featured = "../landlord/uploads/" . $property['featured'];
$gallery  = "../landlord/uploads/" . $property['gallery'];

function calculateRoomSplitBalance($conn, $property_addid, $roomName, $totalBeds, $roomPrice)
{
    $tenantCountQuery = $conn->prepare("
        SELECT COUNT(*) as tenant_count 
        FROM room_status 
        WHERE property_addid = ? 
        AND room = ? 
        AND status IN ('Reservation', 'Occupied')
    ");
    $tenantCountQuery->execute([$property_addid, $roomName]);
    $tenantData = $tenantCountQuery->fetch(PDO::FETCH_ASSOC);

    $currentTenants = intval($tenantData['tenant_count']);
    $availableBeds = $totalBeds - $currentTenants;

    $splitBalance = $roomPrice / ($currentTenants + 1);

    return [
        'available_beds' => $availableBeds,
        'split_balance' => $splitBalance,
        'current_tenants' => $currentTenants
    ];
}
?>