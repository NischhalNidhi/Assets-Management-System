<?php
/**
 * ADD ASSET PAGE
 * Purpose: Allows authorized users to register new items into the inventory.
 * 
 * VIVA EXPLANATION:
 * 1. Data Validation: We ensure mandatory fields (Name, SN, Category) are present.
 * 2. Duplicate Prevention: We check the database for the Serial Number before inserting.
 * 3. File Upload: Handles asset images securely via `upload_handler.php`.
 * 4. Prepared Statements: Used for the INSERT query to prevent SQL Injection.
 */
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';
require_once 'upload_handler.php';

// Access Control
if ($_SESSION['access_level'] === 'View-Only') {
    die('<div class="container"><div class="alert alert-error">Access Denied: You do not have permission to add assets.</div></div>');
}

$error = '';
$success = '';

// Default values for form preservation
$name = '';
$description = '';
$serial_number = '';
$category = '';
$status = 'Active';
$purchase_date = date('Y-m-d');
$price_npr = '';
$quantity = 1;
$department = $_SESSION['department'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Verify CSRF
    // (Assuming hidden input name='csrf_token')
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        die("Security Validation Failed (CSRF).");
    }

    // 2. Capture and Sanitise Input
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $serial_number = trim($_POST['serial_number']);
    $category = $_POST['category'];
    $status = $_POST['status'];
    $purchase_date = $_POST['purchase_date'];
    $price_npr = $_POST['price_npr'];
    $quantity = $_POST['quantity']; // New field

    // Admin override for department
    if ($_SESSION['access_level'] === 'Admin' && !empty($_POST['department'])) {
        $department = $_POST['department'];
    }

    // 3. Validation
    if (empty($name) || empty($serial_number) || empty($category)) {
        $error = "Name, Serial Number, and Category are required.";
    } elseif (!validatePriceNPR($price_npr)) {
        $error = "Price must be a valid non-negative number.";
    } elseif (!validateStockQuantity($quantity)) {
        $error = "Quantity must be a valid non-negative integer.";
    } else {
        // Image Upload
        $image_path = null;
        try {
            if (!empty($_FILES['image']['name'])) {
                $image_path = upload_image($_FILES['image']);
            }
        } catch (Exception $e) {
            $error = "Image Error: " . $e->getMessage();
        }

        if (empty($error)) {
            // Duplicate Check
            $stmt = $pdo->prepare("SELECT asset_id FROM assets WHERE serial_number = ?");
            $stmt->execute([$serial_number]);
            if ($stmt->rowCount() > 0) {
                $error = "Serial Number already exists.";
            } else {
                // Insert
                $sql = "INSERT INTO assets (name, description, serial_number, category, department, status, purchase_date, price_npr, quantity, image_path) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);

                try {
                    $stmt->execute([$name, $description, $serial_number, $category, $department, $status, $purchase_date, $price_npr, $quantity, $image_path]);
                    $success = "Asset added successfully!";

                    // Reset form on success
                    $name = $description = $serial_number = $category = $price_npr = '';
                    $quantity = 1;
                    // Keep Department and Date for convenience
                } catch (PDOException $e) {
                    $error = "Database Error: " . $e->getMessage();
                }
            }
        }
    }
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title">Add New Asset</h2>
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
                <input type="text" id="name" name="name" value="<?php echo h($name); ?>" required
                    placeholder="e.g. Dell Laptop">
            </div>
            <div class="form-group" style="flex: 1;">
                <label for="serial_number">Serial Number *</label>
                <input type="text" id="serial_number" name="serial_number" value="<?php echo h($serial_number); ?>"
                    required placeholder="e.g. SN-12345">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"
                placeholder="Enter asset details..."><?php echo h($description); ?></textarea>
        </div>

        <div class="flex gap-4 mb-4">
            <div class="form-group" style="flex: 1;">
                <label for="category">Category *</label>
                <input type="text" id="category" name="category" list="category_list"
                    value="<?php echo h($category); ?>" required placeholder="Select or type...">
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
                <input type="number" id="price_npr" name="price_npr" value="<?php echo h($price_npr); ?>" step="0.01"
                    min="0" required placeholder="0.00">
                <small class="text-muted">Enter price in Nepalese Rupees</small>
            </div>
            <div class="form-group" style="flex: 2;">
                <label for="quantity">Quantity & Availability *</label>
                <div style="display: flex; align-items: flex-start; gap: 1.5rem; background: var(--bg-main); padding: 0.75rem; border-radius: var(--radius); border: 1px solid var(--border-color);">
                    <div style="flex: 1;">
                        <input type="number" id="quantity" name="quantity" value="<?php echo h($quantity); ?>" min="0"
                            step="1" required style="margin-bottom: 5px;">
                        <small class="text-muted">Numerical count</small>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 5px;">
                        <label
                            style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin: 0; font-size: 0.85rem; color: var(--text-primary);">
                            <input type="radio" id="status_in" name="stock_toggle" value="1" <?php echo $quantity > 0 ? 'checked' : ''; ?>
                                style="width: auto;" onclick="document.getElementById('quantity').value = (document.getElementById('quantity').value > 0 ? document.getElementById('quantity').value : 1)"> In Stock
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
                document.getElementById('quantity').addEventListener('input', function() {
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
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
            <small class="text-muted">Max size: 2MB. Allowed: JPG, PNG, GIF.</small>
        </div>

        <div class="mt-4 flex justify-between" style="align-items: center;">
            <a href="index.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Asset</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>