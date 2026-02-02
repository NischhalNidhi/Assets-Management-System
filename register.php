<?php
/**
 * REGISTRATION PAGE
 * Purpose: Allows new users to request access to the system.
 * 
 * VIVA EXPLANATION:
 * 1. Collects user details via a secure form.
 * 2. Checks for duplicate Usernames or Emails first.
 * 3. Hashes the password using `password_hash()` BEFORE storing it. This is critical for security.
 * 4. Sets account status to 'Pending' so an Administrator must approve it manually.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/security.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Check if registration form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $department = $_POST['department'];
    $access_level = $_POST['access_level'];

    // Input Validation: Ensure all data is provided and correct
    if (empty($username) || empty($full_name) || empty($email) || empty($password) || empty($department)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if username already exists to prevent duplicates
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->rowCount() > 0) {
            $error = "Username already taken.";
        } else {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $error = "Email already registered.";
            } else {
                // Password Security: Hash the password before saving it
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert User (Status: Pending) - Admin must approve later
                $sql = "INSERT INTO users (username, full_name, email, password, department, access_level, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
                $stmt = $pdo->prepare($sql);

                if ($stmt->execute([$username, $full_name, $email, $hashed_password, $department, $access_level])) {
                    $success = "Account created successfully! Please wait for admin approval.";
                } else {
                    $error = "Something went wrong during registration. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Asset Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card" style="max-width: 480px;">
            <img src="assets/img/logo.png" alt="System Logo" class="auth-logo">
            <p class="auth-subtitle">Create your account to get started</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo h($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo h($success); ?></div>
                <div class="auth-footer">
                    <a href="index.php" class="auth-link">Back to Login</a>
                </div>
            <?php else: ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required placeholder="Real Name">
                    </div>

                    <div class="form-group">
                        <label for="username">Username (Login ID)</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="your.name@university.edu">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="HR">HR</option>
                            <option value="IT">IT</option>
                            <option value="Finance">Finance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="access_level">Requested Access Level</label>
                        <select id="access_level" name="access_level" required>
                            <option value="Staff">Regular Staff (View/Add Assets)</option>
                            <option value="Department Head">Department Head (Manage Dept Assets)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Register</button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="index.php" class="auth-link">Login here</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>