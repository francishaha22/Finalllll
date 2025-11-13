<?php
include 'includes/auth.php';
redirectIfNotLoggedIn();

$page = $_GET['page'] ?? 'dashboard';
$allowed_pages = ['dashboard', 'products', 'inventory', 'sales', 'customers', 'reports'];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KEIA CHASE STORE - Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div id="main-app">
        <div class="container-fluid">
            <div class="row">
                <?php include 'includes/sidebar.php'; ?>
                
                <div class="col-md-9 col-lg-10 main-content">
                    <?php include "modules/{$page}.php"; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>