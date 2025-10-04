<?php include 'includes/header.php'; ?>
<?php include 'includes/db_connect.php'; ?>

<div class="order-header">
    <div class="header-content">
        <h1>🛒 Create New Order</h1>
        <p>Start a new customer order and process payment</p>
    </div>
    <div class="header-actions">
        <a href="products.php" class="btn btn-outline">
            <span class="btn-icon">←</span>
            Back to Menu
        </a>
    </div>
</div>


<div class="order-container">
    <div class="order-sidebar">
        <div class="card">
            <div class="card-header">
                <h3>📋 Order Information</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Select Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select" required>
                        <option value="">Choose a customer...</option>
                        <?php
                        $customers = $pdo->query("SELECT * FROM Customers ORDER BY Customer_Name");
                        while ($customer = $customers->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$customer['Customer_Id']}'>{$customer['Customer_Name']} - {$customer['Contact']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Assign Employee</label>
                    <select name="employee_id" id="employee_id" class="form-select" required>
                        <option value="">Select staff member...</option>
                        <?php
                        $employees = $pdo->query("SELECT * FROM Employees ORDER BY Employee_Name");
                        while ($employee = $employees->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$employee['Employee_Id']}'>{$employee['Employee_Name']} - {$employee['Position']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="order-stats">
                    <div class="stat-item">
                        <span class="stat-label">Items in Order</span>
                        <span class="stat-value" id="itemsCount">0</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Order Total</span>
                        <span class="stat-value" id="totalPreview">$0.00</span>
                    </div>
                </div>
            </div>
        </div>




        <div class="card">
            <div class="card-header">
                <h3>➕ Add Products</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Select Product</label>
                    <select id="product_select" class="form-select">
                        <option value="">Choose a product to add...</option>
                        <?php
                        $products = $pdo->query("SELECT * FROM Products WHERE Qty > 0 ORDER BY Product_Name");
                        while ($product = $products->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$product['Product_Id']}' data-price='{$product['Price']}' data-stock='{$product['Qty']}'>{$product['Product_Name']} - $ {$product['Price']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="quantity-selector">
                    <label class="form-label">Quantity</label>
                    <div class="quantity-controls">
                        <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                        <input type="number" id="product_qty" value="1" min="1" max="1" class="quantity-input">
                        <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                    </div>
                    <div class="stock-info">
                        <span id="stockDisplay">Max: 1 available</span>
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-full" onclick="addToOrder()">
                    <span class="btn-icon">➕</span>
                    Add to Order
                </button>
            </div>
        </div>
    </div>




    <div class="order-main">
        <div class="card">
            <div class="card-header">
                <h3>📦 Order Summary</h3>
                <div class="header-badge" id="itemsBadge">0 items</div>
            </div>
            <div class="card-body">
                <div id="orderItems" class="order-items">
                    <div class="empty-state">
                        <div class="empty-icon">🛒</div>
                        <h4>No items added yet</h4>
                        <p>Start by adding products from the menu</p>
                    </div>
                </div>

                <div class="order-total-section">
                    <div class="total-line">
                        <span>Subtotal</span>
                        <span id="subtotalAmount">$0.00</span>
                    </div>
                    <div class="total-line">
                        <span>Tax (10%)</span>
                        <span id="taxAmount">$0.00</span>
                    </div>
                    <div class="total-line grand-total">
                        <span>Total Amount</span>
                        <span id="totalAmount">$0.00</span>
                    </div>
                </div>

                <button type="button" class="btn btn-success btn-full btn-lg" onclick="submitOrder()" disabled id="submitOrderBtn">
                    <span class="btn-icon">💳</span>
                    Place Order & Proceed to Payment
                </button>
            </div>
        </div>
    </div>
</div>




<script>
let orderItems = [];
let totalAmount = 0;
let subtotal = 0;
let taxRate = 0.10; // 10% tax

function addToOrder() {
    const productSelect = document.getElementById('product_select');
    const quantityInput = document.getElementById('product_qty');
    
    const productId = productSelect.value;
    const productName = productSelect.options[productSelect.selectedIndex].text.split(' - ')[0];
    const price = parseFloat(productSelect.options[productSelect.selectedIndex].getAttribute('data-price'));
    const quantity = parseInt(quantityInput.value);
    const stock = parseInt(productSelect.options[productSelect.selectedIndex].getAttribute('data-stock'));
    
    if (!productId) 
    {
        showNotification('Please select a product', 'error');
        return;
    }
    
    if (quantity < 1) 
    {
        showNotification('Please enter a valid quantity', 'error');
        return;
    }
    
    if (quantity > stock) 
    {
        showNotification(`Only ${stock} items available in stock`, 'error');
        return;
    }
    
    // Check if product already in order
    const existingItem = orderItems.find(item => item.productId == productId);
    if (existingItem) 
    {
        existingItem.quantity += quantity;
        existingItem.subtotal = existingItem.quantity * existingItem.price;
    } 
    else 
    {
        orderItems.push
        ({
            productId: productId,
            productName: productName,
            price: price,
            quantity: quantity,
            subtotal: price * quantity
        });
    }
    
    updateOrderSummary();
    showNotification(`${productName} added to order!`, 'success');
    
    // Reset form
    productSelect.value = '';
    quantityInput.value = 1;
    updateMaxQuantity();
}

function removeFromOrder(index) 
{
    const removedItem = orderItems[index];
    orderItems.splice(index, 1);
    updateOrderSummary();
    showNotification(`${removedItem.productName} removed from order`, 'info');
}

function updateOrderSummary() 
{
    const orderItemsDiv = document.getElementById('orderItems');
    const submitBtn = document.getElementById('submitOrderBtn');
    const itemsCount = document.getElementById('itemsCount');
    const itemsBadge = document.getElementById('itemsBadge');
    const totalPreview = document.getElementById('totalPreview');
    
    subtotal = orderItems.reduce((sum, item) => sum + item.subtotal, 0);
    const tax = subtotal * taxRate;
    totalAmount = subtotal + tax;
    
    // Update stats
    const totalItems = orderItems.reduce((sum, item) => sum + item.quantity, 0);
    itemsCount.textContent = totalItems;
    itemsBadge.textContent = `${totalItems} item${totalItems !== 1 ? 's' : ''}`;
    totalPreview.textContent = `$${totalAmount.toFixed(2)}`;
    
    // Update amounts
    document.getElementById('subtotalAmount').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('taxAmount').textContent = `$${tax.toFixed(2)}`;
    document.getElementById('totalAmount').textContent = `$${totalAmount.toFixed(2)}`;
    
    if (orderItems.length === 0) 
    {
        orderItemsDiv.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h4>No items added yet</h4>
                <p>Start by adding products from the menu</p>
            </div>`;
        submitBtn.disabled = true;
    }
     else 
     {
        let html = '<div class="order-items-list">';
        orderItems.forEach((item, index) => {
            html += `
                <div class="order-item">
                    <div class="item-details">
                        <div class="item-name">${item.productName}</div>
                        <div class="item-meta">$${item.price} × ${item.quantity}</div>
                    </div>
                    <div class="item-actions">
                        <span class="item-subtotal">$${item.subtotal.toFixed(2)}</span>
                        <button type="button" class="btn-remove" onclick="removeFromOrder(${index})" title="Remove item">
                            🗑️
                        </button>
                    </div>
                </div>`;
        });
        html += '</div>';
        orderItemsDiv.innerHTML = html;
        submitBtn.disabled = false;
    }
}

function updateMaxQuantity() 
{
    const productSelect = document.getElementById('product_select');
    const quantityInput = document.getElementById('product_qty');
    const stockDisplay = document.getElementById('stockDisplay');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    
    if (selectedOption) 
    {
        const stock = parseInt(selectedOption.getAttribute('data-stock'));
        quantityInput.max = stock;
        quantityInput.value = 1;
        stockDisplay.textContent = `Max: ${stock} available`;
    } 
    else 
    {
        quantityInput.max = 1;
        quantityInput.value = 1;
        stockDisplay.textContent = 'Max: 1 available';
    }
}

function increaseQuantity() 
{
    const quantityInput = document.getElementById('product_qty');
    const currentValue = parseInt(quantityInput.value);
    const maxValue = parseInt(quantityInput.max);
    
    if (currentValue < maxValue)
     {
        quantityInput.value = currentValue + 1;
    }
}

function decreaseQuantity() 
{
    const quantityInput = document.getElementById('product_qty');
    const currentValue = parseInt(quantityInput.value);
    
    if (currentValue > 1) 
    {
        quantityInput.value = currentValue - 1;
    }
}

function submitOrder() 
{
    const customerId = document.getElementById('customer_id').value;
    const employeeId = document.getElementById('employee_id').value;
    
    if (!customerId || !employeeId) 
    {
        showNotification('Please select both customer and employee', 'error');
        return;
    }
    
    if (orderItems.length === 0) 
    {
        showNotification('Please add at least one item to the order', 'error');
        return;
    }
    
    // Create order data
    const orderData = 
    {
        customer_id: customerId,
        employee_id: employeeId,
        total_amount: totalAmount,
        items: orderItems
    };
    
    // Show loading state
    const submitBtn = document.getElementById('submitOrderBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="btn-icon">⏳</span>Processing...';
    submitBtn.disabled = true;
    
    // Submit via AJAX
    fetch('process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) 
        {
            showNotification('Order placed successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'process_payment.php?bill_no=' + data.bill_no;
            }, 1500);
        } 
        else
        {
            showNotification('Error: ' + data.message, 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error placing order', 'error');
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function showNotification(message, type = 'success') 
{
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
        background: ${type === 'success' ? '#48bb78' : type === 'error' ? '#f56565' : '#4299e1'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-weight: 600;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Event listeners
document.getElementById('product_select').addEventListener('change', updateMaxQuantity);

// Initialize
updateMaxQuantity();
</script>








<style>
/* Header Styles */
.order-header {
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

.btn-outline {
    padding: 0.75rem 1.5rem;
    border: 2px solid white;
    background: transparent;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-outline:hover {
    background: white;
    color: #6f4e37;
}

/* Order Container */
.order-container {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
    margin: 2rem 0;
}

/* Card Styles */
.card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    background: #f7fafc;
}

.card-header h3 {
    margin: 0;
    color: #2d3748;
    font-size: 1.3rem;
}

.header-badge {
    background: #6f4e37;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.card-body {
    padding: 1.5rem;
}

/* Form Styles */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2d3748;
}

.form-select {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-select:focus {
    outline: none;
    border-color: #6f4e37;
}

/* Quantity Selector */
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0.5rem 0;
}

.quantity-btn {
    width: 40px;
    height: 40px;
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 8px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s;
}

.quantity-btn:hover {
    border-color: #6f4e37;
    background: #6f4e37;
    color: white;
}

.quantity-input {
    width: 60px;
    height: 40px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    text-align: center;
    font-size: 1rem;
    font-weight: 600;
}

.stock-info {
    font-size: 0.8rem;
    color: #718096;
    text-align: center;
}

/* Button Styles */
.btn-full {
    width: 100%;
    justify-content: center;
}

.btn-lg {
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
}

.btn-icon {
    margin-right: 0.5rem;
}

/* Order Stats */
.order-stats {
    background: #f7fafc;
    padding: 1rem;
    border-radius: 8px;
    margin-top: 1rem;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.stat-item:last-child {
    margin-bottom: 0;
}

.stat-label {
    color: #718096;
    font-size: 0.9rem;
}

.stat-value {
    font-weight: 700;
    color: #2d3748;
}

/* Order Items */
.order-items {
    min-height: 200px;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #a0aec0;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.empty-state h4 {
    margin: 0 0 0.5rem 0;
    color: #718096;
}

.empty-state p {
    margin: 0;
    font-size: 0.9rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #e2e8f0;
    transition: background-color 0.3s;
}

.order-item:hover {
    background: #f7fafc;
}

.order-item:last-child {
    border-bottom: none;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.item-meta {
    font-size: 0.9rem;
    color: #718096;
}

.item-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.item-subtotal {
    font-weight: 600;
    color: #6f4e37;
    font-size: 1.1rem;
}

.btn-remove {
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 6px;
    transition: background-color 0.3s;
}

.btn-remove:hover {
    background: #fed7d7;
}

/* Order Total Section */
.order-total-section {
    border-top: 2px solid #e2e8f0;
    padding-top: 1.5rem;
    margin-top: 1.5rem;
}

.total-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
    color: #718096;
}

.grand-total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2d3748;
    border-top: 1px solid #e2e8f0;
    padding-top: 0.75rem;
    margin-top: 0.75rem;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .order-container {
        grid-template-columns: 1fr;
    }
    
    .order-sidebar {
        order: 2;
    }
    
    .order-main {
        order: 1;
    }
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .card-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .item-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
}

@media (max-width: 480px) {
    .order-header {
        padding: 1.5rem;
    }
    
    .header-content h1 {
        font-size: 1.8rem;
    }
    
    .quantity-controls {
        flex-wrap: wrap;
        justify-content: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>