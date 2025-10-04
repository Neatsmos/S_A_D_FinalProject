<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<?php
$bill_no = $_GET['bill_no'] ?? 0;

if (!$bill_no) 
    {
    header("Location: orders.php");
    exit();
}

// Get order and payment details
$stmt = $pdo->prepare("
    SELECT o.*, c.Customer_Name, p.Pay_Date, p.Pay_By 
    FROM Orders o 
    LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
    LEFT JOIN Payment p ON o.Bill_No = p.Bill_No 
    WHERE o.Bill_No = ?
");
$stmt->execute([$bill_no]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="success-container">
    <div class="success-card card">
        <div class="success-icon">✅</div>
        <h1>Payment Successful!</h1>
        <p>Thank you for your payment. Your order has been processed successfully.</p>
        
        <div class="order-summary">
            <h3>Order Summary</h3>
            <div class="summary-details">
                <p><strong>Bill Number:</strong> #<?php echo $order['Bill_No']; ?></p>
                <p><strong>Customer:</strong> <?php echo $order['Customer_Name']; ?></p>
                <p><strong>Total Amount:</strong> $ <?php echo $order['Total_Amount']; ?></p>
                <p><strong>Payment Method:</strong> <?php echo $order['Pay_By']; ?></p>
                <p><strong>Payment Date:</strong> <?php echo $order['Pay_Date']; ?></p>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="print_receipt.php?bill_no=<?php echo $bill_no; ?>" class="btn btn-primary" target="_blank">
                Print Receipt
            </a>
            <a href="create_order.php" class="btn btn-success">
                Create New Order
            </a>
            <a href="orders.php" class="btn btn-info">
                View All Orders
            </a>
        </div>
    </div>
</div>

<style>
.success-container {
    max-width: 600px;
    margin: 2rem auto;
    text-align: center;
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.success-card h1 {
    color: #28a745;
    margin-bottom: 1rem;
}

.order-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin: 2rem 0;
    text-align: left;
}

.summary-details p {
    margin: 0.5rem 0;
    padding: 0.5rem 0;
    border-bottom: 1px solid #dee2e6;
}

.summary-details p:last-child {
    border-bottom: none;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.action-buttons .btn {
    min-width: 150px;
}
</style>

<?php include 'includes/footer.php'; ?>