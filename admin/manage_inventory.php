<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Manage Inventory</h1>

<?php
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($action == 'update' && $id) {
    $product_stmt = $pdo->prepare("SELECT * FROM Products WHERE Product_Id = ?");
    $product_stmt->execute([$id]);
    $product = $product_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        $_SESSION['message'] = "Product not found!";
        header("Location: manage_inventory.php");
        exit();
    }
    ?>
    
    <div class="card">
        <h3>Update Stock - <?php echo $product['Product_Name']; ?></h3>
        <form method="POST" action="save_inventory.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="Product_Id" value="<?php echo $product['Product_Id']; ?>">
            
            <div class="form-group">
                <label>Current Quantity:</label>
                <input type="number" value="<?php echo $product['Qty']; ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>New Quantity:</label>
                <input type="number" name="Qty" value="<?php echo $product['Qty']; ?>" min="0" required>
            </div>
            
            <div class="form-group">
                <label>Reason for Update:</label>
                <select name="reason" required>
                    <option value="">Select Reason</option>
                    <option value="stock_adjustment">Stock Adjustment</option>
                    <option value="received_shipment">Received Shipment</option>
                    <option value="damaged_goods">Damaged Goods</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Notes:</label>
                <textarea name="notes" rows="3" placeholder="Optional notes about this update"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Stock</button>
            <a href="manage_inventory.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
    <?php
} else {
    ?>
    <div class="stats-grid">
        <?php
        $total_products = $pdo->query("SELECT COUNT(*) FROM Products")->fetchColumn();
        $low_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty < 10 AND Qty > 0")->fetchColumn();
        $out_of_stock = $pdo->query("SELECT COUNT(*) FROM Products WHERE Qty = 0")->fetchColumn();
        $total_value = $pdo->query("SELECT SUM(Price * Qty) FROM Products")->fetchColumn();
        ?>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_products; ?></div>
            <div class="stat-label">Total Products</div>
        </div>
        
        <div class="stat-card" style="background-color: #fff3cd;">
            <div class="stat-number"><?php echo $low_stock; ?></div>
            <div class="stat-label">Low Stock</div>
        </div>
        
        <div class="stat-card" style="background-color: #f8d7da;">
            <div class="stat-number"><?php echo $out_of_stock; ?></div>
            <div class="stat-label">Out of Stock</div>
        </div>
        
        <div class="stat-card" style="background-color: #d1ecf1;">
            <div class="stat-number">$<?php echo number_format($total_value, 2); ?></div>
            <div class="stat-label">Total Value</div>
        </div>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Stock Value</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM Products ORDER BY Qty ASC");
                
                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $status = '';
                    $status_class = '';
                    $stock_value = $product['Price'] * $product['Qty'];
                    
                    if ($product['Qty'] == 0) {
                        $status = 'Out of Stock';
                        $status_class = 'out-of-stock';
                    } elseif ($product['Qty'] < 10) {
                        $status = 'Low Stock';
                        $status_class = 'low-stock';
                    } else {
                        $status = 'In Stock';
                        $status_class = 'in-stock';
                    }
                    
                    echo "<tr class='{$status_class}'>
                            <td>{$product['Product_Id']}</td>
                            <td>{$product['Product_Name']}</td>
                            <td>$ {$product['Price']}</td>
                            <td>{$product['Qty']}</td>
                            <td>$ " . number_format($stock_value, 2) . "</td>
                            <td>{$status}</td>
                            <td>
                                <a href='?action=update&id={$product['Product_Id']}' class='btn btn-primary'>Update Stock</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>

<style>
.in-stock { background-color: #d4edda; }
.low-stock { background-color: #fff3cd; }
.out-of-stock { background-color: #f8d7da; }
</style>

<?php include '../includes/footer.php'; ?>