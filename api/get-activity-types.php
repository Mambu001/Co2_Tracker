<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_GET['category'])) {
    echo json_encode([]);
    exit;
}

$category = $_GET['category'];

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT activity_type, unit, emission_value FROM emission_factors WHERE category = ? ORDER BY activity_type");
$stmt->execute([$category]);
$activities = $stmt->fetchAll();

echo json_encode($activities);
