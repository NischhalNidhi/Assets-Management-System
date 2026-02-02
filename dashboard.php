<?php
/**
 * DASHBOARD PAGE
 * Purpose: Provides a high-level overview of assets and system statistics.
 * Access: Logged-in users only. Data is filtered by department for staff (RBAC).
 * 
 * VIVA EXPLANATION:
 * 1. Checks Authentication using `check_auth()`.
 * 2. Implements Role-Based Access Control (RBAC):
 *    - Admins see stats for ALL departments.
 *    - Staff only see stats for THEIR department.
 * 3. Uses SQL aggregate functions (COUNT, SUM) for efficient reporting.
 */
require_once 'config/db.php';
require_once 'config/security.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Security: Ensure user is logged in
// If not logged in, this function redirects them to the login page.
check_auth();

// Department Filtering logic
// If the user is not an Admin, they should only see data for their own department.
$dept_filter_sql = "";
$params = [];
$user_role = $_SESSION['access_level'];
$user_department = $_SESSION['department'];

if ($user_role !== 'Admin') {
    $dept_filter_sql = "WHERE department = ?";
    $params[] = $user_department;
}

// 1. STATS: Total Assets Count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM assets $dept_filter_sql");
$stmt->execute($params);
$total_assets = $stmt->fetchColumn();

// 2. STATS: Total Value (NPR)
// Calculates the sum of all asset prices using the SQL SUM() function.
$stmt = $pdo->prepare("SELECT SUM(price_npr) FROM assets $dept_filter_sql");
$stmt->execute($params);
$total_value = $stmt->fetchColumn() ?: 0;

// 3. STATS: Low Stock Count (Quantity < 2)
// Identifies items that are running low to help with procurement planning.
$low_stock_sql = ($user_role !== 'Admin') ? "AND department = ?" : "";
$ls_params = ($user_role !== 'Admin') ? [$user_department] : [];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM assets WHERE quantity < 2 $low_stock_sql");
$stmt->execute($ls_params);
$low_stock_count = $stmt->fetchColumn();

// 4. RECENT ACTIVITY: Fetch the 5 most recently added assets
$limit_sql = "ORDER BY created_at DESC LIMIT 5";
$stmt = $pdo->prepare("SELECT * FROM assets $dept_filter_sql $limit_sql");
$stmt->execute($params);
$recent_assets = $stmt->fetchAll();
?>

<!-- Page Greeting (matches reference image) -->
<div class="page-greeting">
    <h1 class="greeting-text">Good <?php
    $hour = date('H');
    if ($hour < 12)
        echo 'morning';
    elseif ($hour < 17)
        echo 'afternoon';
    else
        echo 'evening';
    ?>, <?php echo h($_SESSION['username']); ?></h1>
    <p class="greeting-date"><?php echo date('l, F j, Y'); ?></p>
</div>

<!-- Stats Grid (matching image layout with 4 cards) -->
<div class="dashboard-grid">
    <div class="stat-card">
        <span class="stat-label">Total Assets</span>
        <span class="stat-value"><?php echo number_format($total_assets); ?></span>
        <span class="stat-description">Active inventory items</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Value</span>
        <span class="stat-value"><?php echo formatCurrencyNPR($total_value); ?></span>
        <span class="stat-description">Current market value</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Low Stock Items</span>
        <span class="stat-value"><?php echo number_format($low_stock_count); ?></span>
        <span class="stat-description">Requires attention</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">My Department</span>
        <span class="stat-value"><?php echo h($user_department); ?></span>
        <span class="stat-description"><?php echo number_format($total_assets); ?> assets assigned</span>
    </div>
</div>

<!-- Recent Assets Table -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Recent Assets</h2>
        <div class="card-actions">
            <?php if ($user_role !== 'View-Only'): ?>
                <a href="assets/add.php" class="btn btn-primary btn-sm">+ Add New</a>
            <?php endif; ?>
            <a href="assets/index.php" class="view-all-link">View All →</a>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Asset</th>
                    <th>Asset Name</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Stock</th>
                    <th class="text-right">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($recent_assets) > 0): ?>
                    <?php foreach ($recent_assets as $asset): ?>
                        <?php
                        $price = isset($asset['price_npr']) ? $asset['price_npr'] : $asset['purchase_price'];
                        $qty = isset($asset['quantity']) ? $asset['quantity'] : 0;
                        $stock_status = calculateStockStatus($qty);
                        $stock_class = getStockStatusClass($stock_status);

                        // Status Badge
                        $status_class = 'badge-info';
                        if ($asset['status'] === 'Active')
                            $status_class = 'badge-success';
                        if ($asset['status'] === 'In Repair')
                            $status_class = 'badge-warning';
                        if ($asset['status'] === 'Retired')
                            $status_class = 'badge-muted'; // defined? maybe just text-muted or default
                        if ($asset['status'] === 'Lost')
                            $status_class = 'badge-danger';
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($asset['image_path'])): ?>
                                    <img src="<?php echo h($asset['image_path']); ?>" alt="Img" class="asset-thumbnail">
                                <?php else: ?>
                                    <div class="asset-thumbnail"
                                        style="display:flex;align-items:center;justify-content:center;color:#ccc;">No</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="asset-name-dominant" style="font-size: 0.95rem;"><?php echo h($asset['name']); ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?php echo h($asset['serial_number']); ?>
                                </div>
                            </td>
                            <td class="col-muted"><?php echo h($asset['department']); ?></td>
                            <td>
                                <span class="badge <?php echo $status_class; ?>">
                                    <?php echo h($asset['status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $stock_class; ?>">
                                    <?php echo h($stock_status); ?> (<?php echo $qty; ?>)
                                </span>
                            </td>
                            <td class="text-right font-bold" style="color: var(--text-main);">
                                <?php echo formatCurrencyNPR($price); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 2rem;">No assets found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>