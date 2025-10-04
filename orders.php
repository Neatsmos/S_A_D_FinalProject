<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<h1>Orders Management</h1>

<div class="action-bar" style="margin: 1rem 0;">
    <a href="create_order.php" class="btn btn-primary">Create New Order</a>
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
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("
                SELECT o.*, c.Customer_Name, e.Employee_Name 
                FROM Orders o 
                LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
                LEFT JOIN Employees e ON o.Employee_Id = e.Employee_Id 
                ORDER BY o.Order_Date DESC
            ");
            
            while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>#{$order['Bill_No']}</td>
                        <td>{$order['Order_Date']}</td>
                        <td>{$order['Customer_Name']}</td>
                        <td>{$order['Employee_Name']}</td>
                        <td>$ {$order['Total_Amount']}</td>
                        <td>
                            <a href='admin/order_details.php?id={$order['Bill_No']}' class='btn btn-info'>View</a>
                            <a href='print_receipt.php?bill_no={$order['Bill_No']}' class='btn btn-warning' target='_blank'>Receipt</a>
                            <a href='delete_order.php?bill_no={$order['Bill_No']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete order #{$order['Bill_No']}? This action cannot be undone.\")'>Delete</a>
                        </td>
                      </tr>";
            }
            
            if ($stmt->rowCount() == 0) {
                echo "<tr><td colspan='6' style='text-align: center;'>No orders found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>