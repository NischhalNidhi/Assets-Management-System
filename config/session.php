<?php
// Config: Secure Session Handling
// Must be included before any output

// Set session cookie parameters for security
// Lifetime: 0 (until browser closed), Path: /, Domain: null (current), Secure: false (for localhost), HttpOnly: true
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false, // Set to true if using HTTPS
    'httponly' => true, // JavaScript cannot access the session cookie
    'samesite' => 'Strict'
]);

// Start the session
session_start();

// Regenerate session ID periodically to prevent session fixation
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if (time() - $_SESSION['CREATED'] > 1800) {
    // Generate new session ID every 30 minutes
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}
?>