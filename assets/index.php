<?php
/**
 * ASSET INVENTORY LIST
 * Purpose: Displays a grid/list of all assets in the system.
 * 
 * VIVA EXPLANATION:
 * 1. RBAC: Regular Staff view ONLY their department's assets; Admins view ALL.
 * 2. Pagination: We allow viewing 10 items at a time to prevent overloading the browser.
 * 3. Search & Filter: Integrated directly into the main query for efficiency.
 */
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

// Security: Check if user is logged in
check_auth();

// Department Filter Logic
// Non-admin users are restricted to viewing only their own department's assets.
$where_clause = "";
$params = [];

if ($_SESSION['access_level'] !== 'Admin') {
    $where_clause = "WHERE department = ?";
    $params[] = $_SESSION['department'];
}

// Pagination Logic (Splitting large data into multiple pages)
$limit = 10; // Assets per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit; // Calculate where to start the SQL LIMIT

// Get Total Records: Necessary to calculate the number of page buttons to show.
$stmt = $pdo->prepare("SELECT COUNT(*) FROM assets $where_clause");
$stmt->execute($params);
$total_rows = $stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

// Fetch Assets for current page
$sql = "SELECT * FROM assets $where_clause ORDER BY created_at DESC LIMIT $start, $limit";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$assets = $stmt->fetchAll();
?>

<div class="flex justify-between" style="align-items: center; margin-bottom: 20px;">
    <h1>Asset Inventory</h1>
    <?php if ($_SESSION['access_level'] !== 'View-Only'): ?>
        <a href="add.php" class="btn btn-primary">+ Add New Asset</a>
    <?php endif; ?>
</div>

<div class="card mb-4" style="padding: 1rem;">
    <p class="text-muted" style="margin: 0;">
        Viewing:
        <strong><?php echo $_SESSION['access_level'] === 'Admin' ? 'All Departments' : h($_SESSION['department']); ?></strong>
        |
        Total Assets: <?php echo $total_rows; ?> |
        Looking for specific items? <a href="../search/index.php" style="color: var(--primary-color);">Search</a>
    </p>
</div>

<div class="dashboard-grid">
    <?php if (count($assets) > 0): ?>
        <?php foreach ($assets as $asset): ?>
            <?php
            // Determine display values
            $price = isset($asset['price_npr']) ? $asset['price_npr'] : (isset($asset['purchase_price']) ? $asset['purchase_price'] : 0);
            $qty = isset($asset['quantity']) ? $asset['quantity'] : 0;
            $stock_status = calculateStockStatus($qty);

            $status_class = 'badge-info';
            if ($asset['status'] === 'Active')
                $status_class = 'badge-success';
            if ($asset['status'] === 'In Repair')
                $status_class = 'badge-warning';
            if ($asset['status'] === 'Retired')
                $status_class = 'badge-danger';
            if ($asset['status'] === 'Lost')
                $status_class = 'badge-danger';

            $stock_class = getStockStatusClass($stock_status);

            // Image Path Logic
            $img_path = !empty($asset['image_path']) ? '../' . $asset['image_path'] : '';
            ?>
            <div class="card" style="padding: 0; display: flex; flex-direction: column; overflow: hidden; position: relative;">

                <!-- Large Image Area -->
                <div
                    style="height: 220px; background-color: #f8f8f8; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                    <?php if ($img_path): ?>
                        <img src="<?php echo h($img_path); ?>" alt="<?php echo h($asset['name']); ?>"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <div
                            style="color: var(--text-muted); display: flex; flex-direction: column; align-items: center; gap: 10px;">
                            <svg style="width: 48px; height: 48px; opacity: 0.2;" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z" />
                            </svg>
                            <span style="font-size: 0.8rem;">No Image</span>
                        </div>
                    <?php endif; ?>

                    <!-- Floating Status Badge -->
                    <span class="badge <?php echo $status_class; ?>"
                        style="position: absolute; top: 16px; right: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(8px); z-index: 10; border: 1px solid rgba(0,0,0,0.05);">
                        <?php echo h($asset['status']); ?>
                    </span>
                </div>

                <!-- Card Content -->
                <div style="padding: 1.25rem; flex: 1; display: flex; flex-direction: column;">

                    <!-- Category & Dept -->
                    <div
                        style="display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                        <span><?php echo h($asset['category']); ?></span>
                        <span><?php echo h($asset['department']); ?></span>
                    </div>

                    <!-- Title -->
                    <h3 style="margin: 0 0 0.25rem 0; font-size: 1.1rem; color: var(--text-white);">
                        <?php echo h($asset['name']); ?>
                    </h3>

                    <!-- Serial Number -->
                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">
                        SN: <?php echo h($asset['serial_number']); ?>
                    </div>

                    <!-- Spacer -->
                    <div style="margin-top: auto;"></div>

                    <!-- Stock & Price Row -->
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-subtle);">
                        <span class="badge <?php echo $stock_class; ?>"
                            style="background: transparent; color: inherit; padding: 0;">
                            <span
                                style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 6px; background-color: <?php echo $qty > 0 ? 'var(--success)' : 'var(--danger)'; ?>;"></span>
                            <?php echo $qty > 0 ? 'In Stock (' . $qty . ')' : 'Out of Stock'; ?>
                        </span>
                        <span style="font-weight: 700; font-size: 1.1rem; color: var(--text-white);">
                            <?php echo formatCurrencyNPR($price); ?>
                        </span>
                    </div>

                    <!-- Actions -->
                    <?php if ($_SESSION['access_level'] !== 'View-Only'): ?>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                            <a href="edit.php?id=<?php echo $asset['asset_id']; ?>" class="btn btn-outline btn-sm"
                                style="justify-content: center;">Edit</a>
                            <a href="delete.php?id=<?php echo $asset['asset_id']; ?>" class="btn btn-danger btn-sm"
                                style="justify-content: center;"
                                onclick="return confirm('Are you sure? This cannot be undone.');">Delete</a>
                        </div>
                    <?php else: ?>
                        <button disabled class="btn btn-outline btn-sm btn-block">View Only</button>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div
            style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: var(--bg-card); border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
            <div style="font-size: 2rem; margin-bottom: 1rem;">📭</div>
            <h3 style="color: var(--text-muted);">No assets found</h3>
            <p style="color: var(--text-secondary);">Try adjusting your filters or add a new asset.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div class="mt-4 flex justify-between" style="justify-content: center; gap: 0.5rem;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="btn btn-sm <?php echo $i == $page ? 'btn-primary' : 'btn-outline'; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>