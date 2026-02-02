<?php
require_once '../config/db.php';
require_once '../config/security.php';

// Verify Ajax Request & Session
check_auth();

$term = isset($_GET['term']) ? trim($_GET['term']) : '';

if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}

// Filter by department for non-admins
$where_sql = "(name LIKE ? OR serial_number LIKE ?)";
$params = ["%$term%", "%$term%"];

if ($_SESSION['access_level'] !== 'Admin') {
    $where_sql .= " AND department = ?";
    $params[] = $_SESSION['department'];
}

$stmt = $pdo->prepare("SELECT name FROM assets WHERE $where_sql LIMIT 10");
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Return JSON
header('Content-Type: application/json');
echo json_encode($results);
?>