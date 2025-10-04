<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Admin Dashboard</h1>

<div class="dashboard-header">
    <div class="welcome-section">
        <h2>Welcome back, Administrator! 👋</h2>
        <p>Here's what's happening with your coffee shop today.</p>
    </div>
    <div class="current-time">
        <div class="time-display">
            <span id="currentDate"></span>
            <span id="currentTime"></span>
        </div>
    </div>
</div>

<div class="stats-grid">
    <?php
    // Total Sales
    $total_sales = $pdo->query("SELECT COALESCE(SUM(Total_Amount), 0) FROM Orders")->fetchColumn();
    
    // Today's Sales
    $today_sales = $pdo->query("SELECT COALESCE(SUM(Total_Amount), 0) FROM Orders WHERE Order_Date = CURDATE()")->fetchColumn();
    
    // Total Products
    $total_products = $pdo->query("SELECT COUNT(*) FROM Products")->fetchColumn();
    
    // Low Stock Products
    $low_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty < 10 AND Qty > 0")->fetchColumn();
    
    // Total Customers
    $total_customers = $pdo->query("SELECT COUNT(*) FROM Customers")->fetchColumn();
    
    // Total Employees
    $total_employees = $pdo->query("SELECT COUNT(*) FROM Employees")->fetchColumn();
    
    // Today's Orders
    $today_orders = $pdo->query("SELECT COUNT(*) FROM Orders WHERE Order_Date = CURDATE()")->fetchColumn();
    
    // Pending Orders (no payment)
    $pending_orders = $pdo->query("
        SELECT COUNT(*) FROM Orders o 
        LEFT JOIN Payment p ON o.Bill_No = p.Bill_No 
        WHERE p.Pay_Id IS NULL
    ")->fetchColumn();
    ?>
    
    <div class="stat-card sales-card">
        <div class="stat-icon">
            <i class="icon">💰</i>
        </div>
        <div class="stat-content">
            <div class="stat-number">$<?php echo number_format($total_sales, 2); ?></div>
            <div class="stat-label">Total Sales</div>
            <div class="stat-trend">
                <span class="trend-up">+12%</span> from last month
            </div>
        </div>
    </div>
    
    <div class="stat-card today-card">
        <div class="stat-icon">
            <i class="icon">📈</i>
        </div>
        <div class="stat-content">
            <div class="stat-number">$<?php echo number_format($today_sales, 2); ?></div>
            <div class="stat-label">Today's Sales</div>
            <div class="stat-trend">
                <span class="trend-up">+5%</span> from yesterday
            </div>
        </div>
    </div>
    
    <div class="stat-card orders-card">
        <div class="stat-icon">
            <i class="icon">📦</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $today_orders; ?></div>
            <div class="stat-label">Today's Orders</div>
            <div class="stat-trend">
                <?php echo $today_orders > 0 ? 'Active' : 'No orders yet'; ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card pending-card">
        <div class="stat-icon">
            <i class="icon">⏳</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $pending_orders; ?></div>
            <div class="stat-label">Pending Payments</div>
            <div class="stat-trend">
                <?php echo $pending_orders > 0 ? 'Needs attention' : 'All clear'; ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card products-card">
        <div class="stat-icon">
            <i class="icon">☕</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $total_products; ?></div>
            <div class="stat-label">Total Products</div>
            <div class="stat-trend">
                Active in menu
            </div>
        </div>
    </div>
    
    <div class="stat-card stock-card <?php echo $low_stock > 0 ? 'warning' : ''; ?>">
        <div class="stat-icon">
            <i class="icon">⚠️</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $low_stock; ?></div>
            <div class="stat-label">Low Stock Items</div>
            <div class="stat-trend">
                <?php echo $low_stock > 0 ? 'Restock needed' : 'Well stocked'; ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card customers-card">
        <div class="stat-icon">
            <i class="icon">👥</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $total_customers; ?></div>
            <div class="stat-label">Total Customers</div>
            <div class="stat-trend">
                Registered customers
            </div>
        </div>
    </div>
    
    <div class="stat-card employees-card">
        <div class="stat-icon">
            <i class="icon">👨‍💼</i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo $total_employees; ?></div>
            <div class="stat-label">Total Employees</div>
            <div class="stat-trend">
                Active staff
            </div>
        </div>
    </div>
</div>

<div class="dashboard-content">
    <div class="content-grid">
        <div class="quick-actions-section">
            <div class="card">
                <div class="card-header">
                    <h3>🚀 Quick Actions</h3>
                    <p>Frequently used operations</p>
                </div>
                <div class="quick-actions-grid">
                    <a href="../create_order.php" class="quick-action">
                        <div class="action-icon">➕</div>
                        <span>New Order</span>
                    </a>
                    <a href="manage_products.php?action=add" class="quick-action">
                        <div class="action-icon">☕</div>
                        <span>Add Product</span>
                    </a>
                    <a href="manage_customers.php?action=add" class="quick-action">
                        <div class="action-icon">👤</div>
                        <span>Add Customer</span>
                    </a>
                    <a href="manage_inventory.php" class="quick-action">
                        <div class="action-icon">📊</div>
                        <span>Check Stock</span>
                    </a>
                    <a href="../orders.php" class="quick-action">
                        <div class="action-icon">📋</div>
                        <span>View Orders</span>
                    </a>
                    <a href="manage_purchase_orders.php" class="quick-action">
                        <div class="action-icon">🛒</div>
                        <span>Purchase Orders</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="recent-activities-section">
            <div class="card">
                <div class="card-header">
                    <h3>📋 Recent Orders</h3>
                    <a href="manage_orders.php" class="view-all">View All →</a>
                </div>
                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $stmt = $pdo->query("
                                SELECT o.*, c.Customer_Name, p.Pay_Date,
                                       CASE WHEN p.Pay_Id IS NOT NULL THEN 'Paid' ELSE 'Pending' END as Payment_Status
                                FROM Orders o 
                                LEFT JOIN Customers c ON o.Customer_Id = c.Customer_Id 
                                LEFT JOIN Payment p ON o.Bill_No = p.Bill_No 
                                ORDER BY o.Order_Date DESC 
                                LIMIT 6
                            ");
                            
                            while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) 
                            {
                                $status_class = $order['Payment_Status'] == 'Paid' ? 'status-paid' : 'status-pending';
                                $time_ago = date('H:i', strtotime($order['Order_Date']));
                                
                                echo "<tr>
                                        <td class='order-number'>#{$order['Bill_No']}</td>
                                        <td class='customer-name'>{$order['Customer_Name']}</td>
                                        <td class='order-amount'>$ {$order['Total_Amount']}</td>
                                        <td><span class='status-badge {$status_class}'>{$order['Payment_Status']}</span></td>
                                        <td class='order-time'>{$time_ago}</td>
                                      </tr>";
                            }
                            
                            if ($stmt->rowCount() == 0) 
                            {
                                echo "<tr><td colspan='5' class='no-data'>No recent orders</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="management-section">
        <div class="card">
            <div class="card-header">
          
                <h3>🛠️ Management Tools</h3>
                <p>Complete control over your coffee shop</p>
            </div>
            <div class="management-grid">
                <div class="management-category">
                    <h4>📦 Products & Menu</h4>
                    <div class="management-links">
                        <a href="manage_products.php" class="management-link">
                            <span>Manage Products</span>
                            <small>Add, edit, or remove menu items</small>
                        </a>
                        <a href="manage_inventory.php" class="management-link">
                            <span>Inventory Management</span>
                            <small>Stock levels and alerts</small>
                        </a>
                    </div>
                </div>
                
                <div class="management-category">
                    <h4>💰 Sales & Orders</h4>
                    <div class="management-links">
                        <a href="manage_orders.php" class="management-link">
                            <span>Order Management</span>
                            <small>View and process orders</small>
                        </a>
                        <a href="../orders.php" class="management-link">
                            <span>Sales Overview</span>
                            <small>Complete sales history</small>
                        </a>
                    </div>
                </div>
                
                <div class="management-category">
                    <h4>👥 People Management</h4>
                    <div class="management-links">
                        <a href="manage_customers.php" class="management-link">
                            <span>Customer Database</span>
                            <small>Manage customer information</small>
                        </a>
                        <a href="manage_employees.php" class="management-link">
                            <span>Staff Management</span>
                            <small>Employee records</small>
                        </a>
                    </div>
                </div>
                
                <div class="management-category">
                    <h4>📊 Procurement</h4>
                    <div class="management-links">
                        <a href="manage_purchase_orders.php" class="management-link">
                            <span>Purchase Orders</span>
                            <small>Inventory procurement</small>
                        </a>
                        <a href="manage_inventory.php" class="management-link">
                            <span>Stock Reports</span>
                            <small>Inventory analytics</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>

    
/* Dashboard Header */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #6f4e37, #8b6b4a);
    border-radius: 12px;
    color: white;
}

.welcome-section h2 {
    margin: 0 0 0.5rem 0;
    font-size: 1.8rem;
}

.welcome-section p {
    margin: 0;
    opacity: 0.9;
}

.current-time {
    text-align: right;
}

.time-display {
    background: rgba(255,255,255,0.1);
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

#currentDate {
    display: block;
    font-size: 1.1rem;
    font-weight: 600;
}

#currentTime {
    display: block;
    font-size: 1.4rem;
    font-weight: 700;
}

/* Enhanced Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    border-left: 4px solid #6f4e37;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s, box-shadow 0.3s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    background: linear-gradient(135deg, #6f4e37, #8b6b4a);
    color: white;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.9rem;
    color: #718096;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.stat-trend {
    font-size: 0.8rem;
    color: #a0aec0;
}

.trend-up {
    color: #48bb78;
    font-weight: 600;
}

.trend-down {
    color: #f56565;
    font-weight: 600;
}

/* Card variations */
.sales-card { border-left-color: #48bb78; }
.today-card { border-left-color: #4299e1; }
.orders-card { border-left-color: #ed8936; }
.pending-card { border-left-color: #ecc94b; }
.products-card { border-left-color: #9f7aea; }
.stock-card { border-left-color: #ed8936; }
.stock-card.warning { border-left-color: #f56565; }
.customers-card { border-left-color: #38b2ac; }
.employees-card { border-left-color: #4299e1; }

/* Dashboard Content */
.dashboard-content {
    margin: 2rem 0;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

/* Quick Actions */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

.quick-action {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 1.5rem 1rem;
    background: #f7fafc;
    border-radius: 8px;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
}

.quick-action:hover {
    background: #6f4e37;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(111, 78, 55, 0.2);
}

.action-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.quick-action span {
    font-weight: 600;
    font-size: 0.9rem;
    text-align: center;
}

/* Modern Table */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table th {
    background: #f7fafc;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #4a5568;
    border-bottom: 2px solid #e2e8f0;
}

.modern-table td {
    padding: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.order-number {
    font-weight: 600;
    color: #6f4e37;
}

.customer-name {
    font-weight: 500;
}

.order-amount {
    font-weight: 600;
    color: #2d3748;
}

.order-time {
    color: #718096;
    font-size: 0.9rem;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-paid {
    background: #c6f6d5;
    color: #22543d;
}

.status-pending {
    background: #fed7d7;
    color: #742a2a;
}

.no-data {
    text-align: center;
    color: #a0aec0;
    font-style: italic;
    padding: 2rem !important;
}

/* Management Section */
.management-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.management-category h4 {
    margin: 0 0 1rem 0;
    color: #2d3748;
    font-size: 1.1rem;
}

.management-links {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.management-link {
    display: block;
    padding: 1rem;
    background: #f7fafc;
    border-radius: 8px;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
}

.management-link:hover {
    background: #6f4e37;
    color: white;
    transform: translateX(5px);
}

.management-link span {
    display: block;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.management-link small {
    font-size: 0.8rem;
    opacity: 0.8;
}

/* Card Header */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.card-header h3 {
    margin: 0;
    color: #2d3748;
}

.card-header p {
    margin: 0.25rem 0 0 0;
    color: #718096;
    font-size: 0.9rem;
}

.view-all {
    color: #6f4e37;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.view-all:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .dashboard-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .current-time {
        text-align: center;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .management-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script>
// Real-time clock
function updateClock() {
    const now = new Date();
    
    // Format date
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateString = now.toLocaleDateString('en-US', options);
    
    // Format time
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit',
        hour12: true 
    });
    
    document.getElementById('currentDate').textContent = dateString;
    document.getElementById('currentTime').textContent = timeString;
}

// Update clock immediately and every second
updateClock();
setInterval(updateClock, 1000);

// Add some animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate stat cards on load
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in-up');
    });
    
    // Add hover effects to management links
    const managementLinks = document.querySelectorAll('.management-link');
    managementLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>