<?php
/**
 * SECURITY HELPERS
 * Purpose: This file provides functions to protect the app from common web attacks.
 * Features: CSRF protection, XSS prevention, and access control.
 * 
 * VIVA EXPLANATION:
 * 1. CSRF (Cross-Site Request Forgery): Prevents attackers from submitting forms on behalf of users.
 * 2. XSS (Cross-Site Scripting): Prevents attackers from injecting malicious Javascript.
 * 3. Auth Checks: Centralizes logic to ensure users are logged in and have correct permissions.
 */

require_once __DIR__ . '/session.php';

// Generate CSRF Token
// CSRF = Cross-Site Request Forgery. This token ensures forms are submitted by real users.
function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF Token
// Checks if the token from the form matches the one saved in the user's session.
function verify_csrf_token($token)
{
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("Security Error: Invalid or expired CSRF Token. Please refresh.");
    }
    return true;
}

// Sanitize Output (h function)
// Prevents XSS (Cross-Site Scripting) by converting special characters like < and > into safe text.
function h($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Check Authentication
// Ensures only logged-in users can access internal pages.
function check_auth()
{
    if (!isset($_SESSION['user_id'])) {
        $login_url = defined('BASE_URL') ? BASE_URL . 'index.php' : '/assets-management-system-2.0/index.php';
        header("Location: $login_url");
        exit();
    }
}

// Check Admin Access
// Restricts admin pages to users with the 'Admin' access level.
function check_admin()
{
    check_auth();
    if ($_SESSION['access_level'] !== 'Admin') {
        die("Access Denied: You do not have administrator permissions.");
    }
}

// Check Department Access
// Multi-tenant check: Admin can see all, others only see their own department's data.
function check_department_access($asset_department)
{
    check_auth();
    $user_dept = $_SESSION['department'];
    $role = $_SESSION['access_level'];

    // Admin always has access
    if ($role === 'Admin') {
        return true;
    }

    // Regular users must match the asset's department
    if ($user_dept === $asset_department) {
        return true;
    }

    die("Access Denied: You cannot manage assets outside of your department.");
}
?>