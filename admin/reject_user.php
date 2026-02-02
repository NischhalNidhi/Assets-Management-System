<?php
require_once '../config/db.php';
require_once '../config/security.php';

check_admin();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Prevent deleting self (just in case UI check fails)
    if ($id == $_SESSION['user_id']) {
        die("Cannot delete your own account.");
    }

    // Basic protection against deleting the main admin if ID=1
    if ($id == 1) {
        die("Cannot delete the Super Admin.");
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$id]);
}

header("Location: users.php?msg=deleted");
exit();
?>