<?php
require_once '../config/config.php';
requireRole('admin');

$db = new Database();
$conn = $db->getConnection();

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $fullName = sanitize($_POST['full_name']);
        $password = $_POST['password'];
        $role = sanitize($_POST['role']);
        $assignedCoachId = !empty($_POST['assigned_coach_id']) ? intval($_POST['assigned_coach_id']) : null;
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role, assigned_coach_id) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $hashedPassword, $fullName, $role, $assignedCoachId])) {
            setFlash('success', 'User created successfully!');
        } else {
            setFlash('danger', 'Failed to create user. Username or email may already exist.');
        }
        redirect('admin/users.php');
        
    } elseif ($action == 'edit') {
        $userId = intval($_POST['user_id']);
        $email = sanitize($_POST['email']);
        $fullName = sanitize($_POST['full_name']);
        $role = sanitize($_POST['role']);
        $status = sanitize($_POST['status']);
        $assignedCoachId = !empty($_POST['assigned_coach_id']) ? intval($_POST['assigned_coach_id']) : null;
        
        $stmt = $conn->prepare("UPDATE users 
                               SET email = ?, full_name = ?, role = ?, status = ?, assigned_coach_id = ?
                               WHERE user_id = ?");
        if ($stmt->execute([$email, $fullName, $role, $status, $assignedCoachId, $userId])) {
            setFlash('success', 'User updated successfully!');
        } else {
            setFlash('danger', 'Failed to update user.');
        }
        redirect('admin/users.php');
        
    } elseif ($action == 'delete') {
        $userId = intval($_POST['user_id']);
        if ($userId != $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            if ($stmt->execute([$userId])) {
                setFlash('success', 'User deleted successfully!');
            }
        } else {
            setFlash('danger', 'Cannot delete your own account.');
        }
        redirect('admin/users.php');
    }
}

// Get all users
$stmt = $conn->prepare("
    SELECT u.*, c.full_name as coach_name,
           COUNT(DISTINCT al.log_id) as activity_count,
           COALESCE(SUM(al.carbon_emission), 0) as total_emissions
    FROM users u
    LEFT JOIN users c ON u.assigned_coach_id = c.user_id
    LEFT JOIN activity_logs al ON u.user_id = al.user_id
    GROUP BY u.user_id
    ORDER BY u.created_at DESC
");
$stmt->execute();
$users = $stmt->fetchAll();

// Get coaches for assignment
$stmt = $conn->prepare("SELECT user_id, full_name FROM users WHERE role = 'peer_coach' AND status = 'active'");
$stmt->execute();
$coaches = $stmt->fetchAll();

// Get user for editing
$editUser = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$editId]);
    $editUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo SITE_NAME; ?></title>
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
                <h2>Manage Users</h2>
                <p class="text-muted">Manage all user accounts and roles</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#userModal">
                    ➕ Add New User
                </button>
            </div>
        </div>
        
        <!-- Users Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Assigned Coach</th>
                                <th>Activities</th>
                                <th>Emissions</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['user_id']; ?></td>
                                    <td><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo getRoleBadge($user['role']); ?></td>
                                    <td><?php echo $user['coach_name'] ?? '-'; ?></td>
                                    <td><?php echo $user['activity_count']; ?></td>
                                    <td><?php echo formatNumber($user['total_emissions']); ?> kg</td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" style="display:inline;" 
                                                  onsubmit="return confirm('Delete this user and all their data?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editUser ? 'Edit' : 'Add New'; ?> User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $editUser ? 'edit' : 'add'; ?>">
                        <?php if ($editUser): ?>
                            <input type="hidden" name="user_id" value="<?php echo $editUser['user_id']; ?>">
                        <?php endif; ?>
                        
                        <?php if (!$editUser): ?>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        <?php else: ?>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $editUser['username']; ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo $editUser['full_name'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo $editUser['email'] ?? ''; ?>" required>
                        </div>
                        
                        <?php if (!$editUser): ?>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="user" <?php echo ($editUser['role'] ?? '') == 'user' ? 'selected' : ''; ?>>Regular User</option>
                                <option value="peer_coach" <?php echo ($editUser['role'] ?? '') == 'peer_coach' ? 'selected' : ''; ?>>Peer Coach</option>
                                <option value="environmental_officer" <?php echo ($editUser['role'] ?? '') == 'environmental_officer' ? 'selected' : ''; ?>>Environmental Officer</option>
                                <option value="admin" <?php echo ($editUser['role'] ?? '') == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                            </select>
                        </div>
                        
                        <?php if ($editUser): ?>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" <?php echo ($editUser['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($editUser['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="assigned_coach_id" class="form-label">Assigned Coach (Optional)</label>
                            <select class="form-select" id="assigned_coach_id" name="assigned_coach_id">
                                <option value="">No Coach</option>
                                <?php foreach ($coaches as $coach): ?>
                                    <option value="<?php echo $coach['user_id']; ?>" 
                                            <?php echo ($editUser['assigned_coach_id'] ?? '') == $coach['user_id'] ? 'selected' : ''; ?>>
                                        <?php echo $coach['full_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <?php echo $editUser ? 'Update' : 'Create'; ?> User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($editUser): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('userModal'));
            modal.show();
        });
    </script>
    <?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>