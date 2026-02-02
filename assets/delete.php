<?php
/**
 * DELETE ASSET
 * Purpose: Handles the permanent removal of an asset and its image.
 */
require_once '../config/db.php';
require_once '../config/security.php';

// Access Control
if ($_SESSION['access_level'] === 'View-Only') {
    die("Access Denied.");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Get Asset to check permissions and image path
$stmt = $pdo->prepare("SELECT * FROM assets WHERE asset_id = ?");
$stmt->execute([$id]);
$asset = $stmt->fetch();

if (!$asset) {
    die("Asset not found.");
}

// Check Department Access
check_department_access($asset['department']);

// Delete Image if exists
if ($asset['image_path'] && file_exists(__DIR__ . '/../' . $asset['image_path'])) {
    unlink(__DIR__ . '/../' . $asset['image_path']);
}

// Delete Record
$stmt = $pdo->prepare("DELETE FROM assets WHERE asset_id = ?");
$stmt->execute([$id]);

header("Location: index.php?msg=deleted");
exit();
?>