<?php
require_once '../config/config.php';
requireRole('environmental_officer');

$db = new Database();
$conn = $db->getConnection();
$officerId = $_SESSION['user_id'];

// Handle content actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $title = sanitize($_POST['title']);
        $contentType = sanitize($_POST['content_type']);
        $content = sanitize($_POST['content']);
        $category = sanitize($_POST['category']);
        $status = sanitize($_POST['status']);
        
        $stmt = $conn->prepare("INSERT INTO educational_content (title, content_type, content, category, author_id, status) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $contentType, $content, $category, $officerId, $status])) {
            setFlash('success', 'Content created successfully!');
        } else {
            setFlash('danger', 'Failed to create content.');
        }
        redirect('officer/content.php');
        
    } elseif ($action == 'edit') {
        $contentId = intval($_POST['content_id']);
        $title = sanitize($_POST['title']);
        $contentType = sanitize($_POST['content_type']);
        $content = sanitize($_POST['content']);
        $category = sanitize($_POST['category']);
        $status = sanitize($_POST['status']);
        
        $stmt = $conn->prepare("UPDATE educational_content 
                               SET title = ?, content_type = ?, content = ?, category = ?, status = ?
                               WHERE content_id = ?");
        if ($stmt->execute([$title, $contentType, $content, $category, $status, $contentId])) {
            setFlash('success', 'Content updated successfully!');
        } else {
            setFlash('danger', 'Failed to update content.');
        }
        redirect('officer/content.php');
        
    } elseif ($action == 'delete') {
        $contentId = intval($_POST['content_id']);
        $stmt = $conn->prepare("DELETE FROM educational_content WHERE content_id = ?");
        if ($stmt->execute([$contentId])) {
            setFlash('success', 'Content deleted successfully!');
        }
        redirect('officer/content.php');
    }
}

// Get all educational content
$stmt = $conn->prepare("SELECT ec.*, u.full_name as author_name 
                       FROM educational_content ec
                       LEFT JOIN users u ON ec.author_id = u.user_id
                       ORDER BY ec.created_at DESC");
$stmt->execute();
$allContent = $stmt->fetchAll();

// Get content for editing
$editContent = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM educational_content WHERE content_id = ?");
    $stmt->execute([$editId]);
    $editContent = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Content - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container mt-4">
        <?php displayFlash(); ?>
        
        <div class="row mb-4">
            <div class="col">
                <h2>Manage Educational Content</h2>
                <p class="text-muted">Create and manage articles, tips, and guides</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#contentModal">
                    ➕ Add New Content
                </button>
            </div>
        </div>
        
        <!-- Content List -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Author</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allContent as $content): ?>
                                <tr>
                                    <td><?php echo $content['title']; ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo ucfirst($content['content_type']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $content['category'] ? ucfirst($content['category']) : '-'; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $content['status'] == 'publish' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($content['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $content['views']; ?></td>
                                    <td><?php echo $content['author_name'] ?? 'System'; ?></td>
                                    <td><?php echo formatDate($content['created_at']); ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $content['content_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="content_id" value="<?php echo $content['content_id']; ?>">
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
    </div>
    
    <!-- Add/Edit Content Modal -->
    <div class="modal fade" id="contentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editContent ? 'Edit' : 'Add New'; ?> Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $editContent ? 'edit' : 'add'; ?>">
                        <?php if ($editContent): ?>
                            <input type="hidden" name="content_id" value="<?php echo $editContent['content_id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo $editContent['title'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="content_type" class="form-label">Content Type</label>
                                <select class="form-select" id="content_type" name="content_type" required>
                                    <option value="article" <?php echo ($editContent['content_type'] ?? '') == 'article' ? 'selected' : ''; ?>>Article</option>
                                    <option value="tip" <?php echo ($editContent['content_type'] ?? '') == 'tip' ? 'selected' : ''; ?>>Tip</option>
                                    <option value="guide" <?php echo ($editContent['content_type'] ?? '') == 'guide' ? 'selected' : ''; ?>>Guide</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category">
                                    <option value="">Select Category</option>
                                    <option value="general" <?php echo ($editContent['category'] ?? '') == 'general' ? 'selected' : ''; ?>>General</option>
                                    <option value="transport" <?php echo ($editContent['category'] ?? '') == 'transport' ? 'selected' : ''; ?>>Transport</option>
                                    <option value="energy" <?php echo ($editContent['category'] ?? '') == 'energy' ? 'selected' : ''; ?>>Energy</option>
                                    <option value="food" <?php echo ($editContent['category'] ?? '') == 'food' ? 'selected' : ''; ?>>Food</option>
                                    <option value="lifestyle" <?php echo ($editContent['category'] ?? '') == 'lifestyle' ? 'selected' : ''; ?>>Lifestyle</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $editContent['content'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" <?php echo ($editContent['status'] ?? '') == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="publish" <?php echo ($editContent['status'] ?? 'publish') == 'publish' ? 'selected' : ''; ?>>Publish</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <?php echo $editContent ? 'Update' : 'Create'; ?> Content
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($editContent): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('contentModal'));
            modal.show();
        });
    </script>
    <?php endif; ?>
</body>
</html>
