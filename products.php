<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<div class="products-header">
    <div class="header-content">
        <h1>☕ Coffee Menu</h1>
        <p>Explore our delicious coffee and pastry selection</p>
    </div>
    <div class="header-actions">
        <a href="create_order.php" class="btn btn-primary btn-lg">
            <span class="btn-icon">🛒</span>
            Start New Order
        </a>
    </div>
</div>

<div class="products-stats">
    <?php
    $total_products = $pdo->query("SELECT COUNT(*) FROM Products")->fetchColumn();
    $in_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty > 10")->fetchColumn();
    $low_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty BETWEEN 1 AND 10")->fetchColumn();
    $out_of_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty = 0")->fetchColumn();
    $total_value = $pdo->query("SELECT SUM(Price * Qty) FROM Products")->fetchColumn();
    ?>
    
    <div class="stat-card">
        <div class="stat-icon total">📦</div>
        <div class="stat-info">
            <div class="stat-number"><?php echo $total_products; ?></div>
            <div class="stat-label">Menu Items</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon in-stock">✅</div>
        <div class="stat-info">
            <div class="stat-number"><?php echo $in_stock; ?></div>
            <div class="stat-label">Available</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon low-stock">⚠️</div>
        <div class="stat-info">
            <div class="stat-number"><?php echo $low_stock; ?></div>
            <div class="stat-label">Low Stock</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon out-stock">❌</div>
        <div class="stat-info">
            <div class="stat-number"><?php echo $out_of_stock; ?></div>
            <div class="stat-label">Out of Stock</div>
        </div>
    </div>
</div>

<div class="products-controls">
    <div class="search-box">
        <input type="text" id="productSearch" placeholder="🔍 Search menu items..." class="search-input">
    </div>
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">All Items</button>
        <button class="filter-btn" data-filter="in-stock">Available</button>
        <button class="filter-btn" data-filter="low-stock">Low Stock</button>
        <button class="filter-btn" data-filter="out-of-stock">Out of Stock</button>
    </div>
</div>

<div class="products-grid" id="productsGrid">
    <?php
    $stmt = $pdo->query("SELECT * FROM Products ORDER BY Product_Name");
    
    while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $status = '';
        $status_class = '';
        $status_icon = '';
        
        if ($product['Qty'] > 10) {
            $status = 'In Stock';
            $status_class = 'in-stock';
            $status_icon = '✅';
        } elseif ($product['Qty'] > 0) {
            $status = 'Low Stock';
            $status_class = 'low-stock';
            $status_icon = '⚠️';
        } else {
            $status = 'Out of Stock';
            $status_class = 'out-of-stock';
            $status_icon = '❌';
        }
        
        $stock_value = $product['Price'] * $product['Qty'];
        ?>
        
        <div class="product-card <?php echo $status_class; ?>" data-status="<?php echo $status_class; ?>">
            <div class="product-header">
                <div class="product-status <?php echo $status_class; ?>">
                    <span class="status-icon"><?php echo $status_icon; ?></span>
                    <span class="status-text"><?php echo $status; ?></span>
                </div>
                <div class="product-id">#<?php echo $product['Product_Id']; ?></div>
            </div>
            
            <div class="product-body">
                <h3 class="product-name"><?php echo $product['Product_Name']; ?></h3>
                
                <div class="product-price">
                    <span class="price-label">Price</span>
                    <span class="price-value">$<?php echo $product['Price']; ?></span>
                </div>
                
                <div class="product-stock">
                    <div class="stock-info">
                        <span class="stock-label">Available Quantity</span>
                        <span class="stock-value"><?php echo $product['Qty']; ?> units</span>
                    </div>
                    <div class="stock-bar">
                        <div class="stock-progress <?php echo $status_class; ?>" 
                             style="width: <?php echo min(100, ($product['Qty'] / 50) * 100); ?>%"></div>
                    </div>
                </div>
            </div>
            
            <div class="product-footer">
                <button class="add-to-order-btn <?php echo $product['Qty'] == 0 ? 'disabled' : ''; ?>" 
                        data-product-id="<?php echo $product['Product_Id']; ?>"
                        data-product-name="<?php echo $product['Product_Name']; ?>"
                        data-price="<?php echo $product['Price']; ?>"
                        <?php echo $product['Qty'] == 0 ? 'disabled' : ''; ?>>
                    <span class="btn-icon">➕</span>
                    <?php echo $product['Qty'] == 0 ? 'Out of Stock' : 'Add to Order'; ?>
                </button>
            </div>
        </div>
        <?php
    }
    
    if ($stmt->rowCount() == 0) {
        echo '
        <div class="no-products">
            <div class="no-products-icon">📦</div>
            <h3>No Products Available</h3>
            <p>Check back later for our menu items.</p>
        </div>';
    }
    ?>
</div>

<style>
/* Header Styles */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 2rem;
    background: linear-gradient(135deg, #6f4e37, #8b6b4a);
    border-radius: 16px;
    color: white;
}

.header-content h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.2rem;
}

.header-content p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.btn-icon {
    margin-right: 0.5rem;
}

/* Stats Section */
.products-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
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
}

.stat-icon.total { background: linear-gradient(135deg, #4299e1, #63b3ed); }
.stat-icon.in-stock { background: linear-gradient(135deg, #48bb78, #68d391); }
.stat-icon.low-stock { background: linear-gradient(135deg, #ed8936, #f6ad55); }
.stat-icon.out-stock { background: linear-gradient(135deg, #f56565, #fc8181); }

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2d3748;
    line-height: 1;
}

.stat-label {
    font-size: 0.9rem;
    color: #718096;
    font-weight: 600;
}

/* Controls Section */
.products-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 2rem 0;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.search-input {
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    width: 300px;
    transition: border-color 0.3s;
}

.search-input:focus {
    outline: none;
    border-color: #6f4e37;
}

.filter-buttons {
    display: flex;
    gap: 0.5rem;
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    color: #718096;
    transition: all 0.3s;
}

.filter-btn.active,
.filter-btn:hover {
    background: #6f4e37;
    color: white;
    border-color: #6f4e37;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    margin: 2rem 0;
}

/* Product Card */
.product-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    border: 1px solid #e2e8f0;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.15);
}

.product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
}

.product-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.product-status.in-stock {
    background: #c6f6d5;
    color: #22543d;
}

.product-status.low-stock {
    background: #fed7d7;
    color: #742a2a;
}

.product-status.out-of-stock {
    background: #fed7d7;
    color: #742a2a;
}

.product-id {
    color: #a0aec0;
    font-size: 0.9rem;
    font-weight: 600;
}

.product-body {
    padding: 1.5rem;
}

.product-name {
    margin: 0 0 1rem 0;
    font-size: 1.3rem;
    color: #2d3748;
    font-weight: 700;
}

.product-price,
.product-stock {
    margin-bottom: 1rem;
}

.price-label,
.stock-label {
    display: block;
    font-size: 0.9rem;
    color: #718096;
    margin-bottom: 0.25rem;
}

.price-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #6f4e37;
}

.stock-value {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
}

.stock-bar {
    width: 100%;
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    margin-top: 0.5rem;
    overflow: hidden;
}

.stock-progress {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s;
}

.stock-progress.in-stock { background: #48bb78; }
.stock-progress.low-stock { background: #ed8936; }
.stock-progress.out-of-stock { background: #f56565; }

.product-footer {
    padding: 1.25rem 1.5rem;
    background: #f7fafc;
    border-top: 1px solid #e2e8f0;
}

.add-to-order-btn {
    width: 100%;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #48bb78, #38a169);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.add-to-order-btn:hover:not(.disabled) {
    background: linear-gradient(135deg, #38a169, #2f855a);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(72, 187, 120, 0.3);
}

.add-to-order-btn.disabled {
    background: #a0aec0;
    cursor: not-allowed;
    opacity: 0.6;
}

/* No Products State */
.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.no-products-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.no-products h3 {
    margin: 0 0 1rem 0;
    color: #2d3748;
}

.no-products p {
    margin: 0 0 2rem 0;
    color: #718096;
    font-size: 1.1rem;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    }
}

@media (max-width: 768px) {
    .products-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .products-controls {
        flex-direction: column;
        gap: 1rem;
    }
    
    .search-input {
        width: 100%;
    }
    
    .filter-buttons {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .products-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .products-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Search functionality
document.getElementById('productSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const productName = card.querySelector('.product-name').textContent.toLowerCase();
        if (productName.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        this.classList.add('active');
        
        const filter = this.getAttribute('data-filter');
        const productCards = document.querySelectorAll('.product-card');
        
        productCards.forEach(card => {
            if (filter === 'all') {
                card.style.display = 'block';
            } else {
                const status = card.getAttribute('data-status');
                if (status === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    });
});

// Add to order functionality
document.querySelectorAll('.add-to-order-btn:not(.disabled)').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const productName = this.getAttribute('data-product-name');
        const price = this.getAttribute('data-price');
        
        // Create a temporary cart in sessionStorage if it doesn't exist
        let cart = JSON.parse(sessionStorage.getItem('cart')) || [];
        
        // Check if product already in cart
        const existingItem = cart.find(item => item.productId == productId);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                productId: productId,
                productName: productName,
                price: parseFloat(price),
                quantity: 1
            });
        }
        
        // Save cart back to sessionStorage
        sessionStorage.setItem('cart', JSON.stringify(cart));
        
        // Show success message
        showNotification(`${productName} added to order!`, 'success');
        
        // Update button temporarily
        const originalText = this.innerHTML;
        this.innerHTML = '<span class="btn-icon">✅</span>Added!';
        this.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
        
        setTimeout(() => {
            this.innerHTML = originalText;
        }, 2000);
    });
});

// Notification function
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 2rem;
        border-radius: 8px;
        color: white;
        z-index: 1000;
        background: ${type === 'success' ? '#48bb78' : '#f56565'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-weight: 600;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add some animations
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in-up');
    });
});
</script>

<?php include 'includes/footer.php'; ?>