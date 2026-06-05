<?php $todayLabel = date('d M'); ?>
<section class="hero-surface mb-4 mb-lg-5">
    <div class="row g-4 g-xl-5 align-items-stretch">
        <div class="col-lg-7">
            <div class="hero-copy h-100">
                <span class="section-kicker">Vehicle booking platform</span>
                <p class="hero-eyebrow">RideReserve / Fleet catalog and reservations</p>
                <h1 class="hero-title">Reserve the right vehicle in minutes.</h1>
                <p class="hero-lead mb-4">Search the fleet, compare rates, and send booking requests through one fast workflow.</p>

                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-brand btn-lg" href="<?= e(base_url('vehicles.php')) ?>">Browse Vehicles</a>
                    <?php if (user_signed_in()): ?>
                        <a class="btn btn-outline-dark btn-lg" href="<?= e(base_url('my_bookings.php')) ?>">Open My Dashboard</a>
                    <?php else: ?>
                        <a class="btn btn-outline-dark btn-lg" href="<?= e(base_url('register.php')) ?>">Create Account</a>
                    <?php endif; ?>
                </div>

                <div class="hero-stat-strip mt-4">
                    <div class="hero-stat-chip">
                        <strong><?= e((string) $vehicleCount) ?></strong>
                        <span>Vehicles live</span>
                    </div>
                    <div class="hero-stat-chip">
                        <strong><?= e((string) $bookingCount) ?></strong>
                        <span>Requests logged</span>
                    </div>
                    <div class="hero-stat-chip">
                        <strong><?= e((string) $userCount) ?></strong>
                        <span>Registered riders</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="hero-panel">
                <div class="hero-panel-header">
                    <div>
                        <p class="hero-panel-kicker">Today&apos;s operations</p>
                        <h2 class="h4 mb-0">Live booking snapshot</h2>
                    </div>
                    <span class="hero-panel-date"><?= e($todayLabel) ?></span>
                </div>

                <div class="hero-metric-grid">
                    <div class="hero-metric">
                        <p>Fleet Size</p>
                        <h2><?= e((string) $vehicleCount) ?></h2>
                    </div>
                    <div class="hero-metric">
                        <p>Bookings</p>
                        <h2><?= e((string) $bookingCount) ?></h2>
                    </div>
                    <div class="hero-metric hero-metric-wide">
                        <div>
                            <p>Active Riders</p>
                            <h2><?= e((string) $userCount) ?></h2>
                        </div>
                        <span class="badge rounded-pill badge-soft-success">System online</span>
                    </div>
                </div>

                <div class="ops-list mt-4">
                    <div>
                        <strong>Search live inventory</strong>
                        <span>Browse available vehicles with pricing, seating, and transmission details up front.</span>
                    </div>
                    <div>
                        <strong>Send reservation requests</strong>
                        <span>Pickup dates, return dates, and pricing stay structured before the request is submitted.</span>
                    </div>
                    <div>
                        <strong>Track status changes</strong>
                        <span>Customers and admins both work from the same booking timeline.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="row g-4 mb-4 mb-lg-5">
    <div class="col-md-4">
        <div class="feature-card h-100">
            <span class="feature-index">01</span>
            <h2 class="h5">Browse by vehicle type</h2>
            <p class="mb-0">Filter the fleet by category, price range, and availability before you book.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card h-100">
            <span class="feature-index">02</span>
            <h2 class="h5">Submit structured requests</h2>
            <p class="mb-0">Trip dates, pickup location, and estimated totals stay clear from the first step.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card h-100">
            <span class="feature-index">03</span>
            <h2 class="h5">Track every approval</h2>
            <p class="mb-0">Booking status updates and vehicle availability stay visible on both sides of the system.</p>
        </div>
    </div>
</section>

<?php
$inventoryTitle = 'Featured Vehicles';
$inventorySubtitle = 'Popular vehicles available for upcoming trips.';
$inventoryAction = base_url('index.php');
$inventoryFilters = $filters;
$inventoryTypes = $types;
$inventoryButtonHref = base_url('vehicles.php');
$inventoryButtonLabel = 'View Full Catalog';
$inventoryResultText = count($featuredVehicles) . ' featured vehicle(s) available today.';
require ROOT_PATH . '/views/partials/inventory-toolbar.php';
?>

<section class="row g-4 inventory-grid mb-4 mb-lg-5">
    <?php if ($featuredVehicles !== []): ?>
        <?php foreach ($featuredVehicles as $vehicle): ?>
            <div class="col-md-6 col-xl-4">
                <?php $ctaText = 'Book Now'; require ROOT_PATH . '/views/partials/vehicle-card.php'; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="empty-card text-center inventory-empty-state">
                <h3 class="h5">No featured vehicles matched the current filters.</h3>
                <p class="text-secondary mb-3">Try a wider price range or reset the filters to see the full featured list.</p>
                <a href="<?= e(base_url('index.php')) ?>" class="btn btn-outline-dark">Reset filters</a>
            </div>
        </div>
    <?php endif; ?>
</section>
