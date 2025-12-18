<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $originalMessageId = intval($_POST['original_message_id']);
    $replyMessage = sanitize($_POST['reply_message']);
    $coachId = intval($_POST['coach_id']);
    
    if (!empty($replyMessage)) {
        $stmt = $conn->prepare("INSERT INTO user_message_replies (original_message_id, user_id, coach_id, reply_message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$originalMessageId, $userId, $coachId, $replyMessage])) {
            setFlash('success', 'Reply sent successfully!');
        } else {
            setFlash('danger', 'Failed to send reply. Please try again.');
        }
    } else {
        setFlash('danger', 'Reply message cannot be empty.');
    }
    header('Location: messages.php');
    exit;
}

// Mark message as read if viewing specific message
if (isset($_GET['mark_read']) && isset($_GET['message_id'])) {
    $messageId = intval($_GET['message_id']);
    $stmt = $conn->prepare("UPDATE coach_messages SET is_read = 1 WHERE message_id = ? AND user_id = ?");
    $stmt->execute([$messageId, $userId]);
    header('Location: messages.php');
    exit();
}

// Get all messages for this user with reply counts
$stmt = $conn->prepare("
    SELECT cm.*, u.full_name as coach_name, u.username as coach_username,
           (SELECT COUNT(*) FROM user_message_replies WHERE original_message_id = cm.message_id) as reply_count
    FROM coach_messages cm
    JOIN users u ON cm.coach_id = u.user_id
    WHERE cm.user_id = ?
    ORDER BY cm.created_at DESC
");
$stmt->execute([$userId]);
$messages = $stmt->fetchAll();

// Get unread count
$stmt = $conn->prepare("SELECT COUNT(*) as unread FROM coach_messages WHERE user_id = ? AND is_read = 0");
$stmt->execute([$userId]);
$unreadCount = $stmt->fetch()['unread'];

// Get coach info
$stmt = $conn->prepare("
    SELECT u.full_name, u.email, u.username
    FROM users u
    WHERE u.user_id = (SELECT assigned_coach_id FROM users WHERE user_id = ?)
");
$stmt->execute([$userId]);
$coachInfo = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Messages - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">📬 Messages</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($coachInfo): ?>
                            <p class="mb-2"><strong>Your Coach:</strong></p>
                            <p class="mb-1"><?php echo $coachInfo['full_name']; ?></p>
                            <p class="small text-muted mb-3">@<?php echo $coachInfo['username']; ?></p>
                            <hr>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Total Messages</span>
                            <span class="badge bg-primary"><?php echo count($messages); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span>Unread</span>
                            <span class="badge bg-warning"><?php echo $unreadCount; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Messages from Your Coach</h4>
                    </div>
                    <div class="card-body">
                        <?php if (count($messages) === 0): ?>
                            <div class="empty-state">
                                <div class="text-center py-5">
                                    <i>📭</i>
                                    <h5 class="mt-3">No messages yet</h5>
                                    <p class="text-muted">Your coach hasn't sent you any messages.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($messages as $msg): ?>
                                    <div class="list-group-item <?php echo !$msg['is_read'] ? 'border-start border-warning border-3' : ''; ?>">
                                        <div class="d-flex w-100 justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center mb-2">
                                                    <h6 class="mb-0 me-2">
                                                        <?php echo $msg['coach_name']; ?>
                                                    </h6>
                                                    <?php if ($msg['message_type'] === 'encouragement'): ?>
                                                        <span class="badge bg-success">💪 Encouragement</span>
                                                    <?php elseif ($msg['message_type'] === 'suggestion'): ?>
                                                        <span class="badge bg-info">💡 Suggestion</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">💬 Message</span>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (!$msg['is_read']): ?>
                                                        <span class="badge bg-warning ms-2">New</span>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <p class="mb-2"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                                
                                                <small class="text-muted">
                                                    📅 <?php echo date('M d, Y g:i A', strtotime($msg['created_at'])); ?>
                                                </small>
                                                
                                                <?php if ($msg['reply_count'] > 0): ?>
                                                    <span class="badge bg-info ms-2"><?php echo $msg['reply_count']; ?> <?php echo $msg['reply_count'] == 1 ? 'Reply' : 'Replies'; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="ms-3">
                                                <?php if (!$msg['is_read']): ?>
                                                    <a href="?mark_read=1&message_id=<?php echo $msg['message_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary mb-2">
                                                        Mark as Read
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <button type="button" class="btn btn-sm btn-success" 
                                                        data-bs-toggle="collapse" 
                                                        data-bs-target="#reply-<?php echo $msg['message_id']; ?>">
                                                    <i class="bi bi-reply"></i> Reply
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Reply Form -->
                                        <div class="collapse mt-3" id="reply-<?php echo $msg['message_id']; ?>">
                                            <form method="POST" class="border-top pt-3">
                                                <input type="hidden" name="original_message_id" value="<?php echo $msg['message_id']; ?>">
                                                <input type="hidden" name="coach_id" value="<?php echo $msg['coach_id']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Your Reply:</label>
                                                    <textarea name="reply_message" class="form-control" rows="3" 
                                                              placeholder="Type your reply to <?php echo $msg['coach_name']; ?>..." required></textarea>
                                                </div>
                                                
                                                <div class="d-flex gap-2">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="bi bi-send"></i> Send Reply
                                                    </button>
                                                    <button type="button" class="btn btn-secondary" 
                                                            data-bs-toggle="collapse" 
                                                            data-bs-target="#reply-<?php echo $msg['message_id']; ?>">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                            
                                            <?php
                                            // Get replies for this message
                                            $replyStmt = $conn->prepare("SELECT * FROM user_message_replies WHERE original_message_id = ? ORDER BY created_at ASC");
                                            $replyStmt->execute([$msg['message_id']]);
                                            $replies = $replyStmt->fetchAll();
                                            
                                            if (count($replies) > 0):
                                            ?>
                                                <div class="mt-3 border-top pt-3">
                                                    <h6 class="fw-bold">Previous Replies:</h6>
                                                    <?php foreach ($replies as $reply): ?>
                                                        <div class="bg-light p-2 rounded mb-2">
                                                            <small class="text-muted">You replied on <?php echo date('M d, Y g:i A', strtotime($reply['created_at'])); ?>:</small>
                                                            <p class="mb-0 mt-1"><?php echo nl2br(htmlspecialchars($reply['reply_message'])); ?></p>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>