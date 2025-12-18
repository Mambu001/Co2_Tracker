<?php
// Helper functions

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check user role
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    if (is_array($role)) {
        return in_array($_SESSION['role'], $role);
    }
    return $_SESSION['role'] === $role;
}

/**
 * Redirect to a page
 */
function redirect($page) {
    header("Location: " . SITE_URL . "/" . $page);
    exit();
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Display flash message
 */
function displayFlash() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash']);
    }
}

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Format number with decimals
 */
function formatNumber($number, $decimals = 2) {
    return number_format($number, $decimals);
}

/**
 * Calculate carbon emission
 */
function calculateEmission($db, $category, $activityType, $quantity) {
    $stmt = $db->prepare("SELECT emission_value FROM emission_factors 
                          WHERE category = ? AND activity_type = ?");
    $stmt->execute([$category, $activityType]);
    $factor = $stmt->fetch();
    
    if ($factor) {
        return $quantity * $factor['emission_value'];
    }
    return 0;
}

/**
 * Get user's total emissions for a period
 */
function getUserEmissions($db, $userId, $startDate = null, $endDate = null) {
    $sql = "SELECT SUM(carbon_emission) as total FROM activity_logs WHERE user_id = ?";
    $params = [$userId];
    
    if ($startDate && $endDate) {
        $sql .= " AND activity_date BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    
    return $result['total'] ?? 0;
}

/**
 * Get role badge HTML
 */
function getRoleBadge($role) {
    $badges = [
        'user' => '<span class="badge bg-primary">User</span>',
        'peer_coach' => '<span class="badge bg-success">Peer Coach</span>',
        'environmental_officer' => '<span class="badge bg-info">Environmental Officer</span>',
        'admin' => '<span class="badge bg-danger">Administrator</span>'
    ];
    return $badges[$role] ?? '<span class="badge bg-secondary">Unknown</span>';
}

/**
 * Check if user can access page
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('danger', 'Please login to access this page.');
        redirect('login.php');
    }
}

/**
 * Check if user has required role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        setFlash('danger', 'You do not have permission to access this page.');
        redirect('index.php');
    }
}

/**
 * Get category icon
 */
function getCategoryIcon($category) {
    $icons = [
        'transport' => '🚗',
        'energy' => '⚡',
        'food' => '🍽️',
        'waste' => '♻️'
    ];
    return $icons[$category] ?? '📊';
}

/**
 * Get personalized tip based on highest emission category
 */
function getPersonalizedTip($db, $userId) {
    $stmt = $db->prepare("
        SELECT category, SUM(carbon_emission) as total 
        FROM activity_logs 
        WHERE user_id = ? AND activity_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY category 
        ORDER BY total DESC 
        LIMIT 1
    ");
    $stmt->execute([$userId]);
    $highestCategory = $stmt->fetch();
    
    $tips = [
        'transport' => 'Try using public transportation, carpooling, or biking to reduce your transportation emissions.',
        'energy' => 'Switch to LED bulbs and unplug devices when not in use to lower your energy consumption.',
        'food' => 'Consider incorporating more plant-based meals into your diet to reduce your food carbon footprint.',
        'waste' => 'Increase your recycling and composting efforts to minimize waste-related emissions.'
    ];
    
    if ($highestCategory) {
        return $tips[$highestCategory['category']] ?? 'Keep tracking your activities to get personalized tips!';
    }
    
    return 'Start logging your daily activities to receive personalized eco-friendly tips!';
}
