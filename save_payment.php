<?php
include 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bill_no = $_POST['bill_no'];
    $amount = $_POST['amount'];
    $pay_by = $_POST['pay_by'];
    $pay_date = $_POST['pay_date'];
    $transaction_id = $_POST['transaction_id'] ?? null;
    
    try {
        $pdo->beginTransaction();
        
        // Get next Pay_Id
        $stmt = $pdo->query("SELECT MAX(Pay_Id) FROM Payment");
        $max_pay_id = $stmt->fetchColumn();
        $new_pay_id = $max_pay_id ? $max_pay_id + 1 : 1;
        
        // Insert payment record
        $payment_stmt = $pdo->prepare("
            INSERT INTO Payment (Pay_Id, Bill_No, Pay_Date, Pay_By) 
            VALUES (?, ?, ?, ?)
        ");
        $payment_stmt->execute([
            $new_pay_id,
            $bill_no,
            $pay_date,
            $pay_by
        ]);
        
        $pdo->commit();
        
        $_SESSION['message'] = "Payment processed successfully for Order #" . $bill_no;
        header("Location: payment_success.php?bill_no=" . $bill_no);
        exit();
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['message'] = "Error processing payment: " . $e->getMessage();
        header("Location: process_payment.php?bill_no=" . $bill_no);
        exit();
    }
} else {
    header("Location: orders.php");
    exit();
}
?>