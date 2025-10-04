<?php
include 'includes/db_connect.php';

if (isset($_GET['bill_no'])) {
    $bill_no = $_GET['bill_no'];
    
    try {
        $pdo->beginTransaction();
        
        // First, restore product quantities from order details
        $restore_stmt = $pdo->prepare("
            UPDATE Products p
            JOIN Order_Details od ON p.Product_Id = od.Product_Id
            SET p.Qty = p.Qty + od.Qty
            WHERE od.Bill_No = ?
        ");
        $restore_stmt->execute([$bill_no]);
        
        // Delete payment records associated with the order
        $delete_payment_stmt = $pdo->prepare("DELETE FROM Payment WHERE Bill_No = ?");
        $delete_payment_stmt->execute([$bill_no]);
        
        // Delete order details
        $delete_details_stmt = $pdo->prepare("DELETE FROM Order_Details WHERE Bill_No = ?");
        $delete_details_stmt->execute([$bill_no]);
        
        // Finally delete the order
        $delete_order_stmt = $pdo->prepare("DELETE FROM Orders WHERE Bill_No = ?");
        $delete_order_stmt->execute([$bill_no]);
        
        $pdo->commit();
        
        $_SESSION['message'] = "Order #{$bill_no} has been deleted successfully!";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['message'] = "Error deleting order: " . $e->getMessage();
    }
    
    header("Location: orders.php");
    exit();
} else {
    header("Location: orders.php");
    exit();
}
?>