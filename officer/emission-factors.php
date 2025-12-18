<?php
require_once '../config/config.php';
requireRole('environmental_officer');

$db = new Database();
$conn = $db->getConnection();

// Handle emission factor actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $category = sanitize($_POST['category']);
        $activityType = sanitize($_POST['activity_type']);
        $emissionValue = floatval($_POST['emission_value']);
        $unit = sanitize($_POST['unit']);
        $description = sanitize($_POST['description']);
        
        $stmt = $conn->prepare("INSERT INTO emission_factors (category, activity_type, emission_value, unit, description, created_by) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$category, $activityType, $emissionValue, $unit, $description, $_SESSION['user_id']])) {
            setFlash('success', 'Emission factor added successfully!');
        } else {
            setFlash('danger', 'Failed to add emission factor.');
        }
        redirect('officer/emission-factors.php');
        
    } elseif ($action == 'edit') {
        $factorId = intval($_POST['factor_id']);
        $activityType = sanitize($_POST['activity_type']);
        $emissionValue = floatval($_POST['emission_value']);
        $unit = sanitize($_POST['unit']);
        $description = sanitize($_POST['description']);
        
        $stmt = $conn->prepare("UPDATE emission_factors 
                               SET activity_type = ?, emission_value = ?, unit = ?, description = ?
                               WHERE factor_id = ?");
        if ($stmt->execute([$activityType, $emissionValue, $unit, $description, $factorId])) {
            setFlash('success', 'Emission factor updated successfully!');
        } else {
            setFlash('danger', 'Failed to update emission factor.');
        }
        redirect('officer/emission-factors.php');
        
    } elseif ($action == 'delete') {
        $factorId = intval($_POST['factor_id']);
        $stmt = $conn->prepare("DELETE FROM emission_factors WHERE factor_id = ?");
        if ($stmt->execute([$factorId])) {
            setFlash('success', 'Emission factor deleted successfully!');
        }
        redirect('officer/emission-factors.php');
    }
}

// Get all emission factors
$stmt = $conn->prepare("SELECT * FROM emission_factors ORDER BY category, activity_type");
$stmt->execute();
$emissionFactors = $stmt->fetchAll();

// Group by category
$groupedFactors = [];
foreach ($emissionFactors as $factor) {
    $groupedFactors[$factor['category']][] = $factor;
}

// Get factor for editing
$editFactor = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM emission_factors WHERE factor_id = ?");
    $stmt->execute([$editId]);
    $editFactor = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emission Factors - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row mb-4">
            <div class="col">
                <h2>Manage Emission Factors</h2>
                <p class="text-muted">Maintain carbon emission calculation values</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#factorModal">
                    ➕ Add New Factor
                </button>
            </div>
        </div>
        
        <!-- Emission Factors by Category -->
        <?php foreach ($groupedFactors as $category => $factors): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <?php echo getCategoryIcon($category); ?>
                        <?php echo ucfirst($category); ?> Emission Factors
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Activity Type</th>
                                    <th>Emission Value</th>
                                    <th>Unit</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($factors as $factor): ?>
                                    <tr>
                                        <td><?php echo $factor['activity_type']; ?></td>
                                        <td><strong><?php echo $factor['emission_value']; ?></strong> kg CO₂</td>
                                        <td><?php echo $factor['unit']; ?></td>
                                        <td><?php echo $factor['description']; ?></td>
                                        <td>
                                            <a href="?edit=<?php echo $factor['factor_id']; ?>" 
                                               class="btn btn-sm btn-primary">Edit</a>
                                            <form method="POST" style="display:inline;" 
                                                  onsubmit="return confirm('Delete this factor? This may affect calculations.');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="factor_id" value="<?php echo $factor['factor_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Add/Edit Factor Modal -->
    <div class="modal fade" id="factorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editFactor ? 'Edit' : 'Add New'; ?> Emission Factor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $editFactor ? 'edit' : 'add'; ?>">
                        <?php if ($editFactor): ?>
                            <input type="hidden" name="factor_id" value="<?php echo $editFactor['factor_id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required 
                                    <?php echo $editFactor ? 'disabled' : ''; ?>>
                                <option value="">Select Category</option>
                                <option value="transport" <?php echo ($editFactor['category'] ?? '') == 'transport' ? 'selected' : ''; ?>>Transport</option>
                                <option value="energy" <?php echo ($editFactor['category'] ?? '') == 'energy' ? 'selected' : ''; ?>>Energy</option>
                                <option value="food" <?php echo ($editFactor['category'] ?? '') == 'food' ? 'selected' : ''; ?>>Food</option>
                                <option value="waste" <?php echo ($editFactor['category'] ?? '') == 'waste' ? 'selected' : ''; ?>>Waste</option>
                            </select>
                            <?php if ($editFactor): ?>
                                <input type="hidden" name="category" value="<?php echo $editFactor['category']; ?>">
                                <small class="text-muted">Category cannot be changed</small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="activity_type" class="form-label">Activity Type</label>
                            <input type="text" class="form-control" id="activity_type" name="activity_type" 
                                   value="<?php echo $editFactor['activity_type'] ?? ''; ?>" 
                                   placeholder="e.g., Car - Petrol" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="emission_value" class="form-label">Emission Value (kg CO₂ per unit)</label>
                            <input type="number" class="form-control" id="emission_value" name="emission_value" 
                                   step="0.0001" min="0" value="<?php echo $editFactor['emission_value'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="unit" class="form-label">Unit</label>
                            <input type="text" class="form-control" id="unit" name="unit" 
                                   value="<?php echo $editFactor['unit'] ?? ''; ?>" 
                                   placeholder="e.g., km, kWh, kg, liter" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"><?php echo $editFactor['description'] ?? ''; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <?php echo $editFactor ? 'Update' : 'Add'; ?> Factor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($editFactor): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('factorModal'));
            modal.show();
        });
    </script>
    <?php endif; ?>
</body>
</html>
