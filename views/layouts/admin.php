<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e((string) $title) ?> | <?= e((string) config('name', 'RideReserve')) ?> Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body class="admin-body">
    <div class="page-gradient"></div>
    <div class="page-grid"></div>
    <?php if (admin_signed_in()): ?>
        <div class="admin-shell">
            <aside class="admin-sidebar">
                <a class="admin-brand text-decoration-none" href="<?= e(base_url('admin/index.php')) ?>">
                    <span class="brand-mark-badge">RR</span>
                    <span>
                        <strong>RideReserve</strong>
                        <small>Operations console</small>
                    </span>
                </a>

                <div class="admin-profile-card">
                    <p class="text-uppercase small text-secondary mb-2">Signed in as</p>
                    <h2 class="h5 mb-1"><?= e((string) (current_admin()['name'] ?? 'Admin')) ?></h2>
                    <p class="text-secondary small mb-0"><?= e((string) (current_admin()['username'] ?? 'administrator')) ?></p>
                </div>

                <nav class="nav flex-column admin-nav">
                    <a class="nav-link <?= route_is('admin.dashboard') ? 'active' : '' ?>" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
                    <a class="nav-link <?= route_is('admin.vehicles') ? 'active' : '' ?>" href="<?= e(base_url('admin/vehicles.php')) ?>">Vehicles</a>
                    <a class="nav-link <?= route_is('admin.bookings') ? 'active' : '' ?>" href="<?= e(base_url('admin/bookings.php')) ?>">Bookings</a>
                    <a class="nav-link <?= route_is('admin.users') ? 'active' : '' ?>" href="<?= e(base_url('admin/users.php')) ?>">Users</a>
                    <a class="nav-link" href="<?= e(base_url('admin/logout.php')) ?>">Logout</a>
                </nav>

                <div class="admin-sidebar-note">
                    <p class="mb-2">Need the customer view?</p>
                    <a href="<?= e(base_url('index.php')) ?>" class="text-decoration-none">Open the public site</a>
                </div>
            </aside>

            <div class="admin-content-wrap">
                <header class="admin-topbar">
                    <div>
                        <p class="text-uppercase small text-secondary mb-1">Operations Console</p>
                        <h1 class="h3 mb-0"><?= e((string) $title) ?></h1>
                    </div>
                    <a class="btn btn-outline-dark" href="<?= e(base_url('index.php')) ?>">Public Site</a>
                </header>

                <main class="admin-main-content">
                    <?php require ROOT_PATH . '/views/partials/flash.php'; ?>
                    <?= $content ?>
                </main>
            </div>
        </div>
    <?php else: ?>
        <main class="admin-auth-screen">
            <div class="container py-5">
                <?php require ROOT_PATH . '/views/partials/flash.php'; ?>
                <?= $content ?>
            </div>
        </main>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('js/app.js')) ?>"></script>
</body>
</html>
