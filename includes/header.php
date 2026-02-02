<?php
/**
 * GLOBAL HEADER
 * Purpose: This file is included at the top of every page. It handles:
 * 1. Session security check (must be logged in)
 * 2. Visual layout (HTML <head>, Sidebar Navigation)
 * 3. Dynamic active links (highlights the current page in nav)
 * 
 * Layout: Left Sidebar + Main Content Area (matching reference image)
 */
require_once __DIR__ . '/../config/security.php';

// Security: Automatically check if user is logged in for every page that includes this header.
check_auth();

// Store session data in local variables for easier use in HTML below.
$user_department = $_SESSION['department'];
$user_role = $_SESSION['access_level'];

// Get current filename (e.g., dashboard.php) used to highlight the active menu item.
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management System</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>

<body>
    <!-- App Layout: Sidebar + Main Content -->
    <div class="app-layout">

        <!-- LEFT SIDEBAR (Navigation - matching reference image) -->
        <aside class="sidebar">
            <!-- Logo & Brand -->
            <div class="sidebar-header">
                <a href="<?php echo BASE_URL; ?>dashboard.php" class="sidebar-brand" style="justify-content: center;">
                    <img src="<?php echo BASE_URL; ?>assets/img/logo.png" alt="Logo" class="sidebar-logo"
                        style="height: 48px; width: auto;">
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar-nav">
                <a href="<?php echo BASE_URL; ?>dashboard.php"
                    class="sidebar-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24">
                        <path
                            d="M4 11h5V5H4v6zm0 7h5v-6H4v6zm6 0h5v-6h-5v6zm6 0h5v-6h-5v6zm-6-7h5V5h-5v6zm6-6v6h5V5h-5z" />
                    </svg>
                    Dashboard
                </a>
                <a href="<?php echo BASE_URL; ?>assets/index.php"
                    class="sidebar-link <?php echo ($current_page === 'index.php' && strpos($_SERVER['REQUEST_URI'], '/assets/') !== false) ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24">
                        <path
                            d="M21 16.5l-9-5-9 5v-11l9-5 9 5v11zm-9-13.5l-7.5 4.2 7.5 4.2 7.5-4.2-7.5-4.2zm-7.5 6l7.5 4.2 7.5-4.2v9l-7.5 4.2-7.5-4.2v-9z" />
                    </svg>
                    Assets
                </a>
                <a href="<?php echo BASE_URL; ?>search/index.php"
                    class="sidebar-link <?php echo ($current_page === 'index.php' && strpos($_SERVER['REQUEST_URI'], '/search/') !== false) ? 'active' : ''; ?>">
                    <svg class="nav-icon" viewBox="0 0 24 24">
                        <path
                            d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                    </svg>
                    Search
                </a>
                <?php if ($user_role === 'Admin'): ?>
                    <a href="<?php echo BASE_URL; ?>admin/index.php"
                        class="sidebar-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) ? 'active' : ''; ?>">
                        <svg class="nav-icon" viewBox="0 0 24 24">
                            <path
                                d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 0 0 .12-.61l-1.92-3.32a.488.488 0 0 0-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 0 0-.48-.41h-3.84a.484.484 0 0 0-.48.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58a.49.49 0 0 0-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.27.41.48.41h3.84c.24 0 .44-.17.48-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z" />
                        </svg>
                        Admin Panel
                    </a>
                <?php endif; ?>
            </nav>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content">

            <!-- Top Bar with User Profile (right side) -->
            <header class="top-bar">
                <div class="top-bar-spacer"></div>

                <!-- User Profile & Logout (matching reference image) -->
                <div class="user-section">
                    <!-- User Profile Card -->
                    <div class="user-profile">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <div class="user-details">
                            <span class="user-name"><?php echo h($_SESSION['username']); ?></span>
                            <span class="user-role"><?php echo h($user_role); ?></span>
                        </div>
                    </div>

                    <!-- Logout Link (separate from profile) -->
                    <a href="<?php echo BASE_URL; ?>logout.php" class="logout-btn">
                        ↪ Log out
                    </a>
                </div>
            </header>

            <!-- Page Content Container -->
            <div class="page-content">