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
    SELECT o.*, c.Customer_Name, e.Employee_Name 
    FROM Orders o 
    LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
    LEFT JOIN Employees e ON o.Employee_Id = e.Employee_Id 
    WHERE o.Bill_No = ?
");
$order_stmt->execute([$bill_no]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) 
{
    echo "<div class='alert alert-danger'>Order not found</div>";
    include 'includes/footer.php';
    exit();
}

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


<h1>Process Payment</h1>
<div class="payment-container">
    <div class="order-details card">

        <h3>Order Details - Bill #<?php echo $order['Bill_No']; ?></h3>
        <div class="order-info">
            <p><strong>Customer:</strong> <?php echo $order['Customer_Name']; ?></p>
            <p><strong>Employee:</strong> <?php echo $order['Employee_Name']; ?></p>
            <p><strong>Order Date:</strong> <?php echo $order['Order_Date']; ?></p>
        </div>
        
        <h4>Order Items</h4>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo $item['Product_Name']; ?></td>
                            <td>$ <?php echo $item['Price']; ?></td>
                            <td><?php echo $item['Qty']; ?></td>
                            <td>$ <?php echo number_format($item['Price'] * $item['Qty'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;"><strong>Total Amount:</strong></td>
                        <td><strong>$ <?php echo $order['Total_Amount']; ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="payment-form card">
        <h3>Payment Information</h3>
        <form method="POST" action="save_payment.php">
            <input type="hidden" name="bill_no" value="<?php echo $bill_no; ?>">
            <input type="hidden" name="amount" value="<?php echo $order['Total_Amount']; ?>">
            
            <div class="form-group">
                <label>Payment Method:</label>
                <select name="pay_by" required>
                    <option value="">Select Payment Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="Digital Wallet">Digital Wallet</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Payment Date:</label>
                <input type="date" name="pay_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Transaction ID (if any):</label>
                <input type="text" name="transaction_id" placeholder="Optional transaction reference">
            </div>
            
            <div class="payment-summary">
                <div class="payment-total">
                    <strong>Amount to Pay: $ <?php echo $order['Total_Amount']; ?></strong>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 1rem;">
                Process Payment
            </button>
            
            <a href="orders.php" class="btn btn-danger" style="width: 100%; margin-top: 0.5rem;">
                Cancel
            </a>
        </form>
    </div>
</div>

<style>
.payment-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin: 2rem 0;
}

.order-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.order-info p {
    margin: 0.5rem 0;
}

.payment-summary {
    background: #e9ecef;
    padding: 1rem;
    border-radius: 4px;
    text-align: center;
}

.payment-total {
    font-size: 1.2rem;
    color: #28a745;
}

@media (max-width: 768px) {
    .payment-container {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>