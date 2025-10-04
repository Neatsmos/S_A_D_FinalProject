<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        // Get the next available Product_Id
        $stmt = $pdo->query("SELECT MAX(Product_Id) FROM Products");
        $max_id = $stmt->fetchColumn();
        $new_id = $max_id ? $max_id + 1 : 1;
        
        $stmt = $pdo->prepare("INSERT INTO Products (Product_Id, Product_Name, Price, Qty) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $new_id,
            $_POST['Product_Name'],
            $_POST['Price'],
            $_POST['Qty']
        ]);
        
        $_SESSION['message'] = "Product added successfully!";
    } 
    elseif ($action == 'edit') {
        $stmt = $pdo->prepare("UPDATE Products SET Product_Name = ?, Price = ?, Qty = ? WHERE Product_Id = ?");
        $stmt->execute([
            $_POST['Product_Name'],
            $_POST['Price'],
            $_POST['Qty'],
            $_POST['Product_Id']
        ]);
        
        $_SESSION['message'] = "Product updated successfully!";
    }
} 
elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    
    // Check if product is used in any orders
    $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM Order_Details WHERE Product_Id = ?");
    $check_stmt->execute([$id]);
    $order_count = $check_stmt->fetchColumn();
    
    if ($order_count > 0) {
        $_SESSION['message'] = "Cannot delete product. It is used in existing orders.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM Products WHERE Product_Id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Product deleted successfully!";
    }
}

header("Location: manage_products.php");
exit();
?>