<section class="content-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="section-kicker">Reservation pipeline</span>
            <h2 class="section-title mb-1">Manage Bookings</h2>
            <p class="text-secondary mb-0">Search customer requests and move each booking through the right status.</p>
        </div>
    </div>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="get" class="row g-3">
        <div class="col-md-6">
            <label for="search" class="form-label">Search</label>
            <input type="text" class="form-control" id="search" name="search" value="<?= e((string) $filters['search']) ?>" placeholder="Customer, email, vehicle or vehicle number">
        </div>
        <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="">All statuses</option>
                <?php foreach (booking_status_options() as $status): ?>
                    <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-dark w-100">Filter</button>
        </div>
    </form>
</section>

<section class="content-card">
    <?php if ($bookings !== []): ?>
        <div class="table-responsive">
            <table class="table align-middle booking-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Schedule</th>
                        <th>Pickup Location</th>
                        <th>Amount</th>
                        <th>Message</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>
                                <strong><?= e($booking['user_name']) ?></strong>
                                <div class="text-secondary small"><?= e($booking['user_email']) ?></div>
                                <div class="text-secondary small"><?= e($booking['user_phone']) ?></div>
                            </td>
                            <td>
                                <strong><?= e($booking['vehicle_name']) ?></strong>
                                <div class="text-secondary small"><?= e($booking['vehicle_no']) ?> &middot; <?= e($booking['vehicle_type']) ?></div>
                            </td>
                            <td>
                                <div><?= e(format_date((string) $booking['pickup_date'])) ?></div>
                                <div class="text-secondary small">to <?= e(format_date((string) $booking['return_date'])) ?></div>
                            </td>
                            <td><?= e($booking['pickup_location']) ?></td>
                            <td><?= e(currency($booking['total_amount'])) ?></td>
                            <td class="text-secondary small"><?= e($booking['message'] !== '' ? $booking['message'] : 'No message') ?></td>
                            <td style="min-width: 210px;">
                                <form method="post" class="d-grid gap-2">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="booking_id" value="<?= e((string) $booking['id']) ?>">
                                    <select name="status" class="form-select">
                                        <?php foreach (booking_status_options() as $status): ?>
                                            <option value="<?= e($status) ?>" <?= normalize_booking_status((string) $booking['status']) === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-brand btn-sm">Update Status</button>
                                    <span class="badge rounded-pill <?= e(booking_status_class((string) $booking['status'])) ?>">
                                        <?= e(normalize_booking_status((string) $booking['status'])) ?>
                                    </span>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-card text-center">
            <h3 class="h5">No bookings matched the current filter.</h3>
            <p class="text-secondary mb-0">Try clearing the filters or wait for new booking requests to arrive.</p>
        </div>
    <?php endif; ?>
</section>
