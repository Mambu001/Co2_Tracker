<?php
require_once '../config/config.php';

// Destroy session and redirect
session_destroy();
setFlash('success', 'You have been logged out successfully.');
header('Location: ../index.php'); exit();
