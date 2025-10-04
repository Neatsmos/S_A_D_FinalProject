<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        // Get the next available Customer_Id
        $stmt = $pdo->query("SELECT MAX(Customer_Id) FROM Customers");
        $max_id = $stmt->fetchColumn();
        $new_id = $max_id ? $max_id + 1 : 1;
        
        $stmt = $pdo->prepare("INSERT INTO Customers (Customer_Id, Customer_Name, Contact, Address) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $new_id,
            $_POST['Customer_Name'],
            $_POST['Contact'],
            $_POST['Address']
        ]);
        
        $_SESSION['message'] = "Customer added successfully!";
    } 
    elseif ($action == 'edit') {
        $stmt = $pdo->prepare("UPDATE Customers SET Customer_Name = ?, Contact = ?, Address = ? WHERE Customer_Id = ?");
        $stmt->execute([
            $_POST['Customer_Name'],
            $_POST['Contact'],
            $_POST['Address'],
            $_POST['Customer_Id']
        ]);
        
        $_SESSION['message'] = "Customer updated successfully!";
    }
} 
elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    
    // Check if customer has any orders
    $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM Orders WHERE Customer_Id = ?");
    $check_stmt->execute([$id]);
    $order_count = $check_stmt->fetchColumn();
    
    if ($order_count > 0) {
        $_SESSION['message'] = "Cannot delete customer. They have existing orders.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM Customers WHERE Customer_Id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Customer deleted successfully!";
    }
}

header("Location: manage_customers.php");
exit();
?>