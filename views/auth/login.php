<section class="auth-shell">
    <div class="row g-4 align-items-stretch justify-content-center">
        <div class="col-lg-5 order-2 order-lg-1">
            <div class="auth-aside h-100">
                <span class="section-kicker">Account access</span>
                <h1 class="h2 mb-3">Sign in to manage upcoming trips and booking history.</h1>
                <p class="text-secondary mb-4">Your dashboard keeps pickup dates, vehicle details, and booking status updates together in one place.</p>
                <ul class="auth-points list-unstyled mb-0">
                    <li>Review every booking from one dashboard</li>
                    <li>See pending, confirmed, and completed status updates</li>
                    <li>Start a new reservation without re-entering your details</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-7 order-1 order-lg-2">
            <div class="content-card auth-form-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="section-kicker">Welcome back</span>
                        <h2 class="section-title mb-0">User Login</h2>
                    </div>
                    <a href="<?= e(base_url('register.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill">Create account</a>
                </div>

                <?php if (isset($errors['form'])): ?>
                    <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control <?= form_error($errors, 'email') ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e((string) old($form, 'email')) ?>" placeholder="name@example.com">
                        <?php if (form_error($errors, 'email')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'email')) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control <?= form_error($errors, 'password') ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Enter your password">
                        <?php if (form_error($errors, 'password')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'password')) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-brand w-100">Login</button>
                </form>

                <div class="auth-meta-row mt-4">
                    <div class="auth-meta-item">
                        <span>Booking status</span>
                        <strong>Track every update in one place</strong>
                    </div>
                    <div class="auth-meta-item">
                        <span>Quick access</span>
                        <strong>Jump back into the fleet in minutes</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
