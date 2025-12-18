<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site configuration
define('SITE_NAME', 'CO2 Tracker');
define('SITE_URL', 'http://169.239.251.102:341/~mabinty.mambu');
define('TIMEZONE', 'UTC');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Include database configuration
require_once __DIR__ . '/database.php';

// Autoload helper functions
require_once __DIR__ . '/../includes/functions.php';

// Error reporting (change to 0 in production)
error_reporting(0);
ini_set('display_errors', 0);
