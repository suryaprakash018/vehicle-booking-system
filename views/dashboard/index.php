<?php
$totalBookings = (int) ($summary['total'] ?? 0);
$pendingCount = (int) ($summary['pending_count'] ?? 0);
$confirmedCount = (int) ($summary['confirmed_count'] ?? 0);
$completedCount = (int) ($summary['completed_count'] ?? 0);
$activeCount = $pendingCount + $confirmedCount;
?>
<section class="content-card mb-4">
    <div class="row g-4 align-items-end">
        <div class="col-lg-7">
            <span class="section-kicker">My dashboard</span>
            <h1 class="section-title mb-2">Welcome back, <?= e((string) (current_user()['name'] ?? 'Rider')) ?>.</h1>
            <p class="text-secondary mb-0">Track request progress, upcoming dates, and completed trips from one place.</p>
        </div>
        <div class="col-lg-5">
            <div class="hero-dashboard-card dashboard-highlight">
                <p class="dashboard-highlight-label">Open activity</p>
                <div class="d-flex justify-content-between align-items-end gap-3">
                    <h2><?= e((string) $activeCount) ?></h2>
                    <span class="badge rounded-pill <?= e($activeCount > 0 ? 'badge-soft-warning' : 'badge-soft-success') ?>">
                        <?= e($activeCount > 0 ? 'Needs attention' : 'All clear') ?>
                    </span>
                </div>
                <p class="dashboard-highlight-note mb-0">Pending and confirmed trips stay visible here so you always know what still needs action.</p>
            </div>
        </div>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card h-100">
            <p>Total Bookings</p>
            <h2><?= e((string) $totalBookings) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card h-100">
            <p>Pending</p>
            <h2><?= e((string) $pendingCount) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card h-100">
            <p>Confirmed</p>
            <h2><?= e((string) $confirmedCount) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card h-100">
            <p>Completed</p>
            <h2><?= e((string) $completedCount) ?></h2>
        </div>
    </div>
</section>

<section class="content-card">
    <div class="section-header mb-4">
        <div>
            <span class="section-kicker">Booking history</span>
            <h2 class="section-title mb-1">Your reservations</h2>
            <p class="text-secondary mb-0">Pickup dates, totals, and booking status updates are listed here.</p>
        </div>
        <a href="<?= e(base_url('vehicles.php')) ?>" class="btn btn-brand">Book another vehicle</a>
    </div>

    <?php if ($bookings !== []): ?>
        <div class="table-responsive">
            <table class="table align-middle booking-table">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Pickup</th>
                        <th>Return</th>
                        <th>Location</th>
                        <th>Days</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>
                                <strong><?= e($booking['vehicle_name']) ?></strong>
                                <div class="text-secondary small"><?= e($booking['brand']) ?> &middot; <?= e($booking['vehicle_no']) ?></div>
                            </td>
                            <td><?= e(format_date((string) $booking['pickup_date'])) ?></td>
                            <td><?= e(format_date((string) $booking['return_date'])) ?></td>
                            <td><?= e($booking['pickup_location']) ?></td>
                            <td><?= e((string) $booking['total_days']) ?></td>
                            <td><?= e(currency($booking['total_amount'])) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= e(booking_status_class((string) $booking['status'])) ?>">
                                    <?= e(normalize_booking_status((string) $booking['status'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-card text-center">
            <h3 class="h5">No bookings yet.</h3>
            <p class="text-secondary mb-3">Start with the fleet catalog and your first reservation will appear here.</p>
            <a href="<?= e(base_url('vehicles.php')) ?>" class="btn btn-brand">Explore Vehicles</a>
        </div>
    <?php endif; ?>
</section>
