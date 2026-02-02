<?php
require_once '../config/db.php';
require_once '../config/security.php';

check_admin();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Simple approval: Set status to Approved
    // In a more complex system, we might allow changing dept/role here too
    $stmt = $pdo->prepare("UPDATE users SET status = 'Approved' WHERE user_id = ?");
    $stmt->execute([$id]);
}

header("Location: users.php?msg=approved");
exit();
?>