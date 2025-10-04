<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        // Get the next available Employee_Id
        $stmt = $pdo->query("SELECT MAX(Employee_Id) FROM Employees");
        $max_id = $stmt->fetchColumn();
        $new_id = $max_id ? $max_id + 1 : 1;
        
        $stmt = $pdo->prepare("INSERT INTO Employees (Employee_Id, Employee_Name, Position) VALUES (?, ?, ?)");
        $stmt->execute([
            $new_id,
            $_POST['Employee_Name'],
            $_POST['Position']
        ]);
        
        $_SESSION['message'] = "Employee added successfully!";
    } 
    elseif ($action == 'edit') {
        $stmt = $pdo->prepare("UPDATE Employees SET Employee_Name = ?, Position = ? WHERE Employee_Id = ?");
        $stmt->execute([
            $_POST['Employee_Name'],
            $_POST['Position'],
            $_POST['Employee_Id']
        ]);
        
        $_SESSION['message'] = "Employee updated successfully!";
    }
} 
elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    
    // Check if employee has any orders
    $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM Orders WHERE Employee_Id = ?");
    $check_stmt->execute([$id]);
    $order_count = $check_stmt->fetchColumn();
    
    if ($order_count > 0) {
        $_SESSION['message'] = "Cannot delete employee. They have processed orders.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM Employees WHERE Employee_Id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Employee deleted successfully!";
    }
}

header("Location: manage_employees.php");
exit();
?>