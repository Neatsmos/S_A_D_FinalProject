<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<?php
$bill_no = $_GET['bill_no'] ?? 0;

if (!$bill_no)
{
    header("Location: orders.php");
    exit();
}

// Get order details
$order_stmt = $pdo->prepare("
    SELECT o.*, c.Customer_Name, c.Contact, e.Employee_Name, p.Pay_Date, p.Pay_By 
    FROM Orders o 
    LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
    LEFT JOIN Employees e ON o.Employee_Id = e.Employee_Id 
    LEFT JOIN Payment p ON o.Bill_No = p.Bill_No 
    WHERE o.Bill_No = ?
");
$order_stmt->execute([$bill_no]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

// Get order items
$items_stmt = $pdo->prepare("
    SELECT od.*, p.Product_Name, p.Price 
    FROM Order_Details od 
    JOIN Products p ON od.Product_Id = p.Product_Id 
    WHERE od.Bill_No = ?
");
$items_stmt->execute([$bill_no]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="receipt-container" id="receipt">
    <div class="receipt-header">
        <h1>☕ Coffee Shop</h1>
        <p>123 Coffee Street,DP,PP City</p>
        <p>Phone: (+885) 067970971</p>
        <p>Telegram: ណាង ​នាត/@sinath67</p>
    </div>
    
    <div class="receipt-info">
        <div class="receipt-row">
            <span><strong>Bill No:</strong> #<?php echo $order['Bill_No']; ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Date:</strong> <?php echo $order['Order_Date']; ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Customer:</strong> <?php echo $order['Customer_Name']; ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Served by:</strong> <?php echo $order['Employee_Name']; ?></span>
        </div>
    </div>
    
    <div class="receipt-items">
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo $item['Product_Name']; ?></td>
                    <td><?php echo $item['Qty']; ?></td>
                    <td>$ <?php echo $item['Price']; ?></td>
                    <td>$ <?php echo number_format($item['Price'] * $item['Qty'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="receipt-total">
        <div class="total-row">
            <strong>Total Amount: $ <?php echo $order['Total_Amount']; ?></strong>
        </div>
        <?php if ($order['Pay_By']): ?>
        <div class="payment-info">
            <p><strong>Payment By:</strong> <?php echo $order['Pay_By']; ?></p>
            <p><strong>Payment Date:</strong> <?php echo $order['Pay_Date']; ?></p>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="receipt-footer">
        <p>Thank you for your visit!</p>
        <p>** This is a computer generated receipt **</p>
    </div>
</div>

<div class="print-actions" style="text-align: center; margin: 2rem 0;">
    <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
    <a href="orders.php" class="btn btn-info">Back to Orders</a>
</div>

<style>
@media print {
    .navbar, .print-actions, footer {
        display: none;
    }
    
    .receipt-container {
        box-shadow: none;
        border: 1px solid #000;
        padding: 20px;
    }
}

.receipt-container {
    max-width: 400px;
    margin: 0 auto;
    background: white;
    padding: 2rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.receipt-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 1rem;
    margin-bottom: 1rem;
}

.receipt-header h1 {
    margin: 0;
    color: #6f4e37;
}

.receipt-info {
    margin-bottom: 1rem;
}

.receipt-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.receipt-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
}

.receipt-table th,
.receipt-table td {
    padding: 0.5rem;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.receipt-table th {
    border-bottom: 2px solid #000;
}

.receipt-total {
    border-top: 2px solid #000;
    padding-top: 1rem;
    margin-top: 1rem;
}

.total-row {
    text-align: right;
    font-size: 1.2rem;
}

.payment-info {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px dashed #ddd;
}

.receipt-footer {
    text-align: center;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #ddd;
    font-size: 0.9rem;
    color: #666;
}
</style>

<?php include 'includes/footer.php'; ?>