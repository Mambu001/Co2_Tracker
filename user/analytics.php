<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Get user's registration date to limit analytics
$stmt = $conn->prepare("SELECT DATE(created_at) as reg_date FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$userRegDate = $stmt->fetch()['reg_date'];

// Get analytics data
$period = isset($_GET['period']) ? $_GET['period'] : '30';

$calculatedStartDate = date('Y-m-d', strtotime("-$period days"));
$endDate = date('Y-m-d');

// Don't show data before user registration
$startDate = ($calculatedStartDate < $userRegDate) ? $userRegDate : $calculatedStartDate;

// Get emissions by category
$stmt = $conn->prepare("
    SELECT category, SUM(carbon_emission) as total, COUNT(*) as count
    FROM activity_logs 
    WHERE user_id = ? AND activity_date BETWEEN ? AND ?
    GROUP BY category
    ORDER BY total DESC
");
$stmt->execute([$userId, $startDate, $endDate]);
$categoryData = $stmt->fetchAll();

// Get daily emissions trend
$stmt = $conn->prepare("
    SELECT activity_date, SUM(carbon_emission) as total
    FROM activity_logs 
    WHERE user_id = ? AND activity_date BETWEEN ? AND ?
    GROUP BY activity_date
    ORDER BY activity_date ASC
");
$stmt->execute([$userId, $startDate, $endDate]);
$dailyData = $stmt->fetchAll();

// Get top activities
$stmt = $conn->prepare("
    SELECT activity_type, category, SUM(carbon_emission) as total, COUNT(*) as count
    FROM activity_logs 
    WHERE user_id = ? AND activity_date BETWEEN ? AND ?
    GROUP BY activity_type, category
    ORDER BY total DESC
    LIMIT 5
");
$stmt->execute([$userId, $startDate, $endDate]);
$topActivities = $stmt->fetchAll();

// Calculate statistics
$totalEmissions = array_sum(array_column($categoryData, 'total'));
$avgDaily = count($dailyData) > 0 ? $totalEmissions / count($dailyData) : 0;
$totalActivities = array_sum(array_column($categoryData, 'count'));

// Calculate actual number of days since registration (for display)
$regDateTime = new DateTime($userRegDate);
$endDateTime = new DateTime($endDate);
$daysSinceReg = $regDateTime->diff($endDateTime)->days + 1;
$actualDaysInPeriod = min($daysSinceReg, $period);

// Prepare chart data
$categoryLabels = array_column($categoryData, 'category');
$categoryValues = array_column($categoryData, 'total');

// Fill in missing dates with zero emissions (only from registration date)
$dateLabels = [];
$dateValues = [];
$existingData = [];
foreach ($dailyData as $day) {
    $existingData[$day['activity_date']] = $day['total'];
}

$currentDate = new DateTime($startDate);
$endDateTime = new DateTime($endDate);
while ($currentDate <= $endDateTime) {
    $dateStr = $currentDate->format('Y-m-d');
    $dateLabels[] = $dateStr;
    $dateValues[] = isset($existingData[$dateStr]) ? $existingData[$dateStr] : 0;
    $currentDate->modify('+1 day');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col">
                <h2>Carbon Footprint Analytics</h2>
                <p class="text-muted">Visualize your carbon emissions and track progress</p>
            </div>
            <div class="col-auto">
                <select class="form-select" onchange="location.href='?period='+this.value">
                    <option value="7" <?php echo $period == 7 ? 'selected' : ''; ?>>Last 7 Days</option>
                    <option value="30" <?php echo $period == 30 ? 'selected' : ''; ?>>Last 30 Days</option>
                    <option value="90" <?php echo $period == 90 ? 'selected' : ''; ?>>Last 90 Days</option>
                    <option value="365" <?php echo $period == 365 ? 'selected' : ''; ?>>Last Year</option>
                </select>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="text-muted">Total Emissions</h6>
                        <h3 class="mb-0"><?php echo formatNumber($totalEmissions); ?> kg</h3>
                        <small class="text-muted">CO₂ in last <?php echo $actualDaysInPeriod; ?> day<?php echo $actualDaysInPeriod != 1 ? 's' : ''; ?></small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="text-muted">Daily Average</h6>
                        <h3 class="mb-0"><?php echo formatNumber($avgDaily); ?> kg</h3>
                        <small class="text-muted">CO₂ per day</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="text-muted">Activities Logged</h6>
                        <h3 class="mb-0"><?php echo $totalActivities; ?></h3>
                        <small class="text-muted">in last <?php echo $actualDaysInPeriod; ?> day<?php echo $actualDaysInPeriod != 1 ? 's' : ''; ?></small>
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
                        <h5 class="mb-0">Daily Emissions Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Activities -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Emission Sources</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Activity</th>
                                        <th>Category</th>
                                        <th>Times Logged</th>
                                        <th>Total CO₂</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topActivities as $activity): ?>
                                        <tr>
                                            <td><?php echo $activity['activity_type']; ?></td>
                                            <td>
                                                <?php echo getCategoryIcon($activity['category']); ?>
                                                <?php echo ucfirst($activity['category']); ?>
                                            </td>
                                            <td><?php echo $activity['count']; ?></td>
                                            <td><?php echo formatNumber($activity['total']); ?> kg</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Category Breakdown</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($categoryData as $cat): ?>
                            <?php 
                                $percentage = $totalEmissions > 0 ? ($cat['total'] / $totalEmissions) * 100 : 0;
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>
                                        <?php echo getCategoryIcon($cat['category']); ?>
                                        <?php echo ucfirst($cat['category']); ?>
                                    </span>
                                    <span><?php echo formatNumber($cat['total']); ?> kg (<?php echo formatNumber($percentage, 1); ?>%)</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_map('ucfirst', $categoryLabels)); ?>,
                datasets: [{
                    data: <?php echo json_encode($categoryValues); ?>,
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dateLabels); ?>,
                datasets: [{
                    label: 'Daily Emissions (kg CO₂)',
                    data: <?php echo json_encode($dateValues); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
            }
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>