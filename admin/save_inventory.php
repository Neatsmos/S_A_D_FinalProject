<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'update') {
        $product_id = $_POST['Product_Id'];
        $new_qty = $_POST['Qty'];
        $reason = $_POST['reason'];
        $notes = $_POST['notes'] ?? '';
        
        // Update product quantity
        $stmt = $pdo->prepare("UPDATE Products SET Qty = ? WHERE Product_Id = ?");
        $stmt->execute([$new_qty, $product_id]);
        
        $_SESSION['message'] = "Stock updated successfully!";
    }
}

header("Location: manage_inventory.php");
exit();
?>