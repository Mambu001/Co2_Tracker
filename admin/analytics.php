<?php
require_once '../config/config.php';
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Get comprehensive statistics
$stats = [];

// User stats
$stmt = $conn->prepare("SELECT role, COUNT(*) as count FROM users WHERE status = 'active' GROUP BY role");
$stmt->execute();
$stats['users_by_role'] = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
$stmt->execute();
$stats['total_users'] = $stmt->fetch()['total'];

// Activity stats
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM activity_logs");
$stmt->execute();
$stats['total_activities'] = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT SUM(carbon_emission) as total FROM activity_logs");
$stmt->execute();
$stats['total_emissions'] = $stmt->fetch()['total'] ?? 0;

// Content stats
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM educational_content WHERE status = 'published'");
$stmt->execute();
$stats['published_content'] = $stmt->fetch()['total'];

// Daily registrations (last 30 days)
$stmt = $conn->prepare("
    SELECT DATE(created_at) as date, COUNT(*) as count
    FROM users
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
$stmt->execute();
$registrationData = $stmt->fetchAll();

// Category distribution
$stmt = $conn->prepare("
    SELECT category, SUM(carbon_emission) as total
    FROM activity_logs
    GROUP BY category
");
$stmt->execute();
$categoryData = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Analytics - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <h2 class="mb-4">Administrator Analytics</h2>
        
        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="text-muted">Total Users</h6>
                        <h3 class="mb-0"><?php echo $stats['total_users']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="text-muted">Total Activities</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['total_activities']); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="text-muted">Total Emissions</h6>
                        <h3 class="mb-0"><?php echo formatNumber($stats['total_emissions']); ?> kg</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="text-muted">Published Content</h6>
                        <h3 class="mb-0"><?php echo $stats['published_content']; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Users by Role -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Users by Role</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="rolesChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Emissions by Category</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Registrations Trend -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">User Registrations (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="registrationsChart"></canvas>
            </div>
        </div>
        
        <!-- User Roles Breakdown Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">User Role Distribution</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Active Users</th>
                            <th>Badge</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['users_by_role'] as $roleData): ?>
                            <tr>
                                <td><?php echo ucwords(str_replace('_', ' ', $roleData['role'])); ?></td>
                                <td><?php echo $roleData['count']; ?></td>
                                <td><?php echo getRoleBadge($roleData['role']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Roles Chart
        const rolesCtx = document.getElementById('rolesChart').getContext('2d');
        new Chart(rolesCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_map(function($r) { 
                    return ucwords(str_replace('_', ' ', $r['role'])); 
                }, $stats['users_by_role'])); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($stats['users_by_role'], 'count')); ?>,
                    backgroundColor: ['#007bff', '#28a745', '#17a2b8', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
        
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
                plugins: { legend: { position: 'bottom' } }
            }
        });
        
        // Registrations Chart
        const regCtx = document.getElementById('registrationsChart').getContext('2d');
        new Chart(regCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($registrationData, 'date')); ?>,
                datasets: [{
                    label: 'New Registrations',
                    data: <?php echo json_encode(array_column($registrationData, 'count')); ?>,
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>