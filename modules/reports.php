<?php
include '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get report data based on type
$report_type = $_GET['type'] ?? 'daily';
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Sales data for chart
$query = "SELECT DATE(sale_date) as date, SUM(total_amount) as daily_sales 
          FROM sales 
          WHERE sale_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND CURDATE() 
          GROUP BY DATE(sale_date) 
          ORDER BY date";
$stmt = $db->prepare($query);
$stmt->execute();
$sales_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top products
$query = "SELECT p.name, SUM(si.quantity) as total_sold, SUM(si.subtotal) as total_revenue 
          FROM sale_items si 
          JOIN products p ON si.product_id = p.id 
          JOIN sales s ON si.sale_id = s.id 
          WHERE s.sale_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND CURDATE() 
          GROUP BY p.id 
          ORDER BY total_sold DESC 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$top_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sales summary
$query = "SELECT 
          COUNT(*) as total_transactions,
          SUM(total_amount) as total_revenue,
          AVG(total_amount) as average_sale,
          MIN(total_amount) as min_sale,
          MAX(total_amount) as max_sale
          FROM sales 
          WHERE sale_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$sales_summary = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div id="reports-page" class="page-content">
    <h2 class="page-title">Report Generation</h2>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-day fa-2x text-primary mb-3"></i>
                    <h5>Daily Sales Report</h5>
                    <p>Generate report for today's sales</p>
                    <a href="modules/generate_report.php?type=daily" class="btn btn-primary" target="_blank">Generate</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-week fa-2x text-primary mb-3"></i>
                    <h5>Weekly Sales Report</h5>
                    <p>Generate report for this week's sales</p>
                    <a href="modules/generate_report.php?type=weekly" class="btn btn-primary" target="_blank">Generate</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt fa-2x text-primary mb-3"></i>
                    <h5>Monthly Sales Report</h5>
                    <p>Generate report for this month's sales</p>
                    <a href="modules/generate_report.php?type=monthly" class="btn btn-primary" target="_blank">Generate</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Sales Report - Last 30 Days
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Sales Summary (Last 30 Days)
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Total Transactions:</strong> <?php echo $sales_summary['total_transactions']; ?>
                    </div>
                    <div class="mb-3">
                        <strong>Total Revenue:</strong> ₱<?php echo number_format($sales_summary['total_revenue'] ?? 0, 2); ?>
                    </div>
                    <div class="mb-3">
                        <strong>Average Sale:</strong> ₱<?php echo number_format($sales_summary['average_sale'] ?? 0, 2); ?>
                    </div>
                    <div class="mb-3">
                        <strong>Largest Sale:</strong> ₱<?php echo number_format($sales_summary['max_sale'] ?? 0, 2); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    Top Selling Products (Last 30 Days)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Units Sold</th>
                                    <th>Total Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($top_products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo $product['total_sold']; ?></td>
                                    <td>₱<?php echo number_format($product['total_revenue'], 2); ?></td>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const salesData = <?php echo json_encode($sales_data); ?>;
    
    const labels = salesData.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    });
    
    const data = salesData.map(item => parseFloat(item.daily_sales));
    
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Daily Sales (₱)',
                data: data,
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
});
</script>