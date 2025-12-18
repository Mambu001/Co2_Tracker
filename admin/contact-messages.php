<?php
require_once '../config/config.php';
requireLogin();
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Handle status updates and new actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $messageId = (int)$_POST['message_id'];
    $action = $_POST['action'];
    
    if ($action === 'mark_read') {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE message_id = ?");
        $stmt->execute([$messageId]);
        setFlash('Message marked as read.', 'success');
    } elseif ($action === 'mark_responded') {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'responded' WHERE message_id = ?");
        $stmt->execute([$messageId]);
        setFlash('Message marked as responded.', 'success');
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE message_id = ?");
        $stmt->execute([$messageId]);
        setFlash('Message deleted.', 'info');
    } elseif ($action === 'create_user') {
        // Get message details
        $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE message_id = ?");
        $stmt->execute([$messageId]);
        $message = $stmt->fetch();
        
        if ($message && !$message['user_id']) {
            // Generate username from name
            $username = strtolower(str_replace(' ', '', $message['name']));
            $baseUsername = $username;
            $counter = 1;
            
            // Check if username exists and make it unique
            do {
                $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->fetch()) {
                    $username = $baseUsername . $counter;
                    $counter++;
                } else {
                    break;
                }
            } while (true);
            
            // Generate temporary password
            $tempPassword = 'temp' . rand(1000, 9999);
            $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
            
            // Create user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'user')");
            if ($stmt->execute([$username, $message['email'], $hashedPassword, $message['name']])) {
                $newUserId = $conn->lastInsertId();
                
                // Update contact message with user_id
                $stmt = $conn->prepare("UPDATE contact_messages SET user_id = ? WHERE message_id = ?");
                $stmt->execute([$newUserId, $messageId]);
                
                setFlash("User created successfully! Username: {$username}, Temporary password: {$tempPassword}", 'success');
            } else {
                setFlash('Failed to create user.', 'danger');
            }
        } else {
            setFlash('Cannot create user - message not found or user already exists.', 'warning');
        }
    } elseif ($action === 'create_role_request') {
        // Get message details
        $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE message_id = ?");
        $stmt->execute([$messageId]);
        $message = $stmt->fetch();
        
        if ($message && $message['user_id']) {
            $requestedRole = $_POST['requested_role'];
            $reason = "Role request created from contact message: " . $message['subject'] . "\n\nOriginal message: " . $message['message'];
            
            // Check if user already has this role
            $stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
            $stmt->execute([$message['user_id']]);
            $currentRole = $stmt->fetch()['role'];
            
            if ($currentRole === $requestedRole) {
                setFlash('User already has this role.', 'warning');
            } else {
                // Check for existing pending request
                $stmt = $conn->prepare("SELECT request_id FROM role_upgrade_requests WHERE user_id = ? AND requested_role = ? AND status = 'pending'");
                $stmt->execute([$message['user_id'], $requestedRole]);
                
                if ($stmt->fetch()) {
                    setFlash('User already has a pending request for this role.', 'warning');
                } else {
                    // Create role request
                    $stmt = $conn->prepare("INSERT INTO role_upgrade_requests (user_id, requested_role, reason) VALUES (?, ?, ?)");
                    if ($stmt->execute([$message['user_id'], $requestedRole, $reason])) {
                        setFlash('Role request created successfully!', 'success');
                    } else {
                        setFlash('Failed to create role request.', 'danger');
                    }
                }
            }
        } else {
            setFlash('Cannot create role request - user not found. Create user first.', 'warning');
        }
    }
    
    header('Location: contact-messages.php');
    exit();
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$whereClause = '';
$params = [];

if ($filter !== 'all') {
    $whereClause = 'WHERE status = ?';
    $params[] = $filter;
}

// Get messages
$stmt = $conn->prepare("
    SELECT cm.*, u.username, u.full_name as user_full_name
    FROM contact_messages cm
    LEFT JOIN users u ON cm.user_id = u.user_id
    $whereClause
    ORDER BY cm.created_at DESC
");
$stmt->execute($params);
$messages = $stmt->fetchAll();

// Get counts
$stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM contact_messages GROUP BY status");
$stmt->execute();
$counts = ['new' => 0, 'read' => 0, 'responded' => 0];
while ($row = $stmt->fetch()) {
    $counts[$row['status']] = $row['count'];
}
$counts['all'] = array_sum($counts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row mb-4">
            <div class="col">
                <h2>Contact Messages</h2>
                <p class="text-muted">Manage messages from users and visitors</p>
                
                <div class="alert alert-info">
                    <h6 class="alert-heading">💡 New Features Available:</h6>
                    <ul class="mb-0 small">
                        <li><strong>Create User:</strong> Convert visitor messages into user accounts with temporary passwords</li>
                        <li><strong>Create Role Request:</strong> Convert messages from registered users into formal role upgrade requests</li>
                        <li><strong>Workflow:</strong> For visitors requesting roles → Create User first, then Create Role Request</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'all' ? 'active' : ''; ?>" href="?filter=all">
                    All Messages <span class="badge bg-secondary"><?php echo $counts['all']; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'new' ? 'active' : ''; ?>" href="?filter=new">
                    New <span class="badge bg-danger"><?php echo $counts['new']; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'read' ? 'active' : ''; ?>" href="?filter=read">
                    Read <span class="badge bg-warning"><?php echo $counts['read']; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter === 'responded' ? 'active' : ''; ?>" href="?filter=responded">
                    Responded <span class="badge bg-success"><?php echo $counts['responded']; ?></span>
                </a>
            </li>
        </ul>
        
        <!-- Messages List -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($messages)): ?>
                    <div class="text-center py-5">
                        <h5 class="text-muted">No messages found</h5>
                        <p class="text-muted">There are no contact messages to display.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 12%;">Date</th>
                                    <th style="width: 20%;">From</th>
                                    <th style="width: 25%;">Subject</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 13%;">User Type</th>
                                    <th style="width: 20%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $message): ?>
                                    <tr class="<?php echo $message['status'] === 'new' ? 'table-warning' : ''; ?>">
                                        <td><?php echo formatDate($message['created_at'], 'M d, Y H:i'); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($message['name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($message['email']); ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($message['subject']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?php echo substr(htmlspecialchars($message['message']), 0, 100); ?>
                                                <?php if (strlen($message['message']) > 100): ?>...<?php endif; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'new' => 'bg-danger',
                                'read' => 'bg-warning',
                                'responded' => 'bg-success'
                                            ];
                                            ?>
                                            <span class="badge <?php echo $statusClass[$message['status']]; ?>">
                                                <?php echo ucfirst($message['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($message['user_id']): ?>
                                                <span class="badge bg-primary">Registered User</span><br>
                                                <small class="text-muted">@<?php echo $message['username']; ?></small>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Visitor</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm" style="min-width: 120px;">
                                                <button class="btn btn-outline-primary btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $message['message_id']; ?>">
                                                    👁️ View
                                                </button>
                                                
                                                <?php if (!$message['user_id']): ?>
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Create a new user account for this person?');">
                                                        <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                                        <input type="hidden" name="action" value="create_user">
                                                        <button type="submit" class="btn btn-outline-info btn-sm mb-1">👤 Create User</button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($message['user_id']): ?>
                                                    <button class="btn btn-outline-success btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#roleRequestModal<?php echo $message['message_id']; ?>">
                                                        🎯 Create Role Request
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <div class="btn-group btn-group-sm">
                                                    <?php if ($message['status'] === 'new'): ?>
                                                        <form method="POST" style="display:inline;">
                                                            <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                                            <input type="hidden" name="action" value="mark_read">
                                                            <button type="submit" class="btn btn-outline-warning btn-sm">📖 Read</button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <?php if ($message['status'] !== 'responded'): ?>
                                                        <form method="POST" style="display:inline;">
                                                            <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                                            <input type="hidden" name="action" value="mark_responded">
                                                            <button type="submit" class="btn btn-outline-success btn-sm">✅ Responded</button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?');">
                                                        <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Message Modals -->
    <?php foreach ($messages as $message): ?>
        <div class="modal fade" id="messageModal<?php echo $message['message_id']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Message from <?php echo htmlspecialchars($message['name']); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?><br>
                                <strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?><br>
                                <strong>Date:</strong> <?php echo formatDate($message['created_at'], 'M d, Y H:i'); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong> 
                                <span class="badge <?php echo $statusClass[$message['status']]; ?>">
                                    <?php echo ucfirst($message['status']); ?>
                                </span><br>
                                <?php if ($message['user_id']): ?>
                                    <strong>User:</strong> @<?php echo $message['username']; ?> (<?php echo htmlspecialchars($message['user_full_name']); ?>)
                                <?php else: ?>
                                    <strong>Type:</strong> Visitor (not registered)
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?>
                        </div>
                        <div class="mb-3">
                            <strong>Message:</strong>
                            <div class="border p-3 mt-2" style="background-color: #f8f9fa;">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                        </div>
                        
                        <?php if (!$message['user_id']): ?>
                            <div class="alert alert-warning">
                                <strong>⚠️ Non-registered User:</strong> This message is from a visitor who doesn't have an account. 
                                You can create a user account for them using the "Create User" button.
                            </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-info">
                            <strong>💡 Tip:</strong> You can respond to this message by emailing <?php echo htmlspecialchars($message['email']); ?> directly.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <?php if (!$message['user_id']): ?>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Create a new user account for this person?');">
                                <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                <input type="hidden" name="action" value="create_user">
                                <button type="submit" class="btn btn-info">👤 Create User Account</button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($message['user_id']): ?>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#roleRequestModal<?php echo $message['message_id']; ?>" data-bs-dismiss="modal">
                                🎯 Create Role Request
                            </button>
                        <?php endif; ?>
                        
                        <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>" class="btn btn-primary">
                            📧 Reply via Email
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Role Request Modal -->
        <?php if ($message['user_id']): ?>
            <div class="modal fade" id="roleRequestModal<?php echo $message['message_id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Role Request for <?php echo htmlspecialchars($message['name']); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="message_id" value="<?php echo $message['message_id']; ?>">
                                <input type="hidden" name="action" value="create_role_request">
                                
                                <div class="mb-3">
                                    <label for="requested_role_<?php echo $message['message_id']; ?>" class="form-label">Requested Role</label>
                                    <select class="form-select" name="requested_role" id="requested_role_<?php echo $message['message_id']; ?>" required>
                                        <option value="">Select a role...</option>
                                        <option value="peer_coach">Peer Coach</option>
                                        <option value="environmental_officer">Environmental Officer</option>
                                    </select>
                                </div>
                                
                                <div class="alert alert-info">
                                    <strong>📝 Note:</strong> The role request will include the original contact message as the reason. 
                                    The user will be notified when their request is reviewed.
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Original Message Preview:</strong>
                                    <div class="border p-2 mt-2 small" style="background-color: #f8f9fa; max-height: 150px; overflow-y: auto;">
                                        <strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?><br>
                                        <strong>Message:</strong> <?php echo nl2br(htmlspecialchars(substr($message['message'], 0, 300))); ?>
                                        <?php if (strlen($message['message']) > 300): ?>...<?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">🎯 Create Role Request</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>