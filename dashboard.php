<?php
require_once 'config/config.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect('auth/login.php');
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get user statistics
$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$monthStart = date('Y-m-01');

$todayEmissions = getUserEmissions($conn, $userId, $today, $today);
$weekEmissions = getUserEmissions($conn, $userId, $weekStart, $today);
$monthEmissions = getUserEmissions($conn, $userId, $monthStart, $today);
$totalEmissions = getUserEmissions($conn, $userId);

// Get recent activities
$stmt = $conn->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY activity_date DESC, created_at DESC LIMIT 5");
$stmt->execute([$userId]);
$recentActivities = $stmt->fetchAll();

// Get personalized tip
$personalizedTip = getPersonalizedTip($conn, $userId);

// Get educational content
$stmt = $conn->prepare("SELECT * FROM educational_content WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
$stmt->execute();
$educationalContent = $stmt->fetchAll();

// Role-specific data
if ($role === 'peer_coach') {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE assigned_coach_id = ?");
    $stmt->execute([$userId]);
    $assignedUsersCount = $stmt->fetch()['count'];
}

if ($role === 'admin' || $role === 'environmental_officer') {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
    $stmt->execute();
    $totalUsers = $stmt->fetch()['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%); min-height: 100vh;">
    <?php include 'includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row mb-4">
            <div class="col">
                <h2>Welcome, <?php echo $_SESSION['full_name']; ?>! <?php echo getRoleBadge($role); ?></h2>
                <p class="text-muted">Track your carbon footprint and make a difference</p>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="text-muted">Today</h6>
                        <h3 class="mb-0"><?php echo formatNumber($todayEmissions); ?> kg</h3>
                        <small class="text-muted">CO₂ Emissions</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="text-muted">This Week</h6>
                        <h3 class="mb-0"><?php echo formatNumber($weekEmissions); ?> kg</h3>
                        <small class="text-muted">CO₂ Emissions</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="text-muted">This Month</h6>
                        <h3 class="mb-0"><?php echo formatNumber($monthEmissions); ?> kg</h3>
                        <small class="text-muted">CO₂ Emissions</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="text-muted">Total</h6>
                        <h3 class="mb-0"><?php echo formatNumber($totalEmissions); ?> kg</h3>
                        <small class="text-muted">CO₂ Emissions</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Personalized Tip -->
                <div class="card mb-4 border-success">
                    <div class="card-body">
                        <h5 class="card-title">💡 Personalized Tip</h5>
                        <p class="mb-0"><?php echo $personalizedTip; ?></p>
                    </div>
                </div>
                
                <!-- Recent Activities -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Activities</h5>
                        <a href="user/activities.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentActivities) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Category</th>
                                            <th>Activity</th>
                                            <th>Emissions (kg CO₂)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentActivities as $activity): ?>
                                            <tr>
                                                <td><?php echo formatDate($activity['activity_date']); ?></td>
                                                <td>
                                                    <?php echo getCategoryIcon($activity['category']); ?>
                                                    <?php echo ucfirst($activity['category']); ?>
                                                </td>
                                                <td><?php echo $activity['activity_type']; ?></td>
                                                <td><?php echo formatNumber($activity['carbon_emission']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No activities logged yet. <a href="user/activities.php">Start tracking now!</a></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Role-specific sections -->
                <?php if ($role === 'peer_coach'): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Coach Dashboard</h5>
                        </div>
                        <div class="card-body">
                            <p>You are coaching <strong><?php echo $assignedUsersCount; ?></strong> users.</p>
                            <a href="coach/my-users.php" class="btn btn-success">View My Users</a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if ($role === 'admin' || $role === 'environmental_officer'): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">System Overview</h5>
                        </div>
                        <div class="card-body">
                            <p>Total Active Users: <strong><?php echo $totalUsers; ?></strong></p>
                            <?php if ($role === 'admin'): ?>
                                <a href="admin/users.php" class="btn btn-danger me-2">Manage Users</a>
                                <a href="admin/settings.php" class="btn btn-secondary">System Settings</a>
                            <?php else: ?>
                                <a href="officer/content.php" class="btn btn-info me-2">Manage Content</a>
                                <a href="officer/emission-factors.php" class="btn btn-warning">Emission Factors</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="user/activities.php" class="btn btn-success">📝 Log Activity</a>
                            <a href="user/analytics.php" class="btn btn-info">📊 View Analytics</a>
                            <a href="user/education.php" class="btn btn-primary">📚 Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Educational Content - Full Width Above Footer -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Latest Tips & Articles</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php foreach ($educationalContent as $content): ?>
                                <div class="col-md-4">
                                    <div class="card h-100 border">
                                        <div class="card-body">
                                            <h6 class="mb-2"><?php echo $content['title']; ?></h6>
                                            <span class="badge bg-success-subtle text-success mb-2">
                                                <?php echo ucfirst($content['content_type']); ?>
                                            </span>
                                            <p class="small text-muted mb-3">
                                                <?php echo substr(strip_tags($content['content']), 0, 100); ?>...
                                            </p>
                                            <a href="user/education.php?id=<?php echo $content['content_id']; ?>" 
                                               class="btn btn-sm btn-outline-success">Read more</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="user/education.php" class="btn btn-sm btn-success w-100 mt-3">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once 'includes/footer.php'; ?>

</body>
</html>
