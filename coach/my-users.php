<?php
require_once '../config/config.php';
requireRole('peer_coach');

$db = new Database();
$conn = $db->getConnection();
$coachId = $_SESSION['user_id'];

// Handle send message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'send_message') {
    $userId = intval($_POST['user_id']);
    $message = sanitize($_POST['message']);
    $messageType = sanitize($_POST['message_type']);
    
    $stmt = $conn->prepare("INSERT INTO coach_messages (coach_id, user_id, message, message_type) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$coachId, $userId, $message, $messageType])) {
        setFlash('Message sent successfully!', 'success');
    } else {
        setFlash('Failed to send message.', 'danger');
    }
    header('Location: my-users.php');
    exit();
}

// Handle mark reply as read
if (isset($_GET['mark_reply_read']) && isset($_GET['reply_id'])) {
    $replyId = intval($_GET['reply_id']);
    $stmt = $conn->prepare("UPDATE user_message_replies SET is_read = 1 WHERE reply_id = ? AND coach_id = ?");
    $stmt->execute([$replyId, $coachId]);
    header('Location: my-users.php?user_id=' . ($_GET['user_id'] ?? ''));
    exit();
}

// Get unread replies count
$stmt = $conn->prepare("
    SELECT COUNT(*) as unread_replies 
    FROM user_message_replies 
    WHERE coach_id = ? AND is_read = 0
");
$stmt->execute([$coachId]);
$unreadReplies = $stmt->fetch()['unread_replies'];

// Get assigned users
$stmt = $conn->prepare("
    SELECT u.*, 
           COUNT(DISTINCT al.log_id) as total_activities,
           COALESCE(SUM(al.carbon_emission), 0) as total_emissions,
           COALESCE(SUM(CASE WHEN al.activity_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
                        THEN al.carbon_emission ELSE 0 END), 0) as week_emissions
    FROM users u
    LEFT JOIN activity_logs al ON u.user_id = al.user_id
    WHERE u.assigned_coach_id = ? AND u.status = 'active'
    GROUP BY u.user_id
    ORDER BY u.full_name
");
$stmt->execute([$coachId]);
$assignedUsers = $stmt->fetchAll();

// Get user details if viewing specific user
$viewUserId = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
$userDetails = null;
$userActivities = [];
$userAnalytics = [];

if ($viewUserId) {
    // Verify this user is assigned to this coach
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ? AND assigned_coach_id = ?");
    $stmt->execute([$viewUserId, $coachId]);
    $userDetails = $stmt->fetch();
    
    if ($userDetails) {
        // Get recent activities
        $stmt = $conn->prepare("
            SELECT * FROM activity_logs 
            WHERE user_id = ? 
            ORDER BY activity_date DESC, created_at DESC 
            LIMIT 10
        ");
        $stmt->execute([$viewUserId]);
        $userActivities = $stmt->fetchAll();
        
        // Get analytics by category for last 30 days
        $stmt = $conn->prepare("
            SELECT category, SUM(carbon_emission) as total
            FROM activity_logs
            WHERE user_id = ? AND activity_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY category
        ");
        $stmt->execute([$viewUserId]);
        $userAnalytics = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Users - <?php echo SITE_NAME; ?></title>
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
                <h2>My Assigned Users</h2>
                <p class="text-muted">Support and monitor your users' carbon footprint journey</p>
            </div>
        </div>
        
        <?php if (!$viewUserId): ?>
            <!-- Users List -->
            <div class="row">
                <?php if (count($assignedUsers) > 0): ?>
                    <?php foreach ($assignedUsers as $user): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $user['full_name']; ?></h5>
                                    <p class="text-muted small">@<?php echo $user['username']; ?></p>
                                    
                                    <hr>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">Total Activities:</small>
                                        <strong class="float-end"><?php echo $user['total_activities']; ?></strong>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">Total Emissions:</small>
                                        <strong class="float-end"><?php echo formatNumber($user['total_emissions']); ?> kg</strong>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">This Week:</small>
                                        <strong class="float-end"><?php echo formatNumber($user['week_emissions']); ?> kg</strong>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="?user_id=<?php echo $user['user_id']; ?>" class="btn btn-primary btn-sm">
                                            View Details
                                        </a>
                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" 
                                                data-bs-target="#messageModal" 
                                                onclick="setMessageUser(<?php echo $user['user_id']; ?>, '<?php echo $user['full_name']; ?>')">
                                            Send Message
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            <p class="mb-0">You don't have any assigned users yet. Contact an administrator to get assigned users.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- User Details View -->
            <?php if ($userDetails): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="my-users.php">My Users</a></li>
                        <li class="breadcrumb-item active"><?php echo $userDetails['full_name']; ?></li>
                    </ol>
                </nav>
                
                <div class="row">
                    <div class="col-md-4">
                        <!-- User Info Card -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5><?php echo $userDetails['full_name']; ?></h5>
                                <p class="text-muted">@<?php echo $userDetails['username']; ?></p>
                                
                                <hr>
                                
                                <p><strong>Member Since:</strong><br>
                                   <?php echo formatDate($userDetails['created_at']); ?></p>
                                
                                <button class="btn btn-success w-100" data-bs-toggle="modal" 
                                        data-bs-target="#messageModal"
                                        onclick="setMessageUser(<?php echo $userDetails['user_id']; ?>, '<?php echo $userDetails['full_name']; ?>')">
                                    📨 Send Message
                                </button>
                            </div>
                        </div>
                        
                        <!-- Category Breakdown -->
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Last 30 Days by Category</h6>
                            </div>
                            <div class="card-body">
                                <?php foreach ($userAnalytics as $cat): ?>
                                    <div class="mb-2">
                                        <span><?php echo getCategoryIcon($cat['category']); ?> 
                                              <?php echo ucfirst($cat['category']); ?></span>
                                        <strong class="float-end"><?php echo formatNumber($cat['total']); ?> kg</strong>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php if (count($userAnalytics) == 0): ?>
                                    <p class="text-muted mb-0">No activities in the last 30 days.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <!-- Recent Activities -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Activities</h5>
                            </div>
                            <div class="card-body">
                                <?php if (count($userActivities) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Category</th>
                                                    <th>Activity</th>
                                                    <th>Emissions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($userActivities as $activity): ?>
                                                    <tr>
                                                        <td><?php echo formatDate($activity['activity_date']); ?></td>
                                                        <td>
                                                            <?php echo getCategoryIcon($activity['category']); ?>
                                                            <?php echo ucfirst($activity['category']); ?>
                                                        </td>
                                                        <td><?php echo $activity['activity_type']; ?></td>
                                                        <td><?php echo formatNumber($activity['carbon_emission']); ?> kg</td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No activities logged yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- User Replies -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    User Replies to Messages
                                    <?php if ($unreadReplies > 0): ?>
                                        <span class="badge bg-success"><?php echo $unreadReplies; ?> Unread</span>
                                    <?php endif; ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php
                                // Get all replies from this user
                                $stmt = $conn->prepare("
                                    SELECT r.*, cm.message_type, cm.message as original_message
                                    FROM user_message_replies r
                                    JOIN coach_messages cm ON r.original_message_id = cm.message_id
                                    WHERE r.user_id = ? AND r.coach_id = ?
                                    ORDER BY r.created_at DESC
                                ");
                                $stmt->execute([$viewUserId, $coachId]);
                                $userReplies = $stmt->fetchAll();
                                ?>
                                
                                <?php if (count($userReplies) > 0): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($userReplies as $reply): ?>
                                            <div class="list-group-item <?php echo !$reply['is_read'] ? 'bg-light' : ''; ?>">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">
                                                            Reply to <?php echo ucfirst($reply['message_type']); ?> Message
                                                            <?php if (!$reply['is_read']): ?>
                                                                <span class="badge bg-success">New</span>
                                                            <?php endif; ?>
                                                        </h6>
                                                        <p class="mb-2"><?php echo nl2br(htmlspecialchars($reply['reply_message'])); ?></p>
                                                        <small class="text-muted">
                                                            <i class="bi bi-clock"></i> <?php echo formatDate($reply['created_at']); ?>
                                                        </small>
                                                        
                                                        <!-- Show original message -->
                                                        <div class="mt-2 p-2 bg-white border-start border-3 border-primary">
                                                            <small class="text-muted">Your original message:</small>
                                                            <p class="mb-0 small"><?php echo nl2br(htmlspecialchars(substr($reply['original_message'], 0, 200))); ?><?php echo strlen($reply['original_message']) > 200 ? '...' : ''; ?></p>
                                                        </div>
                                                    </div>
                                                    
                                                    <?php if (!$reply['is_read']): ?>
                                                        <a href="?user_id=<?php echo $viewUserId; ?>&mark_reply_read=1&reply_id=<?php echo $reply['reply_id']; ?>" 
                                                           class="btn btn-sm btn-outline-success ms-3">
                                                            <i class="bi bi-check2"></i> Mark as Read
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No replies from this user yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    <p class="mb-0">User not found or not assigned to you.</p>
                </div>
                <a href="my-users.php" class="btn btn-primary">← Back to My Users</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- Send Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Send Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="send_message">
                        <input type="hidden" name="user_id" id="message_user_id">
                        
                        <div class="mb-3">
                            <label class="form-label">To: <strong id="message_user_name"></strong></label>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message_type" class="form-label">Message Type</label>
                            <select class="form-select" id="message_type" name="message_type" required>
                                <option value="encouragement">Encouragement</option>
                                <option value="suggestion">Suggestion</option>
                                <option value="general">General</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setMessageUser(userId, userName) {
            document.getElementById('message_user_id').value = userId;
            document.getElementById('message_user_name').textContent = userName;
        }
    </script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>