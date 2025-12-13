<?php 
try {
    $stmt = $conn->prepare("SELECT approveid, title, property_addid, landlordid
    FROM listing_approval 
    ORDER BY approveid DESC");
    $stmt->execute();
    $propertiesApproval = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $propertiesApproval = [];
}

try {
    $stmt = $conn->prepare("SELECT tenantid, landlordid, amount, created_at
    FROM room_status 
    ORDER BY created_at ASC");
    $stmt->execute();
    $roomStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalTenants = count($roomStatus);
    
    $totalIncome = 0;
    $monthlyData = [];
    foreach ($roomStatus as $r) {
        $totalIncome += $r['amount'];
        
        $monthYear = date('M Y', strtotime($r['created_at']));
        
        if (!isset($monthlyData[$monthYear])) {
            $monthlyData[$monthYear] = 0;
        }
        $monthlyData[$monthYear] += $r['amount'];
    }
    
    $sortedDates = array_keys($monthlyData);
    sort($sortedDates);
    $lastSixMonths = array_slice($sortedDates, -6);
    
    $chartLabels = $lastSixMonths;
    $chartData = [];
    foreach ($lastSixMonths as $month) {
        $chartData[] = $monthlyData[$month] ?? 0;
    }
    
} catch (Exception $e) {
    $roomStatus = [];
    $totalTenants = 0;
    $totalIncome = 0;
    $chartLabels = ['No Data'];
    $chartData = [0];
}

try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total_properties 
    FROM listing_approval");
    $stmt->execute();
    $propertyResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalProperties = $propertyResult['total_properties'] ?? 0;
} catch (Exception $e) {
    $totalProperties = 0;
}

try {
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT landlordid) as total_landlords 
    FROM listing_approval");
    $stmt->execute();
    $landlordResult = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalLandlords = $landlordResult['total_landlords'] ?? 0;
} catch (Exception $e) {
    $totalLandlords = 0;
}

try {
    $stmt = $conn->prepare("SELECT 
    COUNT(*) as total_orders,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders
    FROM orders");
    $stmt->execute();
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