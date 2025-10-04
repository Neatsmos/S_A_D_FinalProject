<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<div class="container">
    <h1>Setup Sample Data</h1>
    
    <?php
    try {
        // Insert sample customers
        $pdo->exec("INSERT IGNORE INTO Customers (Customer_Id, Customer_Name, Contact, Address) VALUES 
            (1, 'John Doe', 'john@email.com', '123 Main St'),
            (2, 'Jane Smith', 'jane@email.com', '456 Oak Ave'),
            (3, 'Mike Johnson', 'mike@email.com', '789 Pine Rd'),
            (4, 'Sarah Wilson', 'sarah@email.com', '321 Elm St'),
            (5, 'David Brown', 'david@email.com', '654 Maple Ave')");
        
        // Insert sample employees
        $pdo->exec("INSERT IGNORE INTO Employees (Employee_Id, Employee_Name, Position) VALUES 
            (1, 'Alice Cooper', 'Manager'),
            (2, 'Bob Parker', 'Barista'),
            (3, 'Carol Davis', 'Cashier'),
            (4, 'Eve Miller', 'Barista')");
        
        // Insert sample products
        $pdo->exec("INSERT IGNORE INTO Products (Product_Id, Product_Name, Price, Qty) VALUES 
            (1, 'Espresso', 3.50, 50),
            (2, 'Cappuccino', 4.25, 30),
            (3, 'Latte', 4.50, 25),
            (4, 'Americano', 3.75, 40),
            (5, 'Mocha', 4.75, 20),
            (6, 'Green Tea', 2.50, 20),
            (7, 'Black Tea', 2.25, 15),
            (8, 'Croissant', 2.75, 15),
            (9, 'Chocolate Muffin', 3.25, 12),
            (10, 'Blueberry Scone', 3.50, 10)");
        
        // Insert sample orders
        $pdo->exec("INSERT IGNORE INTO Orders (Bill_No, Order_Date, Customer_Id, Employee_Id, Total_Amount) VALUES 
            (1, '2024-01-15', 1, 2, 8.25),
            (2, '2024-01-15', 2, 3, 7.50),
            (3, '2024-01-16', 3, 2, 12.75),
            (4, '2024-01-16', 4, 4, 9.25),
            (5, '2024-01-17', 5, 3, 15.50)");
        
        // Insert sample order details
        $pdo->exec("INSERT IGNORE INTO Order_Details (Bill_No, Product_Id, Qty) VALUES 
            (1, 1, 1), (1, 8, 1),
            (2, 2, 1), (2, 6, 1),
            (3, 3, 2), (3, 4, 1), (3, 9, 2),
            (4, 5, 1), (4, 8, 1), (4, 10, 1),
            (5, 2, 2), (5, 3, 1), (5, 7, 1), (5, 9, 1)");
        
        // Insert sample payments
        $pdo->exec("INSERT IGNORE INTO Payment (Pay_Id, Bill_No, Pay_Date, Pay_By) VALUES 
            (1, 1, '2024-01-15', 'Cash'),
            (2, 2, '2024-01-15', 'Credit Card'),
            (3, 3, '2024-01-16', 'Digital Wallet'),
            (4, 4, '2024-01-16', 'Cash'),
            (5, 5, '2024-01-17', 'Debit Card')");
        
        echo "<div class='alert alert-success'>
                <h3>✅ Sample Data Inserted Successfully!</h3>
                <p><strong>Customers:</strong> 5 records inserted</p>
                <p><strong>Employees:</strong> 4 records inserted</p>
                <p><strong>Products:</strong> 10 records inserted</p>
                <p><strong>Orders:</strong> 5 records inserted</p>
                <p><strong>Order Details:</strong> 13 records inserted</p>
                <p><strong>Payments:</strong> 5 records inserted</p>
                <p>The database has been populated with sample data. You can now use the coffee shop management system.</p>
            </div>";
            
        echo "<div class='action-buttons' style='text-align: center; margin: 2rem 0;'>
                <a href='index.php' class='btn btn-primary'>Go to Homepage</a>
                <a href='create_order.php' class='btn btn-success'>Create New Order</a>
                <a href='admin/dashboard.php' class='btn btn-info'>Admin Dashboard</a>
            </div>";
        
    } catch(PDOException $e) {
        echo "<div class='alert alert-danger'>
                <h3>❌ Setup Error</h3>
                <p>Error: " . $e->getMessage() . "</p>
                <p>This may be because the sample data already exists in the database.</p>
            </div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>