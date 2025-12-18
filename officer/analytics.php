<?php
require_once '../config/config.php';
requireRole('environmental_officer');

$db = new Database();
$conn = $db->getConnection();

// Get system-wide analytics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE status = 'active'");
$stmt->execute();
$totalUsers = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM activity_logs");
$stmt->execute();
$totalActivities = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT SUM(carbon_emission) as total FROM activity_logs");
$stmt->execute();
$totalEmissions = $stmt->fetch()['total'] ?? 0;

// Get category breakdown (all time)
$stmt = $conn->prepare("
    SELECT category, SUM(carbon_emission) as total, COUNT(*) as count
    FROM activity_logs
    GROUP BY category
    ORDER BY total DESC
");
$stmt->execute();
$categoryData = $stmt->fetchAll();

// Get monthly trend (last 12 months)
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(activity_date, '%Y-%m') as month, SUM(carbon_emission) as total
    FROM activity_logs
    WHERE activity_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$stmt->execute();
$monthlyData = $stmt->fetchAll();

// Get top users by emissions
$stmt = $conn->prepare("
    SELECT u.full_name, u.username, SUM(al.carbon_emission) as total
    FROM users u
    INNER JOIN activity_logs al ON u.user_id = al.user_id
    GROUP BY u.user_id
    ORDER BY total DESC
    LIMIT 10
");
$stmt->execute();
$topUsers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Analytics - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container mt-4">
        <h2 class="mb-4">System Analytics</h2>
        
        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="text-muted">Active Users</h6>
                        <h3 class="mb-0"><?php echo $totalUsers; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="text-muted">Total Activities</h6>
                        <h3 class="mb-0"><?php echo number_format($totalActivities); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="text-muted">Total Emissions Tracked</h6>
                        <h3 class="mb-0"><?php echo formatNumber($totalEmissions); ?> kg</h3>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Charts -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Emissions by Category</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Monthly Emissions Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Users -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Top 10 Users by Emissions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Username</th>
                                <th>Total Emissions (kg CO₂)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rank = 1; ?>
                            <?php foreach ($topUsers as $user): ?>
                                <tr>
                                    <td><?php echo $rank++; ?></td>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td>@<?php echo $user['username']; ?></td>
                                    <td><?php echo formatNumber($user['total']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_map('ucfirst', array_column($categoryData, 'category'))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($categoryData, 'total')); ?>,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
        
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthlyData, 'month')); ?>,
                datasets: [{
                    label: 'Monthly Emissions (kg CO₂)',
                    data: <?php echo json_encode(array_column($monthlyData, 'total')); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</body>
</html>
