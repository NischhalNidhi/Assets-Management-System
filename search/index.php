<?php
/**
 * SEARCH PAGE
 * Purpose: Allows users to finding assets using keywords and filters.
 * Features: Auto-complete, advanced filtering (price, dept), and real-time results.
 */
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Advanced Filters
$adv_dept = isset($_GET['dept']) ? $_GET['dept'] : '';
$adv_cat = isset($_GET['cat']) ? $_GET['cat'] : '';
$adv_status = isset($_GET['status']) ? $_GET['status'] : '';
$adv_min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$adv_max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';

// Check if search was performed
$perform_search = !empty($query) || !empty($adv_dept) || !empty($adv_cat) || !empty($adv_status) || !empty($adv_min_price);

?>

<h1 class="mb-4">Search Assets</h1>

<div class="card mb-4" style="padding: 20px;">
    <!-- Search Form -->
    <form method="GET" action="" id="searchForm">

        <!-- Simple Search Bar -->
        <div class="form-group" style="position: relative;">
            <input type="text" name="q" id="searchInput" placeholder="Search by name, serial number, or description..."
                value="<?php echo h($query); ?>" autocomplete="off" style="font-size: 1.2rem; padding: 15px;">
            <div id="autocomplete-results"
                style="position: absolute; top: 100%; left: 0; right: 0; background: var(--card-bg); border: 1px solid var(--border-color); border-top: none; z-index: 1000; max-height: 200px; overflow-y: auto; border-radius: 0 0 8px 8px; display: none;">
            </div>
        </div>

        <div class="mt-4">
            <button type="button" id="toggleAdv" class="btn btn-outline btn-sm">
                Show/Hide Advanced Filters
            </button>
        </div>

        <!-- Advanced Filters (Collapsible) -->
        <div id="advancedFilters"
            style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 20px; display: <?php echo $perform_search && empty($query) ? 'block' : 'none'; ?>;">
            <div class="flex gap-4" style="flex-wrap: wrap;">
                <?php if ($_SESSION['access_level'] === 'Admin'): ?>
                    <div style="flex: 1; min-width: 200px;">
                        <label>Department</label>
                        <select name="dept">
                            <option value="">Any</option>
                            <option value="HR" <?php echo $adv_dept === 'HR' ? 'selected' : ''; ?>>HR</option>
                            <option value="IT" <?php echo $adv_dept === 'IT' ? 'selected' : ''; ?>>IT</option>
                            <option value="Finance" <?php echo $adv_dept === 'Finance' ? 'selected' : ''; ?>>Finance</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div style="flex: 1; min-width: 200px;">
                    <label>Category</label>
                    <input type="text" name="cat" list="cats" value="<?php echo h($adv_cat); ?>">
                    <datalist id="cats">
                        <option value="Electronics">
                        <option value="Furniture">
                        <option value="Stationery">
                    </datalist>
                </div>

                <div style="flex: 1; min-width: 200px;">
                    <label>Status</label>
                    <select name="status">
                        <option value="">Any</option>
                        <option value="Active" <?php echo $adv_status === 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="In Repair" <?php echo $adv_status === 'In Repair' ? 'selected' : ''; ?>>In Repair
                        </option>
                        <option value="Retired" <?php echo $adv_status === 'Retired' ? 'selected' : ''; ?>>Retired
                        </option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <div style="flex: 1;">
                    <label>Min Price (Rs.)</label>
                    <input type="number" name="min_price" value="<?php echo h($adv_min_price); ?>">
                </div>
                <div style="flex: 1;">
                    <label>Max Price (Rs.)</label>
                    <input type="number" name="max_price" value="<?php echo h($adv_max_price); ?>">
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary"
                style="padding-left: 40px; padding-right: 40px;">Search</button>
            <a href="index.php" class="btn btn-outline" style="border: none;">Clear</a>
        </div>
    </form>
</div>

<!-- Search Results -->
<?php
if ($perform_search) {
    // Build Query
    $sql = "SELECT * FROM assets WHERE 1=1";
    $params = [];

    // Basic Search
    if (!empty($query)) {
        $sql .= " AND (name LIKE ? OR serial_number LIKE ? OR description LIKE ?)";
        $params[] = "%$query%";
        $params[] = "%$query%";
        $params[] = "%$query%";
    }

    // Advanced Filters
    if (!empty($adv_cat)) {
        $sql .= " AND category = ?";
        $params[] = $adv_cat;
    }
    if (!empty($adv_status)) {
        $sql .= " AND status = ?";
        $params[] = $adv_status;
    }
    // Using price_npr
    if (!empty($adv_min_price)) {
        $sql .= " AND price_npr >= ?";
        $params[] = $adv_min_price;
    }
    if (!empty($adv_max_price)) {
        $sql .= " AND price_npr <= ?";
        $params[] = $adv_max_price;
    }

    // Department Access Control
    if ($_SESSION['access_level'] === 'Admin') {
        if (!empty($adv_dept)) {
            $sql .= " AND department = ?";
            $params[] = $adv_dept;
        }
    } else {
        $sql .= " AND department = ?";
        $params[] = $_SESSION['department'];
    }

    // Sort
    $sql .= " ORDER BY created_at DESC";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();

        echo "<h3>Results Found: " . count($results) . "</h3>";

        if (count($results) > 0) {
            echo '<div class="dashboard-grid">';

            foreach ($results as $asset) {
                $img = $asset['image_path'] ? '../' . $asset['image_path'] : '';

                // Price Fallback
                $price = isset($asset['price_npr']) ? $asset['price_npr'] : (isset($asset['purchase_price']) ? $asset['purchase_price'] : 0);
                ?>
                <div class="card"
                    style="padding: 0; overflow: hidden; display: flex; flex-direction: column; border-radius: var(--radius-lg);">
                    <?php if ($img): ?>
                        <div
                            style="height: 180px; background-color: #fbfbfb; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: center; padding: 15px;">
                            <img src="<?php echo h($img); ?>" alt="Asset" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    <?php else: ?>
                        <div
                            style="height: 180px; background-color: var(--surface-bg); border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                            No Image
                        </div>
                    <?php endif; ?>

                    <div style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
                        <span class="badge badge-info" style="align-self: flex-start; margin-bottom: 10px; font-size: 0.7rem;">
                            <?php echo h($asset['category']); ?>
                        </span>
                        <h3 class="asset-name-dominant" style="margin-bottom: 5px;"><?php echo h($asset['name']); ?></h3>
                        <div class="col-muted" style="margin-bottom: 15px; font-size: 0.8rem;">
                            SN: <?php echo h($asset['serial_number']); ?> | <?php echo h($asset['department']); ?>
                        </div>

                        <div style="margin-top: auto; display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 1.25rem; font-weight: 700; color: var(--text-main);">
                                <?php echo formatCurrencyNPR($price); ?>
                            </span>
                            <a href="../assets/edit.php?id=<?php echo $asset['asset_id']; ?>" class="btn btn-primary btn-sm">
                                View / Edit
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
            echo '</div>';
        } else {
            echo '<div class="alert alert-warning">No assets found matching your criteria.</div>';
        }
    } catch (PDOException $e) {
        echo '<div class="alert alert-error">Database Error. Please ensure database is updated.</div>';
    }
}
?>

<script src="../js/search.js"></script>

<?php require_once '../includes/footer.php'; ?>