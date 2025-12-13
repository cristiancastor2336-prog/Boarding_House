<?php 
if (isset($_POST['cashin_landlord'])) {
    $landlordid = $_POST['landlordid'];
    $cashin_amount = $_POST['cashin_amount'];
    
    if ($cashin_amount > 0) {
        try {
            $stmt = $conn->prepare("UPDATE landlord SET balance = balance + :amount WHERE landlordid = :landlordid");
            $stmt->execute([':amount' => $cashin_amount, ':landlordid' => $landlordid]);
            
            $stmt2 = $conn->prepare("INSERT INTO landlord_transactions (landlordid, amount, type, date) VALUES (:landlordid, :amount, 'cash_in', NOW())");
            $stmt2->execute([':landlordid' => $landlordid, ':amount' => $cashin_amount]);
            
            echo "<script>alert('Successfully added ₱" . number_format($cashin_amount, 2) . " to landlord balance.');</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error updating landlord balance: " . $e->getMessage() . "');</script>";
        }
    }
}

if (isset($_POST['cashin_tenant'])) {
    $tenantid = $_POST['tenantid'];
    $cashin_amount = $_POST['cashin_amount'];
    
    if ($cashin_amount > 0) {
        try {
            $stmt = $conn->prepare("UPDATE tenant_register SET balance = balance + :amount WHERE tenantid = :tenantid");
            $stmt->execute([':amount' => $cashin_amount, ':tenantid' => $tenantid]);
            
            $stmt2 = $conn->prepare("INSERT INTO tenant_transactions (tenantid, amount, type, date) VALUES (:tenantid, :amount, 'cash_in', NOW())");
            $stmt2->execute([':tenantid' => $tenantid, ':amount' => $cashin_amount]);
            
            echo "<script>alert('Successfully added ₱" . number_format($cashin_amount, 2) . " to tenant balance.');</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error updating tenant balance: " . $e->getMessage() . "');</script>";
        }
    }
}

try {
    $stmt = $conn->prepare("SELECT landlordid, firstname, lastname, email, age, number, address, balance FROM landlord ORDER BY firstname");
    $stmt->execute();
    $landlords = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "<script>alert('Error fetching landlords: " . $e->getMessage() . "');</script>";
    $landlords = [];
}

try {
    $stmt = $conn->prepare("SELECT tenantid, firstname, lastname, email, age, number, address, balance FROM tenant_register ORDER BY firstname");
    $stmt->execute();
    $tenants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "<script>alert('Error fetching tenants: " . $e->getMessage() . "');</script>";
    $tenants = [];
}

?>