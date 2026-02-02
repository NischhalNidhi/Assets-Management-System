<?php
/**
 * LOGIN PAGE
 * Purpose: This is the entry point of the application. It handles user authentication.
 * 
 * VIVA EXPLANATION:
 * 1. Checks if user is already logged in (redirects if so).
 * 2. Accepts POST request with username and password.
 * 3. Verifies CSRF token to prevent cross-site attacks.
 * 4. Queries database for the user.
 * 5. Verifies password using `password_verify()` (BCRYPT).
 * 6. Checks if account is Active/Approved.
 * 7. Starts a secure session upon success.
 */

// Include database connection (PDO)
require_once __DIR__ . '/config/db.php';
// Include security helper functions (CSRF, XSS, Session)
require_once __DIR__ . '/config/security.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. CSRF Protection Check
    // Ensures the form submission comes from our own site, not a malicious third party.
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        die("Security Error: Invalid CSRF Token. Please refresh the page.");
    }

    // 2. Input Sanitization
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Basic Input Validation
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // 3. Database Query (Prepared Statement)
        // Vulnerability Fix: SQL Injection
        // We use prepared statements (?) instead of injecting variables directly.
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // 4. Password Verification
        // functionality: password_verify hashes the input password and checks it against the stored hash.
        if ($user && password_verify($password, $user['password'])) {

            // Check status: Accounts must be 'Approved' by an admin
            if ($user['status'] === 'Pending') {
                $error = "Your account is pending approval by an administrator.";
            } elseif ($user['status'] === 'Rejected') {
                $error = "Your account request was rejected. Contact Admin.";
            } else {
                // Login Success: Save user info into the Session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['department'] = $user['department'];
                $_SESSION['access_level'] = $user['access_level'];

                // Regenerate session ID to prevent Session Fixation attacks
                session_regenerate_id(true);

                header("Location: dashboard.php");
                exit();
            }
        } else {
            // Friendly error message for security (don't reveal if it was the user or pass that failed)
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Asset Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <img src="assets/img/logo.png" alt="System Logo" class="auth-logo">
            <p class="auth-subtitle">Secure Asset Tracking & Management</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo h($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <!-- CSRF Token Hidden Field -->
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <div class="auth-footer">
                <p>New user? <a href="register.php" class="auth-link">Create an account</a></p>
            </div>
        </div>
    </div>
</body>

</html>