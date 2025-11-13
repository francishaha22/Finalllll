<?php
include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle stock update
if ($_POST && $_POST['action'] == 'update_stock') {
    $query = "UPDATE products SET stock_quantity = ? WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_POST['new_stock'], $_POST['product_id']]);
}

// Get inventory data
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.stock_quantity ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="inventory-page" class="page-content">
    <h2 class="page-title">Inventory Management</h2>
    
    <div class="card">
        <div class="card-header">
            Stock Overview
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Min Stock Level</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($inventory as $item): ?>
                        <tr>
                            <td>P-<?php echo str_pad($item['id'], 3, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['category_name']; ?></td>
                            <td><?php echo $item['stock_quantity']; ?></td>
                            <td><?php echo $item['min_stock_level']; ?></td>
                            <td>
                                <?php if($item['stock_quantity'] == 0): ?>
                                    <span class="badge badge-out">Out of Stock</span>
                                <?php elseif($item['stock_quantity'] <= $item['min_stock_level']): ?>
                                    <span class="badge badge-low">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge badge-in">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($item['updated_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary update-stock" 
                                        data-product-id="<?php echo $item['id']; ?>"
                                        data-product-name="<?php echo htmlspecialchars($item['name']); ?>"
                                        data-current-stock="<?php echo $item['stock_quantity']; ?>">
                                    Update Stock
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

<!-- Update Stock Modal -->
<div class="modal fade" id="updateStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_stock">
                    <input type="hidden" name="product_id" id="update_product_id">
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control" id="update_product_name" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Stock</label>
                        <input type="text" class="form-control" id="current_stock_display" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Stock Quantity</label>
                        <input type="number" class="form-control" name="new_stock" id="new_stock" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const updateStockModal = new bootstrap.Modal(document.getElementById('updateStockModal'));
    
    document.querySelectorAll('.update-stock').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const currentStock = this.getAttribute('data-current-stock');
            
            document.getElementById('update_product_id').value = productId;
            document.getElementById('update_product_name').value = productName;
            document.getElementById('current_stock_display').value = currentStock;
            document.getElementById('new_stock').value = currentStock;
            document.getElementById('new_stock').focus();
            
            updateStockModal.show();
        });
    });
});
</script>