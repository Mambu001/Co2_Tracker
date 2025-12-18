<?php
require_once '../config/config.php';
requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Get single content if ID provided
$contentId = isset($_GET['id']) ? intval($_GET['id']) : null;
$singleContent = null;

if ($contentId) {
    $stmt = $conn->prepare("SELECT * FROM educational_content WHERE content_id = ? AND status = 'published'");
    $stmt->execute([$contentId]);
    $singleContent = $stmt->fetch();
    
    // Update view count
    if ($singleContent) {
        $stmt = $conn->prepare("UPDATE educational_content SET views = views + 1 WHERE content_id = ?");
        $stmt->execute([$contentId]);
    }
}

// Get all educational content
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$type = isset($_GET['type']) ? $_GET['type'] : 'all';

$sql = "SELECT * FROM educational_content WHERE status = 'published'";
$params = [];

if ($category != 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if ($type != 'all') {
    $sql .= " AND content_type = ?";
    $params[] = $type;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$allContent = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
    <div class="container mt-4">
        <?php if ($singleContent): ?>
            <!-- Single Content View -->
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="education.php">Education</a></li>
                            <li class="breadcrumb-item active"><?php echo $singleContent['title']; ?></li>
                        </ol>
                    </nav>
                    
                    <div class="card">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">
                                <?php echo ucfirst($singleContent['content_type']); ?>
                            </span>
                            <?php if ($singleContent['category']): ?>
                                <span class="badge bg-secondary mb-2">
                                    <?php echo ucfirst($singleContent['category']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <h1 class="h3 mb-3"><?php echo $singleContent['title']; ?></h1>
                            
                            <div class="text-muted small mb-4">
                                <span>👁️ <?php echo $singleContent['views']; ?> views</span>
                                <span class="ms-3">📅 <?php echo formatDate($singleContent['created_at']); ?></span>
                            </div>
                            
                            <div class="content">
                                <?php echo nl2br($singleContent['content']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="education.php" class="btn btn-outline-primary">← Back to Education</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- List View -->
            <div class="row mb-4">
                <div class="col">
                    <h2>Educational Resources</h2>
                    <p class="text-muted">Learn about sustainability and reducing your carbon footprint</p>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Filter by Type</label>
                            <select class="form-select" onchange="location.href='?type='+this.value+'&category=<?php echo $category; ?>'">
                                <option value="all" <?php echo $type == 'all' ? 'selected' : ''; ?>>All Types</option>
                                <option value="article" <?php echo $type == 'article' ? 'selected' : ''; ?>>Articles</option>
                                <option value="tip" <?php echo $type == 'tip' ? 'selected' : ''; ?>>Tips</option>
                                <option value="guide" <?php echo $type == 'guide' ? 'selected' : ''; ?>>Guides</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Filter by Category</label>
                            <select class="form-select" onchange="location.href='?category='+this.value+'&type=<?php echo $type; ?>'">
                                <option value="all" <?php echo $category == 'all' ? 'selected' : ''; ?>>All Categories</option>
                                <option value="general" <?php echo $category == 'general' ? 'selected' : ''; ?>>General</option>
                                <option value="transport" <?php echo $category == 'transport' ? 'selected' : ''; ?>>Transport</option>
                                <option value="energy" <?php echo $category == 'energy' ? 'selected' : ''; ?>>Energy</option>
                                <option value="food" <?php echo $category == 'food' ? 'selected' : ''; ?>>Food</option>
                                <option value="lifestyle" <?php echo $category == 'lifestyle' ? 'selected' : ''; ?>>Lifestyle</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="row g-4">
                <?php foreach ($allContent as $content): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="badge bg-primary">
                                        <?php echo ucfirst($content['content_type']); ?>
                                    </span>
                                    <?php if ($content['category']): ?>
                                        <span class="badge bg-secondary">
                                            <?php echo ucfirst($content['category']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <h5 class="card-title"><?php echo $content['title']; ?></h5>
                                
                                <p class="card-text text-muted small">
                                    <?php echo substr(strip_tags($content['content']), 0, 150); ?>...
                                </p>
                                
                                <div class="text-muted small mb-3">
                                    <span>👁️ <?php echo $content['views']; ?> views</span>
                                </div>
                                
                                <a href="?id=<?php echo $content['content_id']; ?>" class="btn btn-sm btn-outline-primary">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (count($allContent) == 0): ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <p class="text-muted">No educational content found for the selected filters.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once '../includes/footer.php'; ?>

</body>
</html>