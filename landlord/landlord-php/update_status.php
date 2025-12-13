<?php
session_start();
include('../../tenant/tenant-connection/tenant-conn/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    header("Location: tenant_login.php");
    exit();
}

if (isset($_POST['mark_occupied'])) {
    $property_addid = $_POST['property_addid'];
    $tenantid = $_POST['tenantid'];
    
    $update_stmt = $conn->prepare("
        UPDATE room_status 
        SET status = 'Occupied' 
        WHERE property_addid = ? AND tenantid = ? AND status = 'Archived'
    ");
    
    if ($update_stmt->execute([$property_addid, $tenantid])) {
        echo "<script>alert('Property marked as occupied successfully!');</script>";
    } else {
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingId = $_POST['editBookingId'] ?? '';
    $status = $_POST['editStatus'] ?? '';
    $room = $_POST['editRoom'] ?? '';
    $checkin = $_POST['editCheckin'] ?? '';
    
    if (empty($bookingId) || empty($status)  || empty($checkin)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }
    
    try {
        $stmt = $conn->prepare("SELECT status FROM room_status WHERE id = ? AND landlordid = ?");
        $stmt->execute([$bookingId, $_SESSION['landlordid']]);
        $currentBooking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$currentBooking) {
            echo json_encode(['success' => false, 'message' => 'Booking not found']);
            exit();
        }
        
        $updateStmt = $conn->prepare("
            UPDATE room_status 
            SET status = ?, room = ?, checkin = ?
            WHERE id = ? AND landlordid = ?
        ");
        
        $result = $updateStmt->execute([
            $status, 
            $room, 
            $checkin, 
            $bookingId, 
            $_SESSION['landlordid']
        ]);
        
        if ($result) {
            if ($currentBooking['status'] === 'Reserved' && $status === 'Occupied') {
            }
            
            echo json_encode(['success' => true, 'message' => 'Booking updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update booking']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>