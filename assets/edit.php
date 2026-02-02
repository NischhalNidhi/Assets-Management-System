<?php
require_once '../config/db.php';
require_once '../config/security.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';
require_once 'upload_handler.php';

// Access Check
if ($_SESSION['access_level'] === 'View-Only') {
    die('<div class="container"><div class="alert alert-error">Access Denied: You do not have permission to edit assets.</div></div>');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$error = '';
$success = '';

// Fetch Existing Data
$stmt = $pdo->prepare("SELECT * FROM assets WHERE asset_id = ?");
$stmt->execute([$id]);
$asset = $stmt->fetch();

if (!$asset) {
    die('<div class="container"><div class="alert alert-error">Asset not found.</div></div>');
}

// Department Check
check_department_access($asset['department']);

// Initialize form values
$name = $asset['name'];
$description = $asset['description'];
$serial_number = $asset['serial_number'];
$category = $asset['category'];
$department = $asset['department'];
$status = $asset['status'];
$purchase_date = $asset['purchase_date'];
// Handle potential column name change fallback (though schema should be updated)
$price_npr = isset($asset['price_npr']) ? $asset['price_npr'] : (isset($asset['purchase_price']) ? $asset['purchase_price'] : 0);
$quantity = isset($asset['quantity']) ? $asset['quantity'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Verify CSRF
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        die("Security Validation Failed (CSRF).");
    }

    // 2. Capture Input
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $serial_number = trim($_POST['serial_number']);
    $category = $_POST['category'];
    $status = $_POST['status'];
    $purchase_date = $_POST['purchase_date'];
    $price_npr = $_POST['price_npr'];
    $quantity = $_POST['quantity'];

    // Admin can change department
    $department = ($_SESSION['access_level'] === 'Admin' && !empty($_POST['department'])) ? $_POST['department'] : $asset['department'];

    // 3. Validation
    if (empty($name) || empty($serial_number) || empty($category)) {
        $error = "Name, Serial Number, and Category are required.";
    } elseif (!validatePriceNPR($price_npr)) {
        $error = "Price must be a valid non-negative number.";
    } elseif (!validateStockQuantity($quantity)) {
        $error = "Quantity must be a valid non-negative integer.";
    } else {
        // Image Update
        $image_path = $asset['image_path'];
        if (!empty($_FILES['image']['name'])) {
            try {
                $new_image = upload_image($_FILES['image']);
                if ($new_image) {
                    // Delete old image check
                    if ($asset['image_path'] && file_exists(__DIR__ . '/../' . $asset['image_path'])) {
                        unlink(__DIR__ . '/../' . $asset['image_path']);
                    }
                    $image_path = $new_image;
                }
            } catch (Exception $e) {
                $error = "Image Error: " . $e->getMessage();
            }
        }

        if (empty($error)) {
            // Update
            $sql = "UPDATE assets SET 
                    name = ?, description = ?, serial_number = ?, category = ?, 
                    department = ?, status = ?, purchase_date = ?, price_npr = ?, quantity = ?, image_path = ?
                    WHERE asset_id = ?";
            $stmt = $pdo->prepare($sql);
            try {
                $stmt->execute([$name, $description, $serial_number, $category, $department, $status, $purchase_date, $price_npr, $quantity, $image_path, $id]);

                // Success
                $success = "Asset updated successfully!";

                // Refresh data from DB to show updated values
                $stmt = $pdo->prepare("SELECT * FROM assets WHERE asset_id = ?");
                $stmt->execute([$id]);
                $updated_asset = $stmt->fetch();
                $image_path = $updated_asset['image_path']; // Update view variable
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Edit Asset</h2>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?php echo h($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo h($success); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <div class="flex gap-4 mb-4">
            <div class="form-group" style="flex: 1;">
                <label for="name">Asset Name *</label>
                <input type="text" id="name" name="name" value="<?php echo h($name); ?>" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="serial_number">Serial Number *</label>
                <input type="text" id="serial_number" name="serial_number" value="<?php echo h($serial_number); ?>"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?php echo h($description); ?></textarea>
        </div>

        <div class="flex gap-4 mb-4">
            <div class="form-group" style="flex: 1;">
                <label for="category">Category *</label>
                <input type="text" id="category" name="category" list="category_list"
                    value="<?php echo h($category); ?>" required>
                <datalist id="category_list">
                    <option value="Electronics">
                    <option value="Furniture">
                    <option value="Stationery">
                    <option value="Infrastructure">
                    <option value="Vehicle">
                </datalist>
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="Active" <?php echo $status === 'Active' ? 'selected' : ''; ?>>Active</option>
                    <option value="In Repair" <?php echo $status === 'In Repair' ? 'selected' : ''; ?>>In Repair</option>
                    <option value="Retired" <?php echo $status === 'Retired' ? 'selected' : ''; ?>>Retired</option>
                    <option value="Lost" <?php echo $status === 'Lost' ? 'selected' : ''; ?>>Lost</option>
                </select>
            </div>
        </div>

        <div class="flex gap-4 mb-4">
            <div class="form-group" style="flex: 1;">
                <label for="price_npr">Price (Rs.) *</label>
                <input type="number" id="price_npr" name="price_npr" step="0.01" min="0"
                    value="<?php echo h($price_npr); ?>" required>
            </div>
            <div class="form-group" style="flex: 2;">
                <label for="quantity">Quantity & Availability *</label>
                <div
                    style="display: flex; align-items: flex-start; gap: 1.5rem; background: var(--bg-main); padding: 0.75rem; border-radius: var(--radius); border: 1px solid var(--border-color);">
                    <div style="flex: 1;">
                        <input type="number" id="quantity" name="quantity" value="<?php echo h($quantity); ?>" min="0"
                            step="1" required style="margin-bottom: 5px;">
                        <small class="text-muted">Numerical count</small>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 5px;">
                        <label
                            style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; font-size: 0.85rem; color: var(--text-primary);">
                            <input type="radio" id="status_in" name="stock_toggle" value="1" <?php echo $quantity > 0 ? 'checked' : ''; ?>
                            style="width: auto;" onclick="document.getElementById('quantity').value =
                            (document.getElementById('quantity').value > 0 ? document.getElementById('quantity').value :
                            1)"> In Stock
                        </label>
                        <label
                            style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; font-size: 0.85rem; color: var(--text-primary);">
                            <input type="radio" id="status_out" name="stock_toggle" value="0" <?php echo $quantity == 0 ? 'checked' : ''; ?>
                            style="width: auto;" onclick="document.getElementById('quantity').value = 0"> Out of Stock
                        </label>
                    </div>
                </div>
            </div>
            <script>
                // Live sync quantity input back to radios
                document.getElementById('quantity').addEventListener('input', function () {
                    if (this.value > 0) {
                        document.getElementById('status_in').checked = true;
                    } else {
                        document.getElementById('status_out').checked = true;
                    }
                });
            </script>
            <div class="form-group" style="flex: 1;">
                <label for="purchase_date">Purchase Date</label>
                <input type="date" id="purchase_date" name="purchase_date" value="<?php echo h($purchase_date); ?>">
            </div>
        </div>

        <?php if ($_SESSION['access_level'] === 'Admin'): ?>
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department">
                    <option value="HR" <?php echo $department === 'HR' ? 'selected' : ''; ?>>HR</option>
                    <option value="IT" <?php echo $department === 'IT' ? 'selected' : ''; ?>>IT</option>
                    <option value="Finance" <?php echo $department === 'Finance' ? 'selected' : ''; ?>>Finance</option>
                </select>
            </div>
        <?php else: ?>
            <div class="form-group">
                <label>Department</label>
                <input type="text" value="<?php echo h($department); ?>" disabled style="background: #f3f4f6;">
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="image">Asset Image</label>
            <?php if (!empty($asset['image_path'])): ?>
                <div class="mb-4">
                    <img src="../<?php echo h($asset['image_path']); ?>" alt="Current Image" class="asset-thumbnail"
                        style="width: 100px; height: 100px;">
                    <p class="text-muted" style="font-size: 0.8em;">Current Image</p>
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
            <small class="text-muted">Upload to replace. Max size: 2MB.</small>
        </div>

        <div class="mt-4 flex justify-between" style="align-items: center;">
            <a href="index.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Asset</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>