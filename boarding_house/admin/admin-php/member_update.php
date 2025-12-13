<?php
session_start();
include('conn.php');

if (isset($_POST['action'])) {
    $approveid = $_POST['property_addid'];
    $action = $_POST['action'];

    try {
        $checkStmt = $conn->prepare("SELECT * FROM listing_approval WHERE approveid = :approveid");
        $checkStmt->bindParam(':approveid', $approveid, PDO::PARAM_INT);
        $checkStmt->execute();
        $listing = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($listing) {
            if (isset($listing['property_addid'])) {
                $property_addid = $listing['property_addid'];
            } 
            else {
                $findStmt = $conn->prepare("SELECT property_addid FROM landlord_add WHERE title = :title AND location = :location LIMIT 1");
                $findStmt->bindParam(':title', $listing['title']);
                $findStmt->bindParam(':location', $listing['location']);
                $findStmt->execute();
                $landlordProp = $findStmt->fetch(PDO::FETCH_ASSOC);
                
                if ($landlordProp) {
                    $property_addid = $landlordProp['property_addid'];
                } else {
                    $_SESSION['message'] = "Error: Could not find corresponding property in landlord_add table";
                    header("Location: ../member.php");
                    exit();
                }
            }
            
            if ($action === 'Approved') {
                $updateListing = $conn->prepare("UPDATE listing_approval SET status = 'Approved' WHERE approveid = :approveid");
                $updateListing->bindParam(':approveid', $approveid, PDO::PARAM_INT);
                $updateListing->execute();
                
                if (isset($property_addid)) {
                    $updateLandlord = $conn->prepare("UPDATE landlord_add SET status = 'Approved' WHERE property_addid = :property_addid");
                    $updateLandlord->bindParam(':property_addid', $property_addid, PDO::PARAM_INT);
                    $updateLandlord->execute();
                }
                
                $_SESSION['message'];
                
            } elseif ($action === 'No Payment') {
                $updateListing = $conn->prepare("UPDATE listing_approval SET status = 'No Payment' WHERE approveid = :approveid");
                $updateListing->bindParam(':approveid', $approveid, PDO::PARAM_INT);
                $updateListing->execute();
                
                if (isset($property_addid)) {
                    $updateLandlord = $conn->prepare("UPDATE landlord_add SET status = 'No Payment' WHERE property_addid = :property_addid");
                    $updateLandlord->bindParam(':property_addid', $property_addid, PDO::PARAM_INT);
                    $updateLandlord->execute();
                }
                
                $_SESSION['message'];
            }
            
        } else {
            $_SESSION['message'];
        }
        
    } catch (Exception $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        error_log("Update error: " . $e->getMessage());
    }

    header("Location: ../member.php");
    exit();
}
?>