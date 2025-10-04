<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">
            <span class="coffee-icon">☕</span>
            Welcome to Coffee Shop Management
        </h1>
        <p class="hero-subtitle">Manage your coffee shop operations efficiently with our comprehensive system</p>
        <div class="hero-features">
            <div class="feature-item">
                <i>📊</i>
                <span>Real-time Analytics</span>
            </div>
            <div class="feature-item">
                <i>⚡</i>
                <span>Quick Operations</span>
            </div>
            <div class="feature-item">
                <i>📈</i>
                <span>Growth Insights</span>
            </div>
        </div>
    </div>
</div>

<div class="stats-grid">
    <?php
    // Get total products
    $products_stmt = $pdo->query("SELECT COUNT(*) FROM Products");
    $total_products = $products_stmt->fetchColumn();
    
    // Get total orders
    $orders_stmt = $pdo->query("SELECT COUNT(*) FROM Orders");
    $total_orders = $orders_stmt->fetchColumn();
    
    // Get total customers
    $customers_stmt = $pdo->query("SELECT COUNT(*) FROM Customers");
    $total_customers = $customers_stmt->fetchColumn();
    
    // Get total employees
    $employees_stmt = $pdo->query("SELECT COUNT(*) FROM Employees");
    $total_employees = $employees_stmt->fetchColumn();
    ?>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_products; ?></div>
        <div class="stat-label">Total Products</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_orders; ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_customers; ?></div>
        <div class="stat-label">Total Customers</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?php echo $total_employees; ?></div>
        <div class="stat-label">Total Employees</div>
    </div>
</div>

<div class="recent-orders">
    <h2>Recent Orders</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Bill No</th>
                    <th>Order Date</th>
                    <th>Customer</th>
                    <th>Employee</th>
                    <th>Total Amount</th>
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
                    LIMIT 5
                ");
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$row['Bill_No']}</td>
                            <td>{$row['Order_Date']}</td>
                            <td>{$row['Customer_Name']}</td>
                            <td>{$row['Employee_Name']}</td>
                            <td>$ {$row['Total_Amount']}</td>
                          </tr>";
                }
                
                if ($stmt->rowCount() == 0) {
                    echo "<tr><td colspan='5' style='text-align: center; color: #999;'>No orders found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<style>
/* Hero Section with Coffee Theme */
.hero-section {
    background: linear-gradient(135deg, #6f4e37 0%, #8b5a2b 50%, #a86e3b 100%);
    color: white;
    margin-top: 1.5%;
    padding: 10rem 2rem;/*4*/
    text-align: center;
    position: relative;
    overflow: hidden;
    margin-bottom: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(111, 78, 55, 0.3);
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
    opacity: 0.1;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
}

.hero-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 2.5rem;
    font-weight: 700;
}

.coffee-icon {
    font-size: 4rem;
    animation: float 3s ease-in-out infinite;
}

.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 1.5rem;
    opacity: 0.9;
    font-weight: 300;
}

.hero-features {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 25px;
    backdrop-filter: blur(10px);
}

.feature-item i {
    font-size: 1.2rem;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

/* Enhanced Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
    padding: 0 1rem;
}

.stat-card {
    background: white;
    padding: 2rem 1.5rem;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    border-left: 5px solid #6f4e37;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #6f4e37, #8b5a2b);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #6f4e37;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1rem;
    color: #666;
    font-weight: 500;
}

/* Enhanced Recent Orders */
.recent-orders {
    background: white;
    margin: 2rem 1rem;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.recent-orders h2 {
    color: #6f4e37;
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.recent-orders h2::before {
    content: '📋';
    font-size: 1.3rem;
}

.table-container {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #eee;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

thead {
    background: linear-gradient(135deg, #6f4e37, #8b5a2b);
    color: white;
}

th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
}

td {
    padding: 1rem;
    border-bottom: 1px solid #eee;
    color: #555;
}

tbody tr {
    transition: background-color 0.3s ease;
}

tbody tr:hover {
    background-color: #f9f5f0;
}

tbody tr:last-child td {
    border-bottom: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-section {
        padding: 2rem 1rem;
        margin: 0 1rem 2rem;
    }
    
    .hero-title {
        font-size: 2rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .coffee-icon {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-features {
        gap: 1rem;
    }
    
    .feature-item {
        padding: 0.4rem 0.8rem;
        font-size: 0.9rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin: 1rem;
    }
    
    .stat-card {
        padding: 1.5rem 1rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .recent-orders {
        margin: 1rem;
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 1.5rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>



<?php include 'includes/footer.php'; ?>