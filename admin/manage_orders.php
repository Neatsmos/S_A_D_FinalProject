<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Manage Orders</h1>

<div class="action-bar" style="margin: 1rem 0;">
    <a href="../create_order.php" class="btn btn-primary">Create New Order</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Bill No</th>
                <th>Order Date</th>
                <th>Customer</th>
                <th>Employee</th>
                <th>Total Amount</th>
                <th>Payment Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("
                SELECT o.*, c.Customer_Name, e.Employee_Name, 
                       CASE WHEN p.Pay_Id IS NOT NULL THEN 'Paid' ELSE 'Pending' END as Payment_Status
                FROM Orders o 
                LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
                LEFT JOIN Employees e ON o.Employee_Id = e.Employee_Id 
                LEFT JOIN Payment p ON o.Bill_No = p.Bill_No 
                ORDER BY o.Order_Date DESC
            ");
            
            while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $status_class = $order['Payment_Status'] == 'Paid' ? 'in-stock' : 'low-stock';
                
                echo "<tr class='{$status_class}'>
                        <td>#{$order['Bill_No']}</td>
                        <td>{$order['Order_Date']}</td>
                        <td>{$order['Customer_Name']}</td>
                        <td>{$order['Employee_Name']}</td>
                        <td>$ {$order['Total_Amount']}</td>
                        <td>{$order['Payment_Status']}</td>
                        <td>
                            <a href='order_details.php?id={$order['Bill_No']}' class='btn btn-info'>View Details</a>
                            <a href='../print_receipt.php?bill_no={$order['Bill_No']}' class='btn btn-warning' target='_blank'>Receipt</a>
                            " . ($order['Payment_Status'] == 'Pending' ? 
                            "<a href='../process_payment.php?bill_no={$order['Bill_No']}' class='btn btn-success'>Process Payment</a>" : "") . "
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<style>
.in-stock { background-color: #d4edda; }
.low-stock { background-color: #fff3cd; }
</style>

<?php include '../includes/footer.php'; ?>