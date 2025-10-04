<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop Management System</title>
    <link rel="stylesheet" href="/coffee-shop/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h2>☕ Coffee Shop</h2>
                </div>
                <ul class="nav-menu">
                    <li><a href="/coffee-shop/index.php">Home</a></li>
                    <li><a href="/coffee-shop/products.php">Products</a></li>
                    <li><a href="/coffee-shop/create_order.php">Orders</a></li>
                    <li><a href="/coffee-shop/orders.php">View Orders</a></li>
                    <li><a href="/coffee-shop/inventory.php">Inventory</a></li>
                    <li><a href="/coffee-shop/admin/dashboard.php">Admin</a></li>
                </ul>
            </div>
        </nav>
    </header>
    
    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>