<?php
include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle new sale
if ($_POST && $_POST['action'] == 'new_sale') {
    try {
        $db->beginTransaction();
        
        // Generate transaction ID
        $transaction_id = 'TXN-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        
        // Create sale record
        $query = "INSERT INTO sales (transaction_id, customer_id, total_amount, payment_method, user_id) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $transaction_id,
            $_POST['customer_id'] ?: null,
            $_POST['total_amount'],
            $_POST['payment_method'],
            $_SESSION['user_id']
        ]);
        
        $sale_id = $db->lastInsertId();
        
        // Add sale items and update inventory
        foreach ($_POST['products'] as $product) {
            // Add sale item
            $query = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) 
                      VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([
                $sale_id,
                $product['id'],
                $product['quantity'],
                $product['price'],
                $product['subtotal']
            ]);
            
            // Update product stock
            $query = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$product['quantity'], $product['id']]);
        }
        
        $db->commit();
        $success = "Sale completed successfully! Transaction ID: " . $transaction_id;
    } catch (Exception $e) {
        $db->rollBack();
        $error = "Error processing sale: " . $e->getMessage();
    }
}

// Get recent sales
$query = "SELECT s.*, c.name as customer_name, COUNT(si.id) as item_count 
          FROM sales s 
          LEFT JOIN customers c ON s.customer_id = c.id 
          LEFT JOIN sale_items si ON s.id = si.sale_id 
          GROUP BY s.id 
          ORDER BY s.sale_date DESC 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get products for sale
$query = "SELECT * FROM products WHERE stock_quantity > 0 ORDER BY name";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get customers
$query = "SELECT * FROM customers ORDER BY name";
$stmt = $db->prepare($query);
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="sales-page" class="page-content">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title">Sales Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newSaleModal">
            <i class="fas fa-cash-register"></i> New Sale
        </button>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            Recent Transactions
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total Amount</th>
                            <th>Payment Method</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($sales as $sale): ?>
                        <tr>
                            <td><?php echo $sale['transaction_id']; ?></td>
                            <td><?php echo date('M j, Y g:i A', strtotime($sale['sale_date'])); ?></td>
                            <td><?php echo $sale['customer_name'] ?: 'Walk-in Customer'; ?></td>
                            <td><?php echo $sale['item_count']; ?></td>
                            <td>₱<?php echo number_format($sale['total_amount'], 2); ?></td>
                            <td><?php echo ucfirst(str_replace('_', ' ', $sale['payment_method'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-sale" 
                                        data-sale-id="<?php echo $sale['id']; ?>">
                                    View Details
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

<!-- New Sale Modal -->
<div class="modal fade" id="newSaleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Sale</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="saleForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="new_sale">
                    <input type="hidden" name="total_amount" id="total_amount" value="0">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer (Optional)</label>
                            <select class="form-control" name="customer_id" id="customer_id">
                                <option value="">Walk-in Customer</option>
                                <?php foreach($customers as $customer): ?>
                                <option value="<?php echo $customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select class="form-control" name="payment_method" required>
                                <option value="cash">Cash</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="gcash">GCash</option>
                                <option value="paymaya">PayMaya</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Add Products</label>
                        <div class="input-group">
                            <select class="form-control" id="product_select">
                                <option value="">Select Product</option>
                                <?php foreach($products as $product): ?>
                                <option value="<?php echo $product['id']; ?>" 
                                        data-price="<?php echo $product['price']; ?>"
                                        data-stock="<?php echo $product['stock_quantity']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?> - ₱<?php echo number_format($product['price'], 2); ?> (Stock: <?php echo $product['stock_quantity']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" class="form-control" id="product_quantity" placeholder="Qty" min="1" value="1" style="max-width: 100px;">
                            <button type="button" class="btn btn-primary" id="add_product_btn">Add</button>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered" id="sale_items_table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="sale_items_body">
                                <!-- Sale items will be added here -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2"><strong id="sale_total">₱0.00</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="complete_sale_btn" disabled>Complete Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const saleItems = [];
    let totalAmount = 0;
    
    function updateTotal() {
        totalAmount = saleItems.reduce((sum, item) => sum + item.subtotal, 0);
        document.getElementById('sale_total').textContent = '₱' + totalAmount.toFixed(2);
        document.getElementById('total_amount').value = totalAmount;
        document.getElementById('complete_sale_btn').disabled = totalAmount === 0;
    }
    
    function renderSaleItems() {
        const tbody = document.getElementById('sale_items_body');
        tbody.innerHTML = '';
        
        saleItems.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>₱${item.price.toFixed(2)}</td>
                <td>${item.quantity}</td>
                <td>₱${item.subtotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger remove-item" data-index="${index}">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
        
        updateTotal();
    }
    
    document.getElementById('add_product_btn').addEventListener('click', function() {
        const productSelect = document.getElementById('product_select');
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const quantity = parseInt(document.getElementById('product_quantity').value);
        
        if (!selectedOption.value || quantity < 1) {
            alert('Please select a product and enter valid quantity');
            return;
        }
        
        const productId = selectedOption.value;
        const productName = selectedOption.text.split(' - ')[0];
        const price = parseFloat(selectedOption.getAttribute('data-price'));
        const stock = parseInt(selectedOption.getAttribute('data-stock'));
        
        if (quantity > stock) {
            alert('Insufficient stock! Available: ' + stock);
            return;
        }
        
        // Check if product already in cart
        const existingIndex = saleItems.findIndex(item => item.id == productId);
        if (existingIndex !== -1) {
            saleItems[existingIndex].quantity += quantity;
            saleItems[existingIndex].subtotal = saleItems[existingIndex].quantity * price;
        } else {
            saleItems.push({
                id: productId,
                name: productName,
                price: price,
                quantity: quantity,
                subtotal: quantity * price
            });
        }
        
        renderSaleItems();
        
        // Reset form
        productSelect.selectedIndex = 0;
        document.getElementById('product_quantity').value = 1;
    });
    
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            const index = parseInt(e.target.getAttribute('data-index'));
            saleItems.splice(index, 1);
            renderSaleItems();
        }
    });
    
    // Prepare sale items for form submission
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        if (saleItems.length === 0) {
            e.preventDefault();
            alert('Please add at least one product to the sale');
            return;
        }
        
        saleItems.forEach((item, index) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `products[${index}][id]`;
            input.value = item.id;
            this.appendChild(input);
            
            const input2 = document.createElement('input');
            input2.type = 'hidden';
            input2.name = `products[${index}][quantity]`;
            input2.value = item.quantity;
            this.appendChild(input2);
            
            const input3 = document.createElement('input');
            input3.type = 'hidden';
            input3.name = `products[${index}][price]`;
            input3.value = item.price;
            this.appendChild(input3);
            
            const input4 = document.createElement('input');
            input4.type = 'hidden';
            input4.name = `products[${index}][subtotal]`;
            input4.value = item.subtotal;
            this.appendChild(input4);
        });
    });
});
</script>   