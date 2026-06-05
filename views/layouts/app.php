<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e((string) $title) ?> | <?= e((string) config('name', 'RideReserve')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body class="app-body">
    <div class="page-gradient"></div>
    <div class="page-grid"></div>
    <header class="site-topbar">
        <nav class="navbar navbar-expand-lg py-3 py-lg-4">
            <div class="container">
                <a class="navbar-brand brand-mark" href="<?= e(base_url('index.php')) ?>">
                    <span class="brand-mark-badge">RR</span>
                    <span>
                        <strong>RideReserve</strong>
                        <small>Vehicle booking platform</small>
                    </span>
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link <?= route_is('home') ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= route_is('vehicles', 'book') ? 'active' : '' ?>" href="<?= e(base_url('vehicles.php')) ?>">Vehicles</a>
                        </li>
                        <?php if (user_signed_in()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= route_is('dashboard') ? 'active' : '' ?>" href="<?= e(base_url('my_bookings.php')) ?>">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-link nav-cta text-decoration-none" href="<?= e(base_url('logout.php')) ?>">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link <?= route_is('register') ? 'active' : '' ?>" href="<?= e(base_url('register.php')) ?>">Register</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-brand nav-cta text-decoration-none" href="<?= e(base_url('login.php')) ?>">Login</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-dark ms-lg-2" href="<?= e(base_url('admin/login.php')) ?>">Admin</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="site-main py-4 py-lg-5">
        <div class="container">
            <?php require ROOT_PATH . '/views/partials/flash.php'; ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="site-footer py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <p class="footer-kicker">RideReserve</p>
                    <h2 class="h4 mb-3">Reserve the right vehicle without the back-and-forth.</h2>
                    <p class="text-secondary mb-0">Browse availability, send booking requests, and track trip status from one dashboard.</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h3 class="footer-heading">Customer Flow</h3>
                    <ul class="list-unstyled footer-links mb-0">
                        <li><a href="<?= e(base_url('index.php')) ?>">Home</a></li>
                        <li><a href="<?= e(base_url('vehicles.php')) ?>">Fleet Catalog</a></li>
                        <li><a href="<?= e(base_url('my_bookings.php')) ?>">My Bookings</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <h3 class="footer-heading">Operations</h3>
                    <p class="text-secondary mb-0">Admins review requests, manage availability, and keep the fleet ready for the next trip.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('js/app.js')) ?>"></script>
</body>
</html>
