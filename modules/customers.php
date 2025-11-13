<?php
include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle form submissions
if ($_POST) {
    if ($_POST['action'] == 'add_customer') {
        $query = "INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['address']
        ]);
    } elseif ($_POST['action'] == 'update_customer') {
        $query = "UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['address'],
            $_POST['customer_id']
        ]);
    }
}

// Get customers with purchase statistics
$query = "SELECT c.*, 
          COUNT(s.id) as total_orders,
          COALESCE(SUM(s.total_amount), 0) as total_spent,
          MAX(s.sale_date) as last_purchase
          FROM customers c 
          LEFT JOIN sales s ON c.id = s.customer_id 
          GROUP BY c.id 
          ORDER BY c.name";
$stmt = $db->prepare($query);
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="customers-page" class="page-content">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title">Customer Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="fas fa-user-plus"></i> Add Customer
        </button>
    </div>
    
    <div class="card">
        <div class="card-header">
            Customer List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Last Purchase</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($customers as $customer): ?>
                        <tr>
                            <td>C-<?php echo str_pad($customer['id'], 3, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($customer['name']); ?></td>
                            <td><?php echo $customer['email'] ?: 'N/A'; ?></td>
                            <td><?php echo $customer['phone'] ?: 'N/A'; ?></td>
                            <td><?php echo $customer['total_orders']; ?></td>
                            <td>₱<?php echo number_format($customer['total_spent'], 2); ?></td>
                            <td>
                                <?php echo $customer['last_purchase'] ? date('M j, Y', strtotime($customer['last_purchase'])) : 'Never'; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-customer" 
                                        data-customer-id="<?php echo $customer['id']; ?>">
                                    View History
                                </button>
                                <button class="btn btn-sm btn-outline-secondary edit-customer" 
                                        data-customer='<?php echo json_encode($customer); ?>'>
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_customer">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View customer history
    document.querySelectorAll('.view-customer').forEach(button => {
        button.addEventListener('click', function() {
            const customerId = this.getAttribute('data-customer-id');
            // In a complete implementation, this would show a modal with purchase history
            alert('View purchase history for customer ID: ' + customerId);
        });
    });

    // Edit customer
    document.querySelectorAll('.edit-customer').forEach(button => {
        button.addEventListener('click', function() {
            const customer = JSON.parse(this.getAttribute('data-customer'));
            // Populate edit form (you would need to create an edit modal)
            alert('Edit functionality for: ' + customer.name);
        });
    });
});
</script>