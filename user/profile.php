<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'update_profile') {
        $fullName = sanitize($_POST['full_name']);
        $email = sanitize($_POST['email']);
        
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE user_id = ?");
        if ($stmt->execute([$fullName, $email, $userId])) {
            $_SESSION['full_name'] = $fullName;
            $_SESSION['email'] = $email;
            setFlash('success', 'Profile updated successfully.');
        } else {
            setFlash('danger', 'Failed to update profile.');
        }
        redirect('user/profile.php');
    } elseif (isset($_POST['action']) && $_POST['action'] == 'change_password') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Get current password
        $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if (!password_verify($currentPassword, $user['password'])) {
            setFlash('danger', 'Current password is incorrect.');
        } elseif ($newPassword !== $confirmPassword) {
            setFlash('danger', 'New passwords do not match.');
        } elseif (strlen($newPassword) < 6) {
            setFlash('danger', 'New password must be at least 6 characters.');
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            if ($stmt->execute([$hashedPassword, $userId])) {
                setFlash('success', 'Password changed successfully.');
            } else {
                setFlash('danger', 'Failed to change password.');
            }
        }
        redirect('user/profile.php');
    }
}

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Get coach info if assigned
$coachInfo = null;
if ($user['assigned_coach_id']) {
    $stmt = $conn->prepare("SELECT full_name, email FROM users WHERE user_id = ?");
    $stmt->execute([$user['assigned_coach_id']]);
    $coachInfo = $stmt->fetch();
}

// Get statistics
$totalEmissions = getUserEmissions($conn, $userId);
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM activity_logs WHERE user_id = ?");
$stmt->execute([$userId]);
$totalActivities = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <h2 class="mb-4">My Profile</h2>
        
        <div class="row">
            <div class="col-md-4">
                <!-- Profile Card -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="avatar-placeholder mb-3">
                            <h1 class="display-4">👤</h1>
                        </div>
                        <h5><?php echo $user['full_name']; ?></h5>
                        <p class="text-muted mb-2">@<?php echo $user['username']; ?></p>
                        <?php echo getRoleBadge($user['role']); ?>
                        
                        <hr>
                        
                        <div class="text-start">
                            <p class="mb-2"><strong>Email:</strong> <?php echo $user['email']; ?></p>
                            <p class="mb-2"><strong>Member Since:</strong> <?php echo formatDate($user['created_at']); ?></p>
                            <p class="mb-2"><strong>Status:</strong> 
                                <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </p>
                        </div>
                        
                        <?php if ($user['role'] === 'user'): ?>
                            <hr>
                            <a href="request-role-upgrade.php?role=peer_coach" class="btn btn-success btn-sm w-100 mb-2">
                                🤝 Become a Peer Coach
                            </a>
                            <a href="request-role-upgrade.php?role=environmental_officer" class="btn btn-outline-success btn-sm w-100">
                                🎓 Become an Environmental Officer
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Statistics Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">My Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-muted">Total Emissions</h6>
                            <h4><?php echo formatNumber($totalEmissions); ?> kg CO₂</h4>
                        </div>
                        <div>
                            <h6 class="text-muted">Activities Logged</h6>
                            <h4><?php echo $totalActivities; ?></h4>
                        </div>
                    </div>
                </div>
                
                <?php if ($coachInfo): ?>
                    <!-- Coach Card -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">My Peer Coach</h5>
                        </div>
                        <div class="card-body">
                            <p><strong><?php echo $coachInfo['full_name']; ?></strong></p>
                            <p class="small text-muted mb-0"><?php echo $coachInfo['email']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-8">
                <!-- Edit Profile Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Edit Profile</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" 
                                       value="<?php echo $user['full_name']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo $user['email']; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
                
                <!-- Change Password Form -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" 
                                       name="current_password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" 
                                       name="new_password" required>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" 
                                       name="confirm_password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-warning">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>