<?php include '../includes/header.php'; ?>
<?php include '../includes/db_connect.php'; ?>

<h1>Manage Employees</h1>

<?php
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($action == 'add' || $action == 'edit') {
    $employee = null;
    if ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM Employees WHERE Employee_Id = ?");
        $stmt->execute([$id]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$employee) {
            $_SESSION['message'] = "Employee not found!";
            header("Location: manage_employees.php");
            exit();
        }
    }
    ?>
    
    <div class="card">
        <h3><?php echo $action == 'add' ? 'Add New Employee' : 'Edit Employee'; ?></h3>
        <form method="POST" action="save_employee.php">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="Employee_Id" value="<?php echo $employee['Employee_Id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Employee Name:</label>
                <input type="text" name="Employee_Name" value="<?php echo $employee['Employee_Name'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Position:</label>
                <select name="Position" required>
                    <option value="">Select Position</option>
                    <option value="Manager" <?php echo (isset($employee['Position']) && $employee['Position'] == 'Manager') ? 'selected' : ''; ?>>Manager</option>
                    <option value="Barista" <?php echo (isset($employee['Position']) && $employee['Position'] == 'Barista') ? 'selected' : ''; ?>>Barista</option>
                    <option value="Cashier" <?php echo (isset($employee['Position']) && $employee['Position'] == 'Cashier') ? 'selected' : ''; ?>>Cashier</option>
                    <option value="Server" <?php echo (isset($employee['Position']) && $employee['Position'] == 'Server') ? 'selected' : ''; ?>>Server</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Save Employee</button>
            <a href="manage_employees.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
    <?php
} else {
    ?>
    <div class="action-bar" style="margin: 1rem 0;">
        <a href="?action=add" class="btn btn-primary">Add New Employee</a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Position</th>
                    <th>Total Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("
                    SELECT e.*, COUNT(o.Bill_No) as Total_Orders 
                    FROM Employees e 
                    LEFT JOIN Orders o ON e.Employee_Id = o.Employee_Id 
                    GROUP BY e.Employee_Id 
                    ORDER BY e.Employee_Name
                ");
                
                while ($employee = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$employee['Employee_Id']}</td>
                            <td>{$employee['Employee_Name']}</td>
                            <td>{$employee['Position']}</td>
                            <td>{$employee['Total_Orders']}</td>
                            <td>
                                <a href='?action=edit&id={$employee['Employee_Id']}' class='btn btn-info'>Edit</a>
                                <a href='save_employee.php?action=delete&id={$employee['Employee_Id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>Delete</a>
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