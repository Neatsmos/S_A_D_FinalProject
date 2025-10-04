<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Manage Products</h1>

<?php
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($action == 'add' || $action == 'edit') {
    $product = null;
    if ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM Products WHERE Product_Id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            $_SESSION['message'] = "Product not found!";
            header("Location: manage_products.php");
            exit();
        }
    }
    ?>
    
    <div class="card">
        <h3><?php echo $action == 'add' ? 'Add New Product' : 'Edit Product'; ?></h3>
        <form method="POST" action="save_product.php">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="Product_Id" value="<?php echo $product['Product_Id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="Product_Name" value="<?php echo $product['Product_Name'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="Price" value="<?php echo $product['Price'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Quantity:</label>
                <input type="number" name="Qty" value="<?php echo $product['Qty'] ?? 0; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Product</button>
            <a href="manage_products.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
    <?php
} else {
    ?>
    <div class="action-bar" style="margin: 1rem 0;">
        <a href="?action=add" class="btn btn-primary">Add New Product</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM Products ORDER BY Product_Id");
                
                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $status = $product['Qty'] > 10 ? 'In Stock' : ($product['Qty'] > 0 ? 'Low Stock' : 'Out of Stock');
                    $status_class = $product['Qty'] > 10 ? 'in-stock' : ($product['Qty'] > 0 ? 'low-stock' : 'out-of-stock');
                    
                    echo "<tr class='{$status_class}'>
                            <td>{$product['Product_Id']}</td>
                            <td>{$product['Product_Name']}</td>
                            <td>$ {$product['Price']}</td>
                            <td>{$product['Qty']}</td>
                            <td>{$status}</td>
                            <td>
                                <a href='?action=edit&id={$product['Product_Id']}' class='btn btn-info'>Edit</a>
                                <a href='save_product.php?action=delete&id={$product['Product_Id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>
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