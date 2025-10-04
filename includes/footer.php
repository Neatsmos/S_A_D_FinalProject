<footer class="site-footer">
  <div class="footer-content">
    <!-- Navigation Links (Organized) -->
    <div class="footer-nav">
      <!-- Order Management -->
      <div class="nav-section">
        <h4>Order Management</h4>
        <ul>
          <li><a href="create_order.php">New Order</a></li>
          <li><a href="orders.php">View Orders</a></li>
          <li><a href="purchase_orders.php">Purchase Orders</a></li>
        </ul>
      </div>
      
      <!-- Product Management -->
      <div class="nav-section">
        <h4>Products & Menu</h4>
        <ul>
          <li><a href="products.php">Menu</a></li>
          <li><a href="manage_products.php">Manage Products</a></li>
          <li><a href="manage_inventory.php">Inventory Manage</a></li>
        </ul>
      </div>
      
      <!-- System Management -->
      <div class="nav-section">
        <h4>System</h4>
        <ul>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="#neat">Management</a></li>
        </ul>
      </div>
    </div>
    
    <!-- Contact Information -->
    <div class="contact-block">
      <h4>Contact Info</h4>
      <div class="contact-details">
        <div class="contact-item">
          <i class="icon-location"></i>
          <p>123 Coffee Street<br>Downtown, Doun Penh Phnom Penh City Cambodia</p>
        </div>
        <div class="contact-item">
          <i class="icon-phone"></i>
          <p>+855 67970971</p>
        </div>
        <div class="contact-item">
          <i class="icon-email"></i>
          <p>info@neatcoffeehaven.com</p>
        </div>
<div class="contact-item">
  <img src="https://img.icons8.com/ios-filled/24/000000/telegram-app.png" alt="Telegram Icon" />
  <a href="https://t.me/sinath67"><p>Telegram</p></a>
</div>
  
        <div class="contact-item">
          <i class="icon-hours"></i>
          <p>Mon-Fri: 7AM-9PM<br>Sat-Sun: 8AM-10PM</p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Copyright Section -->
  <div class="footer-copyright">
    <p>&copy; 2026 Coffee Haven. All rights reserved.</p>
    <p class="system-tag">Premium Coffee Shop Management System</p>
  </div>
</footer>

<style>
.site-footer {
  background: #293745;
  color: white;
  padding: 25px 20px 15px;
  margin-top: 40px;
  font-family: Arial, sans-serif;
}

.footer-content {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  max-width: 1200px;
  margin: 0 auto 20px;
  gap: 40px;
}

.footer-nav {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
}

.nav-section h4,
.contact-block h4 {
  color: #f39c12;
  margin-bottom: 12px;
  font-weight: bold;
  font-size: 1.1em;
}

.nav-section ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.nav-section li {
  margin: 8px 0;
}

.nav-section a {
  color: #bdc3c7;
  text-decoration: none;
  transition: color 0.3s ease;
  display: block;
}

.nav-section a:hover {
  color: #f39c12;
  padding-left: 5px;
}

.contact-block {
  color: #bdc3c7;
  line-height: 1.6;
  min-width: 250px;
}

.contact-details {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.contact-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.contact-item i {
  color: #f39c12;
  width: 20px;
  text-align: center;
  margin-top: 3px;
}

/* Simple icon placeholders using CSS */
.icon-location::before { content: "📍"; }
.icon-phone::before { content: "📞"; }
.icon-email::before { content: "✉️"; }
.icon-hours::before { content: "🕒"; }

.footer-copyright {
  border-top: 1px solid #34495e;
  padding-top: 15px;
  text-align: center;
  color: #95a5a6;
  font-size: 0.9em;
}

.system-tag {
  font-weight: bold;
  color: #f39c12;
  font-size: 0.9em;
  margin-top: 5px;
}

@media (max-width: 768px) {
  .footer-content {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 30px;
  }
  
  .footer-nav {
    justify-content: center;
    gap: 30px;
  }
  
  .contact-details {
    align-items: center;
  }
  
  .contact-item {
    justify-content: center;
  }
}

@media (max-width: 480px) {
  .footer-nav {
    flex-direction: column;
    align-items: center;
  }
  
  .nav-section {
    text-align: center;
  }
}
</style>