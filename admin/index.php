<?php
require_once '../config/config.php';
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Get pending role requests count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM role_upgrade_requests WHERE status = 'pending'");
$stmt->execute();
$pendingRequests = $stmt->fetch()['count'];

// Get total users
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$totalUsers = $stmt->fetch()['count'];

// Get total coaches
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'peer_coach'");
$stmt->execute();
$totalCoaches = $stmt->fetch()['count'];

// Get total environmental officers
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'environmental_officer'");
$stmt->execute();
$totalOfficers = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <h2 class="mb-4">Admin Dashboard</h2>
        
        <?php displayFlash(); ?>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-people fs-1 text-primary"></i>
                        <h3 class="mt-2"><?php echo $totalUsers; ?></h3>
                        <p class="text-muted mb-0">Total Users</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-person-badge fs-1 text-success"></i>
                        <h3 class="mt-2"><?php echo $totalCoaches; ?></h3>
                        <p class="text-muted mb-0">Peer Coaches</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-tree fs-1 text-success"></i>
                        <h3 class="mt-2"><?php echo $totalOfficers; ?></h3>
                        <p class="text-muted mb-0">Environmental Officers</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-center border-warning">
                    <div class="card-body">
                        <i class="bi bi-bell fs-1 text-warning"></i>
                        <h3 class="mt-2"><?php echo $pendingRequests; ?></h3>
                        <p class="text-muted mb-0">Pending Requests</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <h4 class="mb-3">Quick Actions</h4>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <a href="role-requests.php" class="text-decoration-none">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-envelope-exclamation fs-2 text-warning"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="card-title mb-1">Role Requests</h5>
                                    <p class="card-text text-muted small mb-0">
                                        Review upgrade requests
                                        <?php if ($pendingRequests > 0): ?>
                                            <span class="badge bg-warning text-dark"><?php echo $pendingRequests; ?> pending</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <a href="users.php" class="text-decoration-none">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-people fs-2 text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="card-title mb-1">Manage Users</h5>
                                    <p class="card-text text-muted small mb-0">View and edit all users</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <a href="coaches.php" class="text-decoration-none">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-person-badge fs-2 text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="card-title mb-1">Manage Coaches</h5>
                                    <p class="card-text text-muted small mb-0">View coach activities</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <a href="settings.php" class="text-decoration-none">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-gear fs-2 text-secondary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="card-title mb-1">System Settings</h5>
                                    <p class="card-text text-muted small mb-0">Configure system options</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <a href="analytics.php" class="text-decoration-none">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-graph-up fs-2 text-info"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="card-title mb-1">Analytics</h5>
                                    <p class="card-text text-muted small mb-0">View system analytics</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    </main>
    
    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-2px);
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>
