<?php
session_start();
// Simulate user session
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';
$_SESSION['full_name'] = 'System Administrator';

// Initialize empty data arrays
$products = isset($_SESSION['products']) ? $_SESSION['products'] : [];
$sales = isset($_SESSION['sales']) ? $_SESSION['sales'] : [];
$customers = isset($_SESSION['customers']) ? $_SESSION['customers'] : [];
$users = isset($_SESSION['users']) ? $_SESSION['users'] : [
    [
        'id' => 1,
        'username' => 'admin',
        'email' => 'admin@keiachase.com',
        'full_name' => 'System Administrator',
        'role' => 'admin',
        'status' => 'active',
        'last_login' => date('Y-m-d H:i:s'),
        'created_at' => date('Y-m-d H:i:s')
    ]
];

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add_product':
            $newProduct = [
                'id' => count($products) + 1,
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'category' => $_POST['category'],
                'price' => floatval($_POST['price']),
                'cost_price' => floatval($_POST['cost_price']),
                'stock_quantity' => intval($_POST['stock_quantity']),
                'min_stock_level' => intval($_POST['min_stock_level']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $products[] = $newProduct;
            $_SESSION['products'] = $products;
            $success_message = "Product '{$newProduct['name']}' added successfully!";
            break;
            
        case 'update_stock':
            $product_id = intval($_POST['product_id']);
            $new_stock = intval($_POST['new_stock']);
            foreach ($products as &$product) {
                if ($product['id'] == $product_id) {
                    $product['stock_quantity'] = $new_stock;
                    $product['updated_at'] = date('Y-m-d H:i:s');
                    break;
                }
            }
            $_SESSION['products'] = $products;
            $success_message = "Stock updated successfully!";
            break;
            
        case 'delete_product':
            $product_id = intval($_POST['product_id']);
            $products = array_filter($products, function($product) use ($product_id) {
                return $product['id'] != $product_id;
            });
            $products = array_values($products);
            $_SESSION['products'] = $products;
            $success_message = "Product deleted successfully!";
            break;
            
        case 'add_customer':
            $newCustomer = [
                'id' => count($customers) + 1,
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'address' => $_POST['address'],
                'total_purchases' => 0,
                'last_purchase' => 'Never',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $customers[] = $newCustomer;
            $_SESSION['customers'] = $customers;
            $success_message = "Customer '{$newCustomer['name']}' added successfully!";
            break;
            
        case 'add_sale':
            // Generate transaction ID
            $transaction_id = 'TXN-' . date('YmdHis') . rand(100, 999);
            
            $newSale = [
                'id' => count($sales) + 1,
                'transaction_id' => $transaction_id,
                'customer_id' => $_POST['customer_id'] ? intval($_POST['customer_id']) : null,
                'customer_name' => $_POST['customer_name'],
                'items' => json_decode($_POST['sale_items'], true),
                'total_amount' => floatval($_POST['total_amount']),
                'payment_method' => $_POST['payment_method'],
                'sale_date' => date('Y-m-d H:i:s')
            ];
            
            // Update product stock
            foreach ($newSale['items'] as $item) {
                foreach ($products as &$product) {
                    if ($product['id'] == $item['product_id']) {
                        $product['stock_quantity'] -= $item['quantity'];
                        $product['updated_at'] = date('Y-m-d H:i:s');
                        break;
                    }
                }
            }
            
            // Update customer purchase history
            if ($newSale['customer_id']) {
                foreach ($customers as &$customer) {
                    if ($customer['id'] == $newSale['customer_id']) {
                        $customer['total_purchases'] += $newSale['total_amount'];
                        $customer['last_purchase'] = date('Y-m-d H:i:s');
                        break;
                    }
                }
            }
            
            $sales[] = $newSale;
            $_SESSION['products'] = $products;
            $_SESSION['customers'] = $customers;
            $_SESSION['sales'] = $sales;
            $success_message = "Sale completed successfully! Transaction ID: {$transaction_id}";
            break;
            
        case 'add_user':
            $newUser = [
                'id' => count($users) + 1,
                'username' => $_POST['username'],
                'email' => $_POST['email'],
                'full_name' => $_POST['full_name'],
                'role' => $_POST['role'],
                'status' => 'active',
                'last_login' => 'Never',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $users[] = $newUser;
            $_SESSION['users'] = $users;
            $success_message = "User '{$newUser['username']}' added successfully!";
            break;
            
        case 'delete_user':
            $user_id = intval($_POST['user_id']);
            $users = array_filter($users, function($user) use ($user_id) {
                return $user['id'] != $user_id;
            });
            $users = array_values($users);
            $_SESSION['users'] = $users;
            $success_message = "User deleted successfully!";
            break;
    }
}

// Calculate dashboard statistics
$total_products = count($products);
$total_customers = count($customers);
$total_users = count($users);
$low_stock_count = count(array_filter($products, function($p) { 
    return $p['stock_quantity'] <= $p['min_stock_level']; 
}));

// Calculate today's sales
$today_sales = 0;
$today = date('Y-m-d');
foreach ($sales as $sale) {
    if (date('Y-m-d', strtotime($sale['sale_date'])) == $today) {
        $today_sales += $sale['total_amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KEIA CHASE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8a2be2;
            --primary-light: #9d45e5;
            --primary-dark: #6a0dad;
            --secondary-color: #ff6b6b;
            --accent-color: #4ecdc4;
            --dark-color: #2d3047;
            --light-color: #f8f9fa;
            --gray-color: #6c757d;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 0;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }
        
        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: none;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--dark-color);
        }
        
        .stat-card .label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .alert-low-stock {
            background-color: rgba(255,193,7,0.1);
            border-left: 4px solid #ffc107;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .page-title {
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }
        
        .badge-low {
            background-color: #ffc107;
            color: #000;
        }
        
        .badge-out {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-in {
            background-color: #28a745;
            color: white;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(138, 43, 226, 0.25);
        }
        
        .user-info {
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
            margin: 20px;
            padding: 15px;
        }
        
        .module-content {
            display: none;
            animation: fadeIn 0.5s ease-in;
        }
        
        .module-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        
        .sale-item {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
            background: #f8f9fa;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="logo">
                    <div style="background-color: white; color: #8a2be2; padding: 10px; text-align: center; border-radius: 8px;">
                        <h4>KEIA CHASE</h4>
                        <p style="font-size: 0.8rem; margin: 0;">Fashion Store</p>
                    </div>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" data-module="dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" data-module="products">
                        <i class="fas fa-tshirt"></i> Product Management
                    </a>
                    <a class="nav-link" data-module="inventory">
                        <i class="fas fa-boxes"></i> Inventory
                    </a>
                    <a class="nav-link" data-module="sales">
                        <i class="fas fa-shopping-cart"></i> Sales
                    </a>
                    <a class="nav-link" data-module="customers">
                        <i class="fas fa-users"></i> Customers
                    </a>
                    <a class="nav-link" data-module="reports">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                    <a class="nav-link" data-module="users">
                        <i class="fas fa-user-cog"></i> User Management
                    </a>
                    <div class="user-info mt-3">
                        <small>Logged in as: <strong><?php echo $_SESSION['full_name']; ?></strong></small>
                        <br>
                        <small>Role: <strong><?php echo ucfirst($_SESSION['role']); ?></strong></small>
                    </div>
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Dashboard Module -->
                <div id="dashboard-module" class="module-content active">
                    <h2 class="page-title">Admin Dashboard</h2>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card stat-card" onclick="showModule('products')">
                                <i class="fas fa-tshirt"></i>
                                <div class="number"><?php echo $total_products; ?></div>
                                <div class="label">Total Products</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card" onclick="showModule('sales')">
                                <i class="fas fa-shopping-cart"></i>
                                <div class="number">₱<?php echo number_format($today_sales, 2); ?></div>
                                <div class="label">Today's Sales</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card" onclick="showModule('inventory')">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div class="number"><?php echo $low_stock_count; ?></div>
                                <div class="label">Low Stock Items</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card" onclick="showModule('customers')">
                                <i class="fas fa-users"></i>
                                <div class="number"><?php echo $total_customers; ?></div>
                                <div class="label">Total Customers</div>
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
                                    <?php if (empty($sales)): ?>
                                        <div class="empty-state">
                                            <i class="fas fa-shopping-cart"></i>
                                            <h4>No Sales Yet</h4>
                                            <p>Start processing sales to see transactions here.</p>
                                            <button class="btn btn-primary" onclick="showModule('sales')">
                                                <i class="fas fa-cash-register"></i> Process First Sale
                                            </button>
                                        </div>
                                    <?php else: ?>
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
                                                    <?php foreach(array_slice(array_reverse($sales), 0, 5) as $sale): ?>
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
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    Low Stock Alerts
                                </div>
                                <div class="card-body">
                                    <?php 
                                    $low_stock_products = array_filter($products, function($p) { 
                                        return $p['stock_quantity'] <= $p['min_stock_level']; 
                                    });
                                    ?>
                                    <?php if (empty($low_stock_products)): ?>
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                            <p>All products are sufficiently stocked</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach(array_slice($low_stock_products, 0, 3) as $product): ?>
                                        <div class="alert alert-low-stock mb-3">
                                            <strong><?php echo $product['name']; ?></strong><br>
                                            <small>Only <?php echo $product['stock_quantity']; ?> items left (Min: <?php echo $product['min_stock_level']; ?>)</small>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <button class="btn btn-outline-primary btn-sm w-100" onclick="showModule('inventory')">
                                        View Inventory
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Management Module -->
                <div id="products-module" class="module-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="page-title">Product Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            Product List
                        </div>
                        <div class="card-body">
                            <?php if (empty($products)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-tshirt"></i>
                                    <h4>No Products Yet</h4>
                                    <p>Start by adding your first product to the inventory.</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                        <i class="fas fa-plus"></i> Add First Product
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Product Name</th>
                                                <th>Category</th>
                                                <th>Price</th>
                                                <th>Cost</th>
                                                <th>Stock</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($products as $product): ?>
                                            <tr>
                                                <td>P-<?php echo str_pad($product['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><?php echo $product['category']; ?></td>
                                                <td>₱<?php echo number_format($product['price'], 2); ?></td>
                                                <td>₱<?php echo number_format($product['cost_price'], 2); ?></td>
                                                <td><?php echo $product['stock_quantity']; ?></td>
                                                <td>
                                                    <?php if($product['stock_quantity'] == 0): ?>
                                                        <span class="badge badge-out">Out of Stock</span>
                                                    <?php elseif($product['stock_quantity'] <= $product['min_stock_level']): ?>
                                                        <span class="badge badge-low">Low Stock</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-in">In Stock</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="updateStock(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['stock_quantity']; ?>)">
                                                        Update Stock
                                                    </button>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="delete_product">
                                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete <?php echo $product['name']; ?>?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Inventory Module -->
                <div id="inventory-module" class="module-content">
                    <h2 class="page-title">Inventory Management</h2>
                    
                    <div class="card">
                        <div class="card-header">
                            Stock Overview
                        </div>
                        <div class="card-body">
                            <?php if (empty($products)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-boxes"></i>
                                    <h4>No Inventory Yet</h4>
                                    <p>Add products to start managing your inventory.</p>
                                    <button class="btn btn-primary" onclick="showModule('products')">
                                        <i class="fas fa-tshirt"></i> Add Products
                                    </button>
                                </div>
                            <?php else: ?>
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
                                            <?php foreach($products as $product): ?>
                                            <tr>
                                                <td>P-<?php echo str_pad($product['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><?php echo $product['category']; ?></td>
                                                <td><?php echo $product['stock_quantity']; ?></td>
                                                <td><?php echo $product['min_stock_level']; ?></td>
                                                <td>
                                                    <?php if($product['stock_quantity'] == 0): ?>
                                                        <span class="badge badge-out">Out of Stock</span>
                                                    <?php elseif($product['stock_quantity'] <= $product['min_stock_level']): ?>
                                                        <span class="badge badge-low">Low Stock</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-in">In Stock</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($product['updated_at'])); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="updateStock(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['stock_quantity']; ?>)">
                                                        Update Stock
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sales Module -->
                <div id="sales-module" class="module-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="page-title">Sales Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newSaleModal">
                            <i class="fas fa-cash-register"></i> New Sale
                        </button>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            Recent Transactions
                        </div>
                        <div class="card-body">
                            <?php if (empty($sales)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-shopping-cart"></i>
                                    <h4>No Sales Yet</h4>
                                    <p>Start processing sales to see transactions here.</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newSaleModal">
                                        <i class="fas fa-cash-register"></i> Process First Sale
                                    </button>
                                </div>
                            <?php else: ?>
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach(array_reverse($sales) as $sale): ?>
                                            <tr>
                                                <td><?php echo $sale['transaction_id']; ?></td>
                                                <td><?php echo date('M j, Y g:i A', strtotime($sale['sale_date'])); ?></td>
                                                <td><?php echo $sale['customer_name'] ?: 'Walk-in Customer'; ?></td>
                                                <td><?php echo count($sale['items']); ?></td>
                                                <td>₱<?php echo number_format($sale['total_amount'], 2); ?></td>
                                                <td><?php echo ucfirst(str_replace('_', ' ', $sale['payment_method'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Customers Module -->
                <div id="customers-module" class="module-content">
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
                            <?php if (empty($customers)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h4>No Customers Yet</h4>
                                    <p>Start adding customers to build your customer database.</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                                        <i class="fas fa-user-plus"></i> Add First Customer
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Customer ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Total Purchases</th>
                                                <th>Last Purchase</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($customers as $customer): ?>
                                            <tr>
                                                <td>C-<?php echo str_pad($customer['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                                <td><?php echo $customer['email']; ?></td>
                                                <td><?php echo $customer['phone']; ?></td>
                                                <td>₱<?php echo number_format($customer['total_purchases'], 2); ?></td>
                                                <td><?php echo $customer['last_purchase']; ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Reports Module -->
                <div id="reports-module" class="module-content">
                    <h2 class="page-title">Report Generation</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-day fa-2x text-primary mb-3"></i>
                                    <h5>Daily Sales Report</h5>
                                    <p>Generate report for today's sales</p>
                                    <button class="btn btn-primary" onclick="generateReport('daily')">Generate</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-week fa-2x text-primary mb-3"></i>
                                    <h5>Weekly Sales Report</h5>
                                    <p>Generate report for this week's sales</p>
                                    <button class="btn btn-primary" onclick="generateReport('weekly')">Generate</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-alt fa-2x text-primary mb-3"></i>
                                    <h5>Monthly Sales Report</h5>
                                    <p>Generate report for this month's sales</p>
                                    <button class="btn btn-primary" onclick="generateReport('monthly')">Generate</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            Sales Analytics
                        </div>
                        <div class="card-body">
                            <?php if (empty($sales)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-chart-bar"></i>
                                    <h4>No Sales Data</h4>
                                    <p>Process some sales to generate reports and analytics.</p>
                                    <button class="btn btn-primary" onclick="showModule('sales')">
                                        <i class="fas fa-cash-register"></i> Process Sales
                                    </button>
                                </div>
                            <?php else: ?>
                                <canvas id="salesChart" height="100"></canvas>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- User Management Module -->
                <div id="users-module" class="module-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="page-title">User Management</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="fas fa-user-plus"></i> Add User
                        </button>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <i class="fas fa-users"></i>
                                <div class="number"><?php echo $total_users; ?></div>
                                <div class="label">Total Users</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <i class="fas fa-user-shield"></i>
                                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['role'] == 'admin'; })); ?></div>
                                <div class="label">Administrators</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <i class="fas fa-user-tie"></i>
                                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['role'] == 'staff'; })); ?></div>
                                <div class="label">Staff Members</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <i class="fas fa-user-check"></i>
                                <div class="number"><?php echo count(array_filter($users, function($u) { return $u['status'] == 'active'; })); ?></div>
                                <div class="label">Active Users</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            User List
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>User ID</th>
                                            <th>Username</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Last Login</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($users as $user): ?>
                                        <tr>
                                            <td>U-<?php echo str_pad($user['id'], 3, '0', STR_PAD_LEFT); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-2">
                                                        <span class="avatar-text"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></span>
                                                    </div>
                                                    <?php echo htmlspecialchars($user['username']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            <td><?php echo $user['email']; ?></td>
                                            <td>
                                                <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-secondary'; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $user['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                                    <?php echo ucfirst($user['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $user['last_login']; ?></td>
                                            <td>
                                                <?php if ($user['id'] != 1): // Prevent deleting main admin ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete <?php echo $user['username']; ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_product">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter product name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Enter product description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-control" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Dresses">Dresses</option>
                                <option value="Tops">Tops</option>
                                <option value="Bottoms">Bottoms</option>
                                <option value="Outerwear">Outerwear</option>
                                <option value="Footwear">Footwear</option>
                                <option value="Accessories">Accessories</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Selling Price (₱) *</label>
                                    <input type="number" class="form-control" name="price" step="0.01" min="0" required placeholder="0.00">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cost Price (₱) *</label>
                                    <input type="number" class="form-control" name="cost_price" step="0.01" min="0" required placeholder="0.00">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control" name="stock_quantity" min="0" required value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Min Stock Level *</label>
                                    <input type="number" class="form-control" name="min_stock_level" min="1" value="5" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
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
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter customer name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter email address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone" placeholder="Enter phone number">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3" placeholder="Enter customer address"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Customer</button>
                    </div>
                </form>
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
                        <input type="hidden" name="action" value="add_sale">
                        <input type="hidden" name="customer_id" id="customer_id">
                        <input type="hidden" name="customer_name" id="customer_name">
                        <input type="hidden" name="sale_items" id="sale_items">
                        <input type="hidden" name="total_amount" id="total_amount">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Customer</label>
                                <select class="form-control" id="customer_select" onchange="updateCustomer()">
                                    <option value="">Walk-in Customer</option>
                                    <?php foreach($customers as $customer): ?>
                                    <option value="<?php echo $customer['id']; ?>" data-name="<?php echo htmlspecialchars($customer['name']); ?>">
                                        <?php echo htmlspecialchars($customer['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Method *</label>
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
                                            data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                            data-price="<?php echo $product['price']; ?>"
                                            data-stock="<?php echo $product['stock_quantity']; ?>">
                                        <?php echo htmlspecialchars($product['name']); ?> - ₱<?php echo number_format($product['price'], 2); ?> (Stock: <?php echo $product['stock_quantity']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" class="form-control" id="product_quantity" placeholder="Qty" min="1" value="1" style="max-width: 100px;">
                                <button type="button" class="btn btn-primary" onclick="addProductToSale()">Add</button>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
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

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_user">
                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" class="form-control" name="username" required placeholder="Enter username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required placeholder="Enter email address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="full_name" required placeholder="Enter full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role *</label>
                            <select class="form-control" name="role" required>
                                <option value="staff">Staff</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Navigation function
        function showModule(moduleName) {
            // Hide all modules
            document.querySelectorAll('.module-content').forEach(module => {
                module.classList.remove('active');
            });
            
            // Show selected module
            document.getElementById(moduleName + '-module').classList.add('active');
            
            // Update active navigation
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });
            document.querySelector(`[data-module="${moduleName}"]`).classList.add('active');
            
            // Load specific module data
            if (moduleName === 'reports') {
                loadSalesChart();
            }
        }
        
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Add click events to navigation
            document.querySelectorAll('.sidebar .nav-link[data-module]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    showModule(this.getAttribute('data-module'));
                });
            });
        });
        
        // Product Management Functions
        function updateStock(productId, productName, currentStock) {
            const newStock = prompt(`Update stock for "${productName}":`, currentStock);
            if (newStock !== null && !isNaN(newStock)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="update_stock">
                    <input type="hidden" name="product_id" value="${productId}">
                    <input type="hidden" name="new_stock" value="${newStock}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Sales Functions
        let saleItems = [];
        let saleTotal = 0;
        
        function updateCustomer() {
            const select = document.getElementById('customer_select');
            const selectedOption = select.options[select.selectedIndex];
            document.getElementById('customer_id').value = selectedOption.value || '';
            document.getElementById('customer_name').value = selectedOption.getAttribute('data-name') || 'Walk-in Customer';
        }
        
        function addProductToSale() {
            const productSelect = document.getElementById('product_select');
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const quantity = parseInt(document.getElementById('product_quantity').value);
            
            if (!selectedOption.value || quantity < 1) {
                alert('Please select a product and enter valid quantity');
                return;
            }
            
            const productId = selectedOption.value;
            const productName = selectedOption.getAttribute('data-name');
            const price = parseFloat(selectedOption.getAttribute('data-price'));
            const stock = parseInt(selectedOption.getAttribute('data-stock'));
            
            if (quantity > stock) {
                alert('Insufficient stock! Available: ' + stock);
                return;
            }
            
            // Check if product already in cart
            const existingIndex = saleItems.findIndex(item => item.product_id == productId);
            if (existingIndex !== -1) {
                saleItems[existingIndex].quantity += quantity;
                saleItems[existingIndex].subtotal = saleItems[existingIndex].quantity * price;
            } else {
                saleItems.push({
                    product_id: productId,
                    product_name: productName,
                    price: price,
                    quantity: quantity,
                    subtotal: quantity * price
                });
            }
            
            renderSaleItems();
            
            // Reset form
            productSelect.selectedIndex = 0;
            document.getElementById('product_quantity').value = 1;
        }
        
        function removeSaleItem(index) {
            saleItems.splice(index, 1);
            renderSaleItems();
        }
        
        function renderSaleItems() {
            const tbody = document.getElementById('sale_items_body');
            tbody.innerHTML = '';
            
            saleTotal = 0;
            
            saleItems.forEach((item, index) => {
                saleTotal += item.subtotal;
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.product_name}</td>
                    <td>₱${item.price.toFixed(2)}</td>
                    <td>${item.quantity}</td>
                    <td>₱${item.subtotal.toFixed(2)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeSaleItem(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
            
            document.getElementById('sale_total').textContent = '₱' + saleTotal.toFixed(2);
            document.getElementById('total_amount').value = saleTotal;
            document.getElementById('complete_sale_btn').disabled = saleTotal === 0;
            
            // Update sale items hidden field
            document.getElementById('sale_items').value = JSON.stringify(saleItems);
        }
        
        // Report Functions
        function generateReport(type) {
            alert('Generating ' + type + ' sales report...\n\nIn a real implementation, this would download a PDF or Excel file.');
        }
        
        function loadSalesChart() {
            const ctx = document.getElementById('salesChart');
            if (!ctx) return;
            
            // Sample chart data - in real app, this would come from PHP
            const salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jun 1', 'Jun 5', 'Jun 10', 'Jun 15', 'Jun 20', 'Jun 25', 'Jun 30'],
                    datasets: [{
                        label: 'Daily Sales (₱)',
                        data: [28500, 32000, 41000, 37500, 45000, 38000, 42000],
                        backgroundColor: 'rgba(138, 43, 226, 0.1)',
                        borderColor: 'rgba(138, 43, 226, 0.7)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Reset sale form when modal is closed
        document.getElementById('newSaleModal').addEventListener('hidden.bs.modal', function () {
            saleItems = [];
            saleTotal = 0;
            renderSaleItems();
            document.getElementById('customer_select').selectedIndex = 0;
            updateCustomer();
        });
    </script>
</body>
</html>