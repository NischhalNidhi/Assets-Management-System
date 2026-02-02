<?php
/**
 * DB CONNECTION
 * Purpose: Establishes a secure connection to the MySQL database.
 * 
 * VIVA EXPLANATION:
 * 1. Uses PDO (PHP Data Objects) for database access.
 * 2. PDO is safer than old 'mysql_' functions because it supports Prepared Statements natively.
 * 3. We use a 'try-catch' block to handle connection errors gracefully.
 * 4. We auto-detect the environment (Localhost vs College Server) to use the correct settings automatically.
 * 5. Defines BASE_URL to ensure images and CSS load correctly on all servers.
 */

// 1. DEFINE BASE FOLDER
// This helps PHP find the correct path for CSS and Images, even on servers like Herald College.
$script_path = $_SERVER['SCRIPT_NAME']; // e.g., /~user/folder/index.php
$folder_name = 'assets-management-system-2.0';
$pos = strpos($script_path, $folder_name);

if ($pos !== false) {
    $base_path = substr($script_path, 0, $pos + strlen($folder_name));
    define('BASE_URL', rtrim($base_path, '/') . '/');
} else {
    // Fallback if folder name changes
    define('BASE_URL', '/');
}

// 1. AUTO-DETECT ENVIRONMENT
// We check the server name to decide which database credentials to use.
if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    // LOCALHOST (XAMPP Settings)
    $db_creds = [
        'host' => 'localhost',
        'name' => 'asset_management_system',
        'user' => 'root',
        'pass' => ''
    ];
} else {
    // LIVE SERVER (np03cy4a240003 Settings)
    // We store two passwords to try: the changed one and the default one.
    $db_creds = [
        'host' => 'localhost',
        'name' => 'np03cy4a240003',
        'user' => 'np03cy4a240003',
        'pass' => '10nis10nis10',       // Primary: Your changed password
        'fallback_pass' => 'BNx94VBJd5' // Fallback: Your default password
    ];
}

// Function to safely create a PDO connection
function attemptConnection($host, $name, $user, $pass)
{
    $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    return new PDO($dsn, $user, $pass, $options);
}

try {
    // 2. CREATE CONNECTION
    // This part is designed to be extremely "resilient" for college servers.
    $worked = false;
    $possible_hosts = ['localhost', '127.0.0.1'];
    $possible_passes = [
        $db_creds['pass'],
        isset($db_creds['fallback_pass']) ? $db_creds['fallback_pass'] : null
    ];

    foreach ($possible_hosts as $h) {
        foreach ($possible_passes as $p) {
            if ($p === null)
                continue;
            try {
                $pdo = attemptConnection($h, $db_creds['name'], $db_creds['user'], $p);
                // If we reach here, it worked!
                $db_creds['host'] = $h;
                $db_creds['pass'] = $p;
                $worked = true;
                break 2; // Break both loops
            } catch (PDOException $e) {
                // Save the error in case everything fails
                $last_error = $e;
                continue;
            }
        }
    }

    if (!$worked) {
        throw $last_error;
    }

    // Define constants based on what actually worked
    define('DB_HOST', $db_creds['host']);
    define('DB_NAME', $db_creds['name']);
    define('DB_USER', $db_creds['user']);
    define('DB_PASS', $db_creds['pass']);

} catch (PDOException $e) {
    // 3. ERROR HANDLING
    // If connection fails, show a clean message.
    // Logic: If on localhost, mention XAMPP. If on live, show a general error.
    $env = ($_SERVER['SERVER_NAME'] === 'localhost') ? "LOCAL (XAMPP)" : "LIVE SERVER";
    $error_msg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');

    echo "<div style='background: #fee2e2; color: #991b1b; padding: 20px; border-radius: 8px; border: 1px solid #fecaca; font-family: sans-serif; max-width: 600px; margin: 40px auto;'>";
    echo "<h2 style='margin-top: 0;'>Database Connection Failed</h2>";
    echo "<p>Environment: <strong>$env</strong></p>";
    echo "<p>Error: <code>$error_msg</code></p>";
    echo "<hr style='border: 0; border-top: 1px solid #fecaca;'>";
    echo "<p style='font-size: 0.9em;'><strong>Troubleshooting:</strong><br>";
    if ($env === "LOCAL (XAMPP)") {
        echo "- Ensure XAMPP MySQL is running.<br>";
        echo "- Ensure database 'asset_management_system' exists.<br>";
        echo "- Check if your 'root' user has a password (leave empty if not).";
    } else {
        echo "- Ensure you have imported the database.sql in phpMyAdmin.<br>";
        echo "- Verify the credentials provided by the college.";
    }
    echo "</p></div>";
    die();
}
?>