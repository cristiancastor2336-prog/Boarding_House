<?php 
try {
    $stmt = $conn->prepare("SELECT approveid, title, property_addid, landlordid
    FROM listing_approval 
    WHERE landlordid = :landlordid
    ORDER BY approveid DESC");
    $stmt->execute([':landlordid' => $_SESSION['landlordid']]);
    $propertiesApproval = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $propertiesApproval = [];
}

try {
    $stmt = $conn->prepare("SELECT tenantid, landlordid, amount, created_at
    FROM room_status 
    WHERE landlordid = :landlordid
    ORDER BY created_at ASC");
    $stmt->execute([':landlordid' => $_SESSION['landlordid']]);
    $roomStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalTenants = count($roomStatus);
    $totalAmount = 0;

    $monthlyData = [];
    foreach ($roomStatus as $r) {
        $totalAmount += $r['amount'];

        $date = date('Y-m-d', strtotime($r['created_at']));

        if (!isset($monthlyData[$date])) {
            $monthlyData[$date] = 0;
        }
        $monthlyData[$date] += $r['amount'];
    }

    $chartLabels = array_keys($monthlyData);
    $chartData = array_values($monthlyData);

    if (empty($chartLabels)) {
        $chartLabels = ['No Data'];
        $chartData = [0];
    }
} catch (Exception $e) {
    $roomStatus = [];
    $totalTenants = 0;
    $totalAmount = 0;
    $chartLabels = ['No Data'];
    $chartData = [0];
}

try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total_properties 
    FROM listing_approval 
    WHERE landlordid = :landlordid");
    $stmt->execute([':landlordid' => $_SESSION['landlordid']]);
    $propertyResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalProperties = $propertyResult['total_properties'] ?? 0;
} catch (Exception $e) {
    $totalProperties = 0;
}

try {
    $stmt = $conn->prepare("SELECT 
    COUNT(*) as total_orders,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders
    FROM orders 
    WHERE landlordid = :landlordid");
    $stmt->execute([':landlordid' => $_SESSION['landlordid']]);
    $orderStats = $stmt->fetch(PDO::FETCH_ASSOC);

    $totalOrders = $orderStats['total_orders'] ?? 0;
    $pendingOrders = $orderStats['pending_orders'] ?? 0;
    $completedOrders = $orderStats['completed_orders'] ?? 0;
} catch (Exception $e) {
    $totalOrders = 0;
    $pendingOrders = 0;
    $completedOrders = 0;
}

?>