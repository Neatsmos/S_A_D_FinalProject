<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Manage Customers</h1>

<?php
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($action == 'add' || $action == 'edit') {
    $customer = null;
    if ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM Customers WHERE Customer_Id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$customer) {
            $_SESSION['message'] = "Customer not found!";
            header("Location: manage_customers.php");
            exit();
        }
    }
    ?>
    
    <div class="card">
        <h3><?php echo $action == 'add' ? 'Add New Customer' : 'Edit Customer'; ?></h3>
        <form method="POST" action="save_customer.php">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="Customer_Id" value="<?php echo $customer['Customer_Id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Customer Name:</label>
                <input type="text" name="Customer_Name" value="<?php echo $customer['Customer_Name'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Contact:</label>
                <input type="text" name="Contact" value="<?php echo $customer['Contact'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Address:</label>
                <textarea name="Address" rows="3" required><?php echo $customer['Address'] ?? ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Customer</button>
            <a href="manage_customers.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
    <?php
} else {
    ?>
    <div class="action-bar" style="margin: 1rem 0;">
        <a href="?action=add" class="btn btn-primary">Add New Customer</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Customer Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Total Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("
                    SELECT c.*, COUNT(o.Bill_No) as Total_Orders 
                    FROM Customers c 
                    LEFT JOIN Orders o ON c.Customer_Id = o.Customer_Id 
                    GROUP BY c.Customer_Id 
                    ORDER BY c.Customer_Name
                ");
                
                while ($customer = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$customer['Customer_Id']}</td>
                            <td>{$customer['Customer_Name']}</td>
                            <td>{$customer['Contact']}</td>
                            <td>{$customer['Address']}</td>
                            <td>{$customer['Total_Orders']}</td>
                            <td>
                                <a href='?action=edit&id={$customer['Customer_Id']}' class='btn btn-info'>Edit</a>
                                <a href='save_customer.php?action=delete&id={$customer['Customer_Id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this customer?\")'>Delete</a>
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

<?php include '../includes/footer.php'; ?>