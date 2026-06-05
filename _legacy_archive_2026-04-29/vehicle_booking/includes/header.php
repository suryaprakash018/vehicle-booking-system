<?php
if (!isset($page_title)) {
    $page_title = 'RideReserve';
}

if (!isset($base_path)) {
    $base_path = '';
}

require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>style/main.css?v=2">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="brand-block">
                <span class="brand-kicker">Clean vehicle reservations</span>
                <h1>RideReserve</h1>
                <p class="tagline">Browse vehicles, book in minutes, and manage reservations with a simpler and cleaner interface.</p>
            </div>
            <nav class="nav-links">
                <a href="<?php echo $base_path; ?>index.php">Home</a>
                <a href="<?php echo $base_path; ?>vehicles.php">Vehicles</a>
                <?php if (is_user_logged_in()) { ?>
                    <a href="<?php echo $base_path; ?>my_bookings.php">My Bookings</a>
                    <a href="<?php echo $base_path; ?>logout.php">Logout</a>
                <?php } else { ?>
                    <a href="<?php echo $base_path; ?>register.php">Register</a>
                    <a href="<?php echo $base_path; ?>login.php">Login</a>
                <?php } ?>
                <a class="nav-accent" href="<?php echo $base_path; ?>admin/login.php">Admin</a>
            </nav>
        </header>
        <main class="content-area">


