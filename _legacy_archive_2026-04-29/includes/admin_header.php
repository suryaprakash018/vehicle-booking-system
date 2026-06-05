<?php
if (!isset($page_title)) {
    $page_title = 'Admin Panel';
}

if (!isset($base_path)) {
    $base_path = '../';
}

require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>style/main.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header admin-header">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="tagline">Manage vehicles, users and bookings</p>
            </div>
            <nav class="nav-links">
                <?php if (is_admin_logged_in()) { ?>
                    <a href="<?php echo $base_path; ?>admin/index.php">Dashboard</a>
                    <a href="<?php echo $base_path; ?>admin/vehicles.php">Vehicles</a>
                    <a href="<?php echo $base_path; ?>admin/bookings.php">Bookings</a>
                    <a href="<?php echo $base_path; ?>admin/users.php">Users</a>
                    <a href="<?php echo $base_path; ?>admin/logout.php">Logout</a>
                <?php } else { ?>
                    <a href="<?php echo $base_path; ?>index.php">Home</a>
                    <a href="<?php echo $base_path; ?>vehicles.php">Vehicles</a>
                    <a href="<?php echo $base_path; ?>admin/login.php">Admin Login</a>
                <?php } ?>
            </nav>
        </header>
        <main class="content-area">
