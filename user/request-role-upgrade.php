<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];
$currentRole = $_SESSION['role'];

// Get pre-selected role from URL parameter
$preSelectedRole = isset($_GET['role']) ? sanitize($_GET['role']) : '';

// Check if user already has pending request
$stmt = $conn->prepare("SELECT * FROM role_upgrade_requests WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$userId]);
$pendingRequest = $stmt->fetch();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$pendingRequest) {
    $requestedRole = sanitize($_POST['requested_role']);
    $reason = sanitize($_POST['reason']);
    
    if (empty($requestedRole) || empty($reason)) {
        setFlash('Please fill in all fields.', 'danger');
    } elseif (!in_array($requestedRole, ['peer_coach', 'environmental_officer'])) {
        setFlash('Invalid role selected.', 'danger');
    } elseif ($currentRole === $requestedRole) {
        setFlash('You already have this role.', 'warning');
    } else {
        $stmt = $conn->prepare("INSERT INTO role_upgrade_requests (user_id, requested_role, reason) VALUES (?, ?, ?)");
        if ($stmt->execute([$userId, $requestedRole, $reason])) {
            setFlash('Your request has been submitted! An administrator will review it shortly.', 'success');
            redirect('user/request-role-upgrade.php');
        } else {
            setFlash('Failed to submit request. Please try again.', 'danger');
        }
    }
}

// Get user's previous requests
$stmt = $conn->prepare("SELECT * FROM role_upgrade_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$previousRequests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Role Upgrade - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Request Role Upgrade</h4>
                    </div>
                    <div class="card-body">
                        <?php displayFlash(); ?>
                        
                        <p class="text-muted mb-4">
                            Current Role: <strong><?php echo getRoleBadge($currentRole); ?></strong>
                        </p>
                        
                        <?php if ($pendingRequest): ?>
                            <div class="alert alert-info">
                                <h5>✓ You have a pending request</h5>
                                <p class="mb-1"><strong>Requested Role:</strong> <?php echo ucwords(str_replace('_', ' ', $pendingRequest['requested_role'])); ?></p>
                                <p class="mb-1"><strong>Submitted:</strong> <?php echo date('M d, Y', strtotime($pendingRequest['created_at'])); ?></p>
                                <p class="mb-0"><strong>Status:</strong> Pending Review</p>
                            </div>
                        <?php else: ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Role I Want to Apply For</label>
                                    <select name="requested_role" class="form-select" required>
                                        <option value="">Select a role...</option>
                                        <?php if ($currentRole !== 'peer_coach'): ?>
                                            <option value="peer_coach" <?php echo $preSelectedRole === 'peer_coach' ? 'selected' : ''; ?>>Peer Coach</option>
                                        <?php endif; ?>
                                        <?php if ($currentRole !== 'environmental_officer'): ?>
                                            <option value="environmental_officer" <?php echo $preSelectedRole === 'environmental_officer' ? 'selected' : ''; ?>>Environmental Officer/Educator</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Why do you want this role?</label>
                                    <textarea name="reason" class="form-control" rows="6" required 
                                              placeholder="Please tell us about your background, experience, and why you'd like to take on this role..."></textarea>
                                    <small class="text-muted">
                                        <?php if ($preSelectedRole === 'environmental_officer'): ?>
                                            For Environmental Officer role: Include your educational background, environmental experience, certifications, and how you plan to create educational content.
                                        <?php elseif ($preSelectedRole === 'peer_coach'): ?>
                                            For Peer Coach role: Include your experience with mentoring, motivation techniques, and how you plan to support other users.
                                        <?php else: ?>
                                            Include relevant experience, qualifications, and how you plan to contribute to the community.
                                        <?php endif; ?>
                                    </small>
                                </div>
                                
                                <button type="submit" class="btn btn-success">
                                    📝 Submit Request
                                </button>
                                <a href="../dashboard.php" class="btn btn-secondary">Cancel</a>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Peer Coach</h5>
                    </div>
                    <div class="card-body">
                        <p>As a Peer Coach, you will:</p>
                        <ul class="small">
                            <li>View assigned users' footprint summaries</li>
                            <li>Send encouragement messages and suggestions</li>
                            <li>Monitor user improvements and progress trends</li>
                            <li>Recommend lifestyle changes and helpful tips</li>
                            <li>Support users to maintain consistency in logging activities</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Environmental Officer</h5>
                    </div>
                    <div class="card-body">
                        <p>As an Environmental Officer, you will:</p>
                        <ul class="small">
                            <li>Manage educational content (add, edit, delete articles/tips)</li>
                            <li>Maintain emission factor values for carbon calculations</li>
                            <li>Review or approve flagged user logs</li>
                            <li>Oversee environmental data accuracy</li>
                            <li>Access system-wide analytics for environmental reporting</li>
                        </ul>
                        <p class="small text-muted mb-0">
                            <strong>Note:</strong> This role requires environmental expertise or relevant qualifications.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (count($previousRequests) > 0): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Request History</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Requested Role</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Admin Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($previousRequests as $req): ?>
                                            <tr>
                                                <td><?php echo ucwords(str_replace('_', ' ', $req['requested_role'])); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($req['created_at'])); ?></td>
                                                <td>
                                                    <?php if ($req['status'] === 'pending'): ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php elseif ($req['status'] === 'approved'): ?>
                                                        <span class="badge bg-success">Approved</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Rejected</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $req['admin_notes'] ?: '-'; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>