<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - KEIA CHASE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Same styles as admin dashboard */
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
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 0;
        }
        
        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .logo img {
            max-width: 180px;
            height: auto;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s;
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
            padding: 20px;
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
            border-left: 4px solid var(--warning-color);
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
            background-color: var(--warning-color);
        }
        
        .badge-out {
            background-color: var(--danger-color);
        }
        
        .badge-in {
            background-color: var(--success-color);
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
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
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
                    <a class="nav-link active" href="staff-dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="products.php">
                        <i class="fas fa-tshirt"></i> Products
                    </a>
                    <a class="nav-link" href="inventory.php">
                        <i class="fas fa-boxes"></i> Inventory
                    </a>
                    <a class="nav-link" href="sales.php">
                        <i class="fas fa-shopping-cart"></i> Sales
                    </a>
                    <a class="nav-link" href="customers.php">
                        <i class="fas fa-users"></i> Customers
                    </a>
                    <div class="user-info mt-3">
                        <small>Logged in as: <strong>Staff Member</strong></small>
                        <br>
                        <small>Role: <strong>Staff</strong></small>
                    </div>
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <h2 class="page-title">Staff Dashboard</h2>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Welcome Staff Member! You have limited access to system features.
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <i class="fas fa-tshirt"></i>
                            <div class="number">152</div>
                            <div class="label">Total Products</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <i class="fas fa-shopping-cart"></i>
                            <div class="number">₱12,450</div>
                            <div class="label">Today's Sales</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="number">8</div>
                            <div class="label">Low Stock Items</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <i class="fas fa-users"></i>
                            <div class="number">42</div>
                            <div class="label">New Customers</div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span>Recent Sales</span>
                                <a href="sales.php" class="btn btn-primary btn-sm">New Sale</a>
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
                                            <tr>
                                                <td>TXN-00123</td>
                                                <td>Maria Santos</td>
                                                <td>2023-06-15</td>
                                                <td>₱1,250</td>
                                            </tr>
                                            <tr>
                                                <td>TXN-00122</td>
                                                <td>Juan Dela Cruz</td>
                                                <td>2023-06-15</td>
                                                <td>₱2,800</td>
                                            </tr>
                                            <tr>
                                                <td>TXN-00121</td>
                                                <td>Ana Reyes</td>
                                                <td>2023-06-14</td>
                                                <td>₱3,150</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                Quick Actions
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="sales.php" class="btn btn-primary">
                                        <i class="fas fa-cash-register"></i> Process Sale
                                    </a>
                                    <a href="products.php" class="btn btn-outline-primary">
                                        <i class="fas fa-search"></i> Find Product
                                    </a>
                                    <a href="customers.php" class="btn btn-outline-primary">
                                        <i class="fas fa-user-plus"></i> Add Customer
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                Low Stock Alerts
                            </div>
                            <div class="card-body">
                                <div class="alert alert-low-stock mb-3">
                                    <strong>Floral Summer Dress</strong><br>
                                    <small>Only 3 items left</small>
                                </div>
                                <div class="alert alert-low-stock mb-3">
                                    <strong>Denim Jacket</strong><br>
                                    <small>Only 2 items left</small>
                                </div>
                                <a href="inventory.php" class="btn btn-outline-primary btn-sm">View Inventory</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>