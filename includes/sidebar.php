<div class="col-md-3 col-lg-2 sidebar">
    <div class="logo">
        <div class="brand-logo-sidebar">
            <h4>KEIA CHASE</h4>
            <p>Fashion Store</p>
        </div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="#" data-page="dashboard">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a class="nav-link" href="#" data-page="products">
            <i class="fas fa-tshirt"></i> Product Management
        </a>
        <a class="nav-link" href="#" data-page="inventory">
            <i class="fas fa-boxes"></i> Inventory
        </a>
        <a class="nav-link" href="#" data-page="sales">
            <i class="fas fa-shopping-cart"></i> Sales
        </a>
        <a class="nav-link" href="#" data-page="customers">
            <i class="fas fa-users"></i> Customers
        </a>
        <a class="nav-link" href="#" data-page="reports">
            <i class="fas fa-chart-bar"></i> Reports
        </a>
        <div class="user-info mt-3 p-3">
            <small>Logged in as: <strong><?php echo $_SESSION['full_name']; ?></strong></small>
            <br>
            <small>Role: <strong><?php echo ucfirst($_SESSION['role']); ?></strong></small>
        </div>
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>