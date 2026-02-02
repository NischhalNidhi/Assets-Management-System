<?php
/**
 * ADMIN PANEL (DASHBOARD)
 * Purpose: Provides administrators with system-wide oversight.
 * 
 * VIVA EXPLANATION:
 * 1. Centralized Management: Admins can approve/reject new account requests.
 * 2. Analytics: Admins see asset distribution across departments using SQL GROUP BY.
 * 3. Security: Restricted via `check_admin()` to prevent unauthorized access.
 */
require_once '../config/db.php';
require_once '../includes/header.php';

// Security: Ensure only administrators can access this folder
check_admin();

// 1. STATS: Count how many users are waiting for approval
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'Pending'");
$pending_count = $stmt->fetchColumn();

// 2. STATS: Count total registered users in the system
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = $stmt->fetchColumn();

// 3. ANALYTICS: Group assets by department to see where resources are allocated
$stmt = $pdo->query("SELECT department, COUNT(*) as count FROM assets GROUP BY department");
$dept_stats = $stmt->fetchAll();
?>

<h1>Admin Panel</h1>

<div class="flex justify-between" style="gap: 20px; margin-bottom: 30px;">
    <div class="card"
        style="flex: 1; padding: 20px; background: var(--card-bg); border-radius: var(--radius); box-shadow: var(--shadow); border-left: 5px solid var(--warning);">
        <h3>Pending Approvals</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $pending_count; ?></p>
        <a href="users.php" class="btn btn-primary" style="margin-top: 10px; display: inline-block;">Manage Users</a>
    </div>

    <div class="card"
        style="flex: 1; padding: 20px; background: var(--card-bg); border-radius: var(--radius); box-shadow: var(--shadow); border-left: 5px solid var(--primary);">
        <h3>Total Users</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_users; ?></p>
    </div>

    <div class="card"
        style="flex: 1; padding: 20px; background: var(--card-bg); border-radius: var(--radius); box-shadow: var(--shadow); border-left: 5px solid var(--accent);">
        <h3>System Status</h3>
        <p style="color: var(--success); font-weight: bold;">Online & Secure</p>
    </div>
</div>

<h2>Asset Distribution</h2>
<div class="card"
    style="background: var(--card-bg); padding: 20px; border-radius: var(--radius); box-shadow: var(--shadow);">
    <table>
        <thead>
            <tr>
                <th>Department</th>
                <th>Asset Count</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dept_stats as $stat): ?>
                <tr>
                    <td><?php echo h($stat['department']); ?></td>
                    <td><?php echo $stat['count']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>