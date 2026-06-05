<?php $activeLoad = (int) $pendingCount + (int) $confirmedCount; ?>
<section class="content-card mb-4">
    <div class="row g-4 align-items-end">
        <div class="col-xl-7">
            <span class="section-kicker">Operations overview</span>
            <h2 class="section-title mb-2">Fleet, bookings, and customer activity in one place.</h2>
            <p class="text-secondary mb-0">Monitor demand, review requests, and keep inventory accurate from a single admin workspace.</p>
        </div>
        <div class="col-xl-5">
            <div class="d-flex gap-2 flex-wrap justify-content-xl-end">
                <a href="<?= e(base_url('admin/vehicles.php')) ?>" class="btn btn-outline-dark">Manage Vehicles</a>
                <a href="<?= e(base_url('admin/bookings.php')) ?>" class="btn btn-brand">Review Bookings</a>
            </div>
        </div>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card h-100">
            <p>Total Vehicles</p>
            <h2><?= e((string) $vehicleCount) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card h-100">
            <p>Total Bookings</p>
            <h2><?= e((string) $bookingCount) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card h-100">
            <p>Pending Requests</p>
            <h2><?= e((string) $pendingCount) ?></h2>
        </div>
    </div>
    <div class="col-sm-6 col-xxl-3">
        <div class="metric-card h-100">
            <p>Confirmed Trips</p>
            <h2><?= e((string) $confirmedCount) ?></h2>
        </div>
    </div>
</section>

<section class="content-card">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="section-header mb-4">
                <div>
                    <span class="section-kicker">Recent activity</span>
                    <h2 class="section-title mb-0">Latest bookings</h2>
                </div>
                <a href="<?= e(base_url('admin/bookings.php')) ?>" class="btn btn-outline-dark">All bookings</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle booking-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Pickup</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentBookings !== []): ?>
                            <?php foreach ($recentBookings as $booking): ?>
                                <tr>
                                    <td><?= e($booking['user_name']) ?></td>
                                    <td>
                                        <strong><?= e($booking['vehicle_name']) ?></strong>
                                        <div class="text-secondary small"><?= e($booking['vehicle_type']) ?></div>
                                    </td>
                                    <td><?= e(format_date((string) $booking['pickup_date'])) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= e(booking_status_class((string) $booking['status'])) ?>">
                                            <?= e(normalize_booking_status((string) $booking['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= e(currency($booking['total_amount'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">No bookings have been created yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-side-panel h-100">
                <span class="section-kicker">System metrics</span>
                <h2 class="h4 mb-3">Current booking pressure</h2>
                <div class="mini-metric-list">
                    <div>
                        <span>Registered users</span>
                        <strong><?= e((string) $userCount) ?></strong>
                    </div>
                    <div>
                        <span>Fleet entries</span>
                        <strong><?= e((string) $vehicleCount) ?></strong>
                    </div>
                    <div>
                        <span>Active load</span>
                        <strong><?= e((string) $activeLoad) ?></strong>
                    </div>
                </div>
                <p class="text-secondary small mb-0">Use the sidebar to update inventory, review customer records, and keep request handling moving.</p>
            </div>
        </div>
    </div>
</section>
