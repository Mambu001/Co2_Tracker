<?php
require_once '../config/config.php';
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $settings = [
        'site_name' => sanitize($_POST['site_name']),
        'carbon_goal_weekly' => sanitize($_POST['carbon_goal_weekly']),
        'carbon_goal_monthly' => sanitize($_POST['carbon_goal_monthly']),
        'enable_coach_assignment' => isset($_POST['enable_coach_assignment']) ? '1' : '0'
    ];
    
    foreach ($settings as $key => $value) {
        $stmt = $conn->prepare("UPDATE system_settings SET setting_value = ?, updated_by = ? WHERE setting_key = ?");
        $stmt->execute([$value, $_SESSION['user_id'], $key]);
    }
    
    setFlash('Settings updated successfully!', 'success');
    redirect('admin/settings.php');
}

// Get current settings
$stmt = $conn->prepare("SELECT setting_key, setting_value FROM system_settings");
$stmt->execute();
$settingsData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <h2 class="mb-4">System Settings</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">General Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="site_name" class="form-label">Site Name</label>
                                <input type="text" class="form-control" id="site_name" name="site_name" 
                                       value="<?php echo $settingsData['site_name'] ?? 'Carbon Footprint Tracker'; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="carbon_goal_weekly" class="form-label">Weekly Carbon Goal (kg CO₂)</label>
                                <input type="number" class="form-control" id="carbon_goal_weekly" 
                                       name="carbon_goal_weekly" step="1" min="0"
                                       value="<?php echo $settingsData['carbon_goal_weekly'] ?? 50; ?>" required>
                                <small class="text-muted">Recommended weekly carbon emission goal for users</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="carbon_goal_monthly" class="form-label">Monthly Carbon Goal (kg CO₂)</label>
                                <input type="number" class="form-control" id="carbon_goal_monthly" 
                                       name="carbon_goal_monthly" step="1" min="0"
                                       value="<?php echo $settingsData['carbon_goal_monthly'] ?? 200; ?>" required>
                                <small class="text-muted">Recommended monthly carbon emission goal for users</small>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_coach_assignment" 
                                           name="enable_coach_assignment" 
                                           <?php echo ($settingsData['enable_coach_assignment'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="enable_coach_assignment">
                                        Enable Coach Assignment
                                    </label>
                                </div>
                                <small class="text-muted">Allow automatic assignment of peer coaches to new users</small>
                            </div>
                            
                            <hr>
                            
                            <button type="submit" class="btn btn-success">Save Settings</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0">Quick Info</h6>
                    </div>
                    <div class="card-body">
                        <p class="small mb-2"><strong>Database:</strong> carbon_tracker</p>
                        <p class="small mb-2"><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                        <p class="small mb-0"><strong>Last Updated:</strong> <?php echo date('M d, Y H:i'); ?></p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">System Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="users.php" class="btn btn-primary btn-sm">Manage Users</a>
                            <a href="coaches.php" class="btn btn-success btn-sm">Manage Coaches</a>
                            <a href="analytics.php" class="btn btn-info btn-sm">View Analytics</a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>