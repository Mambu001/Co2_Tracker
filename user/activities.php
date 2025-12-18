<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $category = sanitize($_POST['category']);
            $activityType = sanitize($_POST['activity_type']);
            $quantity = floatval($_POST['quantity']);
            $activityDate = sanitize($_POST['activity_date']);
            $notes = sanitize($_POST['notes'] ?? '');
            
            // Calculate carbon emission
            $carbonEmission = calculateEmission($conn, $category, $activityType, $quantity);
            
            // Get unit from emission factors
            $stmt = $conn->prepare("SELECT unit FROM emission_factors WHERE category = ? AND activity_type = ?");
            $stmt->execute([$category, $activityType]);
            $factor = $stmt->fetch();
            $unit = $factor['unit'] ?? '';
            
            // Insert activity
            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, category, activity_type, quantity, unit, carbon_emission, activity_date, notes) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$userId, $category, $activityType, $quantity, $unit, $carbonEmission, $activityDate, $notes])) {
                setFlash('Activity logged successfully! Carbon emission: ' . formatNumber($carbonEmission) . ' kg CO₂', 'success');
            } else {
                setFlash('Failed to log activity.', 'danger');
            }
            header('Location: activities.php');
            exit();
        } elseif ($_POST['action'] == 'delete') {
            $logId = intval($_POST['log_id']);
            $stmt = $conn->prepare("DELETE FROM activity_logs WHERE log_id = ? AND user_id = ?");
            if ($stmt->execute([$logId, $userId])) {
                setFlash('Activity deleted successfully.', 'success');
            }
            header('Location: activities.php');
            exit();
        }
    }
}

// Get emission factors for form
$stmt = $conn->prepare("SELECT DISTINCT category FROM emission_factors ORDER BY category");
$stmt->execute();
$categories = $stmt->fetchAll();

// Get user's activities
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 15;
$offset = ($page - 1) * $perPage;

$stmt = $conn->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY activity_date DESC, created_at DESC LIMIT ? OFFSET ?");
$stmt->execute([$userId, $perPage, $offset]);
$activities = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM activity_logs WHERE user_id = ?");
$stmt->execute([$userId]);
$totalActivities = $stmt->fetch()['total'];
$totalPages = ceil($totalActivities / $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Activities - <?php echo SITE_NAME; ?></title>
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
                <h2>My Activities</h2>
                <p class="text-muted">Track your daily carbon footprint activities</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                    ➕ Log New Activity
                </button>
            </div>
        </div>
        
        <!-- Activities Table -->
        <div class="card">
            <div class="card-body">
                <?php if (count($activities) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Activity Type</th>
                                    <th>Quantity</th>
                                    <th>Emissions (kg CO₂)</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activities as $activity): ?>
                                    <tr>
                                        <td><?php echo formatDate($activity['activity_date']); ?></td>
                                        <td>
                                            <?php echo getCategoryIcon($activity['category']); ?>
                                            <?php echo ucfirst($activity['category']); ?>
                                        </td>
                                        <td><?php echo $activity['activity_type']; ?></td>
                                        <td><?php echo formatNumber($activity['quantity'], 2); ?> <?php echo $activity['unit']; ?></td>
                                        <td>
                                            <span class="badge bg-warning">
                                                <?php echo formatNumber($activity['carbon_emission']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $activity['notes'] ? substr($activity['notes'], 0, 50) : '-'; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="editActivity(<?php echo $activity['log_id']; ?>)">Edit</button>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="log_id" value="<?php echo $activity['log_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav>
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <p class="text-muted mb-3">No activities logged yet.</p>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                            Log Your First Activity
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Add Activity Modal -->
    <div class="modal fade" id="addActivityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Log New Activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="" id="activityForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required onchange="loadActivityTypes()">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category']; ?>">
                                        <?php echo getCategoryIcon($cat['category']); ?> 
                                        <?php echo ucfirst($cat['category']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="activity_type" class="form-label">Activity Type</label>
                            <select class="form-select" id="activity_type" name="activity_type" required>
                                <option value="">Select category first</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   step="0.01" min="0" required>
                            <small class="text-muted" id="unitHint"></small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="activity_date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="activity_date" name="activity_date" 
                                   value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Log Activity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadActivityTypes() {
            const category = document.getElementById('category').value;
            const activityTypeSelect = document.getElementById('activity_type');
            const unitHint = document.getElementById('unitHint');
            
            if (!category) {
                activityTypeSelect.innerHTML = '<option value="">Select category first</option>';
                unitHint.textContent = '';
                return;
            }
            
            fetch('../api/get-activity-types.php?category=' + category)
                .then(response => response.json())
                .then(data => {
                    activityTypeSelect.innerHTML = '<option value="">Select Activity Type</option>';
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.activity_type;
                        option.textContent = item.activity_type;
                        option.dataset.unit = item.unit;
                        activityTypeSelect.appendChild(option);
                    });
                });
            
            activityTypeSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.dataset.unit) {
                unitHint.textContent = 'Unit: ' + selectedOption.dataset.unit;
            }
        });
    }
</script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>