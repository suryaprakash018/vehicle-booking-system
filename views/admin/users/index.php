<section class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="section-kicker">Customer accounts</span>
            <h2 class="section-title mb-1">Registered Users</h2>
            <p class="text-secondary mb-0">A clean overview of platform users and their booking activity.</p>
        </div>
    </div>

    <?php if ($users !== []): ?>
        <div class="table-responsive">
            <table class="table align-middle booking-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Total Bookings</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?= e($user['name']) ?></strong></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['phone']) ?></td>
                            <td><?= e((string) $user['total_bookings']) ?></td>
                            <td><?= e(date('d M Y', strtotime((string) $user['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-card text-center">
            <h3 class="h5">No users found.</h3>
            <p class="text-secondary mb-0">New account registrations will appear here automatically.</p>
        </div>
    <?php endif; ?>
</section>
