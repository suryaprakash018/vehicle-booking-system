<section class="row justify-content-center">
    <div class="col-lg-10">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5 order-2 order-lg-1">
                <div class="auth-aside h-100 admin-auth-aside">
                    <span class="section-kicker">Operations access</span>
                    <h1 class="h2 mb-3">Review requests, update availability, and manage the fleet.</h1>
                    <p class="text-secondary mb-4">The admin panel keeps bookings, vehicles, and customer activity in one workspace.</p>
                    <ul class="auth-points list-unstyled mb-0">
                        <li>Review pending bookings before they affect the fleet</li>
                        <li>Update pricing, vehicle records, and availability from one console</li>
                        <li>Check customer activity without leaving the operations view</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="content-card auth-form-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="section-kicker">Admin sign in</span>
                            <h2 class="section-title mb-0">Admin Login</h2>
                        </div>
                        <a href="<?= e(base_url('index.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill">Go to website</a>
                    </div>

                    <?php if (isset($errors['form'])): ?>
                        <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control <?= form_error($errors, 'username') ? 'is-invalid' : '' ?>" id="username" name="username" value="<?= e((string) old($form, 'username')) ?>" placeholder="Enter your admin username">
                            <?php if (form_error($errors, 'username')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'username')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control <?= form_error($errors, 'password') ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Enter your password">
                            <?php if (form_error($errors, 'password')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'password')) ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-brand w-100">Login as Admin</button>
                    </form>

                    <div class="auth-meta-row mt-4">
                        <div class="auth-meta-item">
                            <span>Inventory control</span>
                            <strong>Update fleet records and pricing from one panel</strong>
                        </div>
                        <div class="auth-meta-item">
                            <span>Default access</span>
                            <strong><code>admin</code> / <code>admin123</code> unless changed in the database</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
