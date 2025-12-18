<?php
require_once '../config/config.php';
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Handle coach assignment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'assign_users') {
        $coachId = intval($_POST['coach_id']);
        $userIds = $_POST['user_ids'] ?? [];
        
        // First, unassign all users from this coach
        $stmt = $conn->prepare("UPDATE users SET assigned_coach_id = NULL WHERE assigned_coach_id = ?");
        $stmt->execute([$coachId]);
        
        // Then assign selected users
        if (!empty($userIds)) {
            $placeholders = str_repeat('?,', count($userIds) - 1) . '?';
            $stmt = $conn->prepare("UPDATE users SET assigned_coach_id = ? WHERE user_id IN ($placeholders)");
            $stmt->execute(array_merge([$coachId], $userIds));
        }
        
        setFlash('User assignments updated successfully!', 'success');
        header('Location: coaches.php');
        exit();
    }
}

// Get all coaches with their assigned user counts
$stmt = $conn->prepare("
    SELECT u.user_id, u.full_name, u.email, u.username, u.status,
           COUNT(DISTINCT assigned.user_id) as assigned_count
    FROM users u
    LEFT JOIN users assigned ON u.user_id = assigned.assigned_coach_id
    WHERE u.role = 'peer_coach'
    GROUP BY u.user_id
    ORDER BY u.full_name
");
$stmt->execute();
$coaches = $stmt->fetchAll();

// Get coach details if viewing
$viewCoachId = isset($_GET['coach_id']) ? intval($_GET['coach_id']) : null;
$coachDetails = null;
$assignedUsers = [];
$availableUsers = [];

if ($viewCoachId) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ? AND role = 'peer_coach'");
    $stmt->execute([$viewCoachId]);
    $coachDetails = $stmt->fetch();
    
    if ($coachDetails) {
        // Get assigned users
        $stmt = $conn->prepare("SELECT user_id, full_name, username, email FROM users 
                               WHERE assigned_coach_id = ? AND status = 'active'");
        $stmt->execute([$viewCoachId]);
        $assignedUsers = $stmt->fetchAll();
        
        // Get available users (not assigned to any coach or assigned to this coach)
        $stmt = $conn->prepare("SELECT user_id, full_name, username, email FROM users 
                               WHERE role = 'user' AND status = 'active' 
                               AND (assigned_coach_id IS NULL OR assigned_coach_id = ?)
                               ORDER BY full_name");
        $stmt->execute([$viewCoachId]);
        $availableUsers = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coaches - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row mb-4">
            <div class="col">
                <h2>Manage Peer Coaches</h2>
                <p class="text-muted">Assign users to peer coaches</p>
            </div>
        </div>
        
        <?php if (!$viewCoachId): ?>
            <!-- Coaches List -->
            <div class="row">
                <?php if (count($coaches) > 0): ?>
                    <?php foreach ($coaches as $coach): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $coach['full_name']; ?></h5>
                                    <p class="text-muted small">@<?php echo $coach['username']; ?></p>
                                    <p class="small mb-2"><?php echo $coach['email']; ?></p>
                                    
                                    <hr>
                                    
                                    <div class="mb-3">
                                        <strong>Status:</strong> 
                                        <span class="badge bg-<?php echo $coach['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($coach['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Assigned Users:</strong> <?php echo $coach['assigned_count']; ?>
                                    </div>
                                    
                                    <a href="?coach_id=<?php echo $coach['user_id']; ?>" class="btn btn-primary w-100">
                                        Manage Assignments
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            <p class="mb-0">No peer coaches found. Create users with "Peer Coach" role in the <a href="users.php">User Management</a> page.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Coach Assignment View -->
            <?php if ($coachDetails): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="coaches.php">Coaches</a></li>
                        <li class="breadcrumb-item active"><?php echo $coachDetails['full_name']; ?></li>
                    </ol>
                </nav>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5><?php echo $coachDetails['full_name']; ?></h5>
                                <p class="text-muted">@<?php echo $coachDetails['username']; ?></p>
                                <p class="small"><?php echo $coachDetails['email']; ?></p>
                                <hr>
                                <p><strong>Currently Assigned:</strong> <?php echo count($assignedUsers); ?> users</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Assign Users to Coach</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="assign_users">
                                    <input type="hidden" name="coach_id" value="<?php echo $viewCoachId; ?>">
                                    
                                    <p class="text-muted">Select users to assign to this coach:</p>
                                    
                                    <?php if (count($availableUsers) > 0): ?>
                                        <div class="list-group mb-3" style="max-height: 400px; overflow-y: auto;">
                                            <?php foreach ($availableUsers as $user): ?>
                                                <?php $isAssigned = in_array($user['user_id'], array_column($assignedUsers, 'user_id')); ?>
                                                <label class="list-group-item">
                                                    <input class="form-check-input me-2" type="checkbox" 
                                                           name="user_ids[]" value="<?php echo $user['user_id']; ?>"
                                                           <?php echo $isAssigned ? 'checked' : ''; ?>>
                                                    <strong><?php echo $user['full_name']; ?></strong>
                                                    <span class="text-muted">(@<?php echo $user['username']; ?>)</span>
                                                    <br>
                                                    <small class="text-muted"><?php echo $user['email']; ?></small>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-success">Update Assignments</button>
                                        <a href="coaches.php" class="btn btn-secondary">Cancel</a>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <p class="mb-0">No available users to assign. All active regular users are already assigned to coaches.</p>
                                        </div>
                                        <a href="coaches.php" class="btn btn-primary">← Back to Coaches</a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    <p class="mb-0">Coach not found.</p>
                </div>
                <a href="coaches.php" class="btn btn-primary">← Back to Coaches</a>
            <?php endif; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>