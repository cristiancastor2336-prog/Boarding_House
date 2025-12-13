<?php
session_start();
include('../../tenant/tenant-connection/tenant-conn/conn.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'landlord') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingId = $_POST['bookingId'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $archiveDate = $_POST['archiveDate'] ?? '';
    
    if (empty($bookingId) || empty($reason) || empty($archiveDate)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM room_status WHERE id = ? AND landlordid = ?");
        $stmt->execute([$bookingId, $_SESSION['landlordid']]);
        $currentBooking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$currentBooking) {
            echo json_encode(['success' => false, 'message' => 'Booking not found']);
            exit();
        }
        
        $updateStmt = $conn->prepare("
            UPDATE room_status 
            SET status = 'Archived', 
                archive_reason = ?
            WHERE id = ? AND landlordid = ?
        ");
        
        $result = $updateStmt->execute([
            $reason, 
            $bookingId, 
            $_SESSION['landlordid']
        ]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Booking archived successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to archive booking']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>