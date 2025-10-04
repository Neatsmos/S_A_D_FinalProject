<?php
include 'includes/db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    try {
        $pdo->beginTransaction();
        
        // Get next Bill_No
        $stmt = $pdo->query("SELECT MAX(Bill_No) FROM Orders");
        $max_bill = $stmt->fetchColumn();
        $new_bill_no = $max_bill ? $max_bill + 1 : 1;
        
        // Insert order
        $order_stmt = $pdo->prepare("
            INSERT INTO Orders (Bill_No, Order_Date, Customer_Id, Employee_Id, Total_Amount) 
            VALUES (?, CURDATE(), ?, ?, ?)
        ");
        $order_stmt->execute([
            $new_bill_no,
            $input['customer_id'],
            $input['employee_id'],
            $input['total_amount']
        ]);
        
        // Insert order details and update product quantities
        foreach ($input['items'] as $item) {
            // Insert order detail
            $detail_stmt = $pdo->prepare("
                INSERT INTO Order_Details (Bill_No, Product_Id, Qty) 
                VALUES (?, ?, ?)
            ");
            $detail_stmt->execute([
                $new_bill_no,
                $item['productId'],
                $item['quantity']
            ]);
            
            // Update product quantity
            $update_stmt = $pdo->prepare("
                UPDATE Products SET Qty = Qty - ? WHERE Product_Id = ?
            ");
            $update_stmt->execute([
                $item['quantity'],
                $item['productId']
            ]);
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'bill_no' => $new_bill_no,
            'message' => 'Order created successfully'
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Error creating order: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>