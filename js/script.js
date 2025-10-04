// Coffee Shop Management System JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('Coffee Shop System Initialized');
    
    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
    
    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
});

// Utility functions
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 1000;';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

// Order management functions
let orderItems = [];

function addToOrder(productId, productName, price, quantity = 1) {
    const existingItem = orderItems.find(item => item.productId == productId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
        existingItem.subtotal = existingItem.quantity * existingItem.price;
    } else {
        orderItems.push({
            productId: productId,
            productName: productName,
            price: parseFloat(price),
            quantity: parseInt(quantity),
            subtotal: parseFloat(price) * parseInt(quantity)
        });
    }
    
    updateOrderSummary();
    showNotification(`${productName} added to order`);
}

function removeFromOrder(index) {
    orderItems.splice(index, 1);
    updateOrderSummary();
}

function updateOrderSummary() {
    const totalAmount = orderItems.reduce((sum, item) => sum + item.subtotal, 0);
    // This function will be implemented in create_order.php
}

// Print functionality
function printReceipt() {
    window.print();
}