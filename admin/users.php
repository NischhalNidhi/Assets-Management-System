<?php
require_once '../config/db.php';
require_once '../includes/header.php';

check_admin();

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY status ASC, created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="flex justify-between" style="align-items: center; margin-bottom: 20px;">
    <h1>User Management</h1>
    <a href="index.php" class="btn" style="background: transparent; border: 1px solid var(--border-color);">Back to
        Admin Panel</a>
</div>

<div style="overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Department</th>
                <th>Access Level</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr <?php echo $user['status'] === 'Pending' ? 'style="background-color: rgba(255, 229, 180, 0.2);"' : ''; ?>>
                    <td>
                        <?php echo h($user['username']); ?>
                    </td>
                    <td>
                        <?php echo h($user['department']); ?>
                    </td>
                    <td>
                        <?php echo h($user['access_level']); ?>
                    </td>
                    <td>
                        <span
                            style="padding: 4px 8px; border-radius: 4px; font-size: 0.85em; background: <?php echo $user['status'] === 'Pending' ? 'var(--warning)' : 'var(--success)'; ?>;">
                            <?php echo h($user['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                    </td>
                    <td>
                        <?php if ($user['status'] === 'Pending'): ?>
                            <a href="approve_user.php?id=<?php echo $user['user_id']; ?>" class="btn"
                                style="padding: 5px 10px; font-size: 0.9em; background: var(--success); color: #000;">Approve</a>
                            <a href="reject_user.php?id=<?php echo $user['user_id']; ?>" class="btn"
                                style="padding: 5px 10px; font-size: 0.9em; background: var(--danger); color: #000;"
                                onclick="return confirm('Reject and delete this user?');">Reject</a>
                        <?php else: ?>
                            <?php if ($user['username'] !== 'admin'): ?>
                                <a href="reject_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-danger"
                                    style="padding: 5px 10px; font-size: 0.9em;"
                                    onclick="return confirm('Delete this user account?');">Delete</a>
                            <?php else: ?>
                                <span class="text-muted">Super Admin</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>