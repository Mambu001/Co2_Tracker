<?php
require_once '../config/config.php';
requireLogin();
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $requestId = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $adminNotes = sanitize($_POST['admin_notes'] ?? '');
    
    if ($action === 'approve') {
        // Get request details
        $stmt = $conn->prepare("SELECT user_id, requested_role FROM role_upgrade_requests WHERE request_id = ?");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();
        
        if ($request) {
            // Update user role
            $stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
            $stmt->execute([$request['requested_role'], $request['user_id']]);
            
            // Update request status
            $stmt = $conn->prepare("UPDATE role_upgrade_requests SET status = 'approved', reviewed_by = ?, reviewed_at = NOW(), admin_notes = ? WHERE request_id = ?");
            $stmt->execute([$_SESSION['user_id'], $adminNotes, $requestId]);
            
            setFlash('Request approved and user role updated!', 'success');
        }
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE role_upgrade_requests SET status = 'rejected', reviewed_by = ?, reviewed_at = NOW(), admin_notes = ? WHERE request_id = ?");
        $stmt->execute([$_SESSION['user_id'], $adminNotes, $requestId]);
        
        setFlash('Request rejected.', 'info');
    }
    
    header('Location: role-requests.php');
    exit();
}

// Get all requests
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'pending';
$stmt = $conn->prepare("
    SELECT r.*, u.username, u.full_name, u.email, u.role AS user_role,
           a.username AS reviewer_username
    FROM role_upgrade_requests r
    JOIN users u ON r.user_id = u.user_id
    LEFT JOIN users a ON r.reviewed_by = a.user_id
    WHERE r.status = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$filter]);
$requests = $stmt->fetchAll();

// Get counts
$stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM role_upgrade_requests GROUP BY status");
$stmt->execute();
$counts = [];
while ($row = $stmt->fetch()) {
    $counts[$row['status']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Upgrade Requests - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <h2 class="mb-4">Role Upgrade Requests</h2>
        
        <?php displayFlash(); ?>
        
        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'pending' ? 'active' : ''; ?>" href="?filter=pending">
                    Pending <?php echo isset($counts['pending']) ? '(' . $counts['pending'] . ')' : ''; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'approved' ? 'active' : ''; ?>" href="?filter=approved">
                    Approved <?php echo isset($counts['approved']) ? '(' . $counts['approved'] . ')' : ''; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'rejected' ? 'active' : ''; ?>" href="?filter=rejected">
                    Rejected <?php echo isset($counts['rejected']) ? '(' . $counts['rejected'] . ')' : ''; ?>
                </a>
            </li>
        </ul>
        
        <?php if (count($requests) === 0): ?>
            <div class="alert alert-info">
                No <?php echo $filter; ?> requests found.
            </div>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="mb-0">
                                    <?php echo $request['full_name']; ?> (@<?php echo $request['username']; ?>)
                                </h5>
                                <small class="text-muted">
                                    Current Role: <?php echo getRoleBadge($request['user_role']); ?>
                                    → Requested: <?php echo getRoleBadge($request['requested_role']); ?>
                                </small>
                            </div>
                            <div class="col-auto">
                                <?php if ($request['status'] === 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php elseif ($request['status'] === 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p><strong>Email:</strong> <?php echo $request['email']; ?></p>
                                <p><strong>Submitted:</strong> <?php echo date('M d, Y g:i A', strtotime($request['created_at'])); ?></p>
                                <p><strong>Reason:</strong></p>
                                <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($request['reason'])); ?></p>
                                
                                <?php if ($request['status'] !== 'pending'): ?>
                                    <hr>
                                    <p><strong>Reviewed by:</strong> <?php echo $request['reviewer_username'] ?? 'Unknown'; ?></p>
                                    <p><strong>Reviewed at:</strong> <?php echo date('M d, Y g:i A', strtotime($request['reviewed_at'])); ?></p>
                                    <?php if ($request['admin_notes']): ?>
                                        <p><strong>Admin Notes:</strong></p>
                                        <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($request['admin_notes'])); ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($request['status'] === 'pending'): ?>
                                <div class="col-md-4">
                                    <form method="POST" class="mb-3">
                                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Admin Notes (Optional)</label>
                                            <textarea name="admin_notes" class="form-control" rows="4" 
                                                      placeholder="Add notes about this decision..."></textarea>
                                        </div>
                                        <button type="submit" name="action" value="approve" class="btn btn-success w-100 mb-2"
                                                onclick="return confirm('Approve this request?')">
                                            ✓ Approve
                                        </button>
                                        <button type="submit" name="action" value="reject" class="btn btn-danger w-100"
                                                onclick="return confirm('Reject this request?')">
                                            ✗ Reject
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>