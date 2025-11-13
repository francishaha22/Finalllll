<?php
include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get total products
$query = "SELECT COUNT(*) as total FROM products";
$stmt = $db->prepare($query);
$stmt->execute();
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get today's sales
$query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM sales WHERE DATE(sale_date) = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$today_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get low stock items
$query = "SELECT COUNT(*) as total FROM products WHERE stock_quantity <= min_stock_level";
$stmt = $db->prepare($query);
$stmt->execute();
$low_stock = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get new customers this month
$query = "SELECT COUNT(*) as total FROM customers WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
$stmt = $db->prepare($query);
$stmt->execute();
$new_customers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent sales
$query = "SELECT s.transaction_id, c.name as customer_name, s.sale_date, s.total_amount 
          FROM sales s 
          LEFT JOIN customers c ON s.customer_id = c.id 
          ORDER BY s.sale_date DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get low stock products
$query = "SELECT name, stock_quantity, min_stock_level FROM products WHERE stock_quantity <= min_stock_level ORDER BY stock_quantity ASC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$low_stock_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="dashboard-page" class="page-content">
    <h2 class="page-title">Dashboard</h2>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-tshirt"></i>
                <div class="number"><?php echo $total_products; ?></div>
                <div class="label">Total Products</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-shopping-cart"></i>
                <div class="number">₱<?php echo number_format($today_sales, 2); ?></div>
                <div class="label">Today's Sales</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-exclamation-triangle"></i>
                <div class="number"><?php echo $low_stock; ?></div>
                <div class="label">Low Stock Items</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <i class="fas fa-users"></i>
                <div class="number"><?php echo $new_customers; ?></div>
                <div class="label">New Customers (This Month)</div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Recent Sales
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_sales as $sale): ?>
                                <tr>
                                    <td><?php echo $sale['transaction_id']; ?></td>
                                    <td><?php echo $sale['customer_name'] ?: 'Walk-in Customer'; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($sale['sale_date'])); ?></td>
                                    <td>₱<?php echo number_format($sale['total_amount'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Low Stock Alerts
                </div>
                <div class="card-body">
                    <?php foreach($low_stock_products as $product): ?>
                    <div class="alert alert-low-stock mb-3">
                        <strong><?php echo $product['name']; ?></strong><br>
                        <small>Only <?php echo $product['stock_quantity']; ?> items left (Min: <?php echo $product['min_stock_level']; ?>)</small>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($low_stock_products)): ?>
                        <div class="alert alert-success">
                            All products are sufficiently stocked.
                        </div>
                    <?php endif; ?>
                    <a href="#" class="btn btn-outline-primary btn-sm" data-page="inventory">View All Alerts</a>
                </div>
            </div>
        </div>
    </div>
</div>