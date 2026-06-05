<section class="auth-shell">
    <div class="row g-4 align-items-stretch justify-content-center">
        <div class="col-lg-5 order-2 order-lg-1">
            <div class="auth-aside h-100">
                <span class="section-kicker">New account setup</span>
                <h1 class="h2 mb-3">Create a rider profile and start booking right away.</h1>
                <p class="text-secondary mb-4">Registration is fast, secure, and ready for returning users to manage trip history later.</p>
                <ul class="auth-points list-unstyled mb-0">
                    <li>Secure password hashing using PHP defaults</li>
                    <li>Validation for email, phone number, and password strength</li>
                    <li>Fast access to your booking dashboard after sign in</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-7 order-1 order-lg-2">
            <div class="content-card auth-form-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="section-kicker">Join the platform</span>
                        <h2 class="section-title mb-0">Create Account</h2>
                    </div>
                    <a href="<?= e(base_url('login.php')) ?>" class="btn btn-sm btn-outline-dark rounded-pill">Already registered</a>
                </div>

                <?php if (isset($errors['form'])): ?>
                    <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control <?= form_error($errors, 'name') ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e((string) old($form, 'name')) ?>" placeholder="Enter your full name">
                            <?php if (form_error($errors, 'name')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'name')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control <?= form_error($errors, 'email') ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e((string) old($form, 'email')) ?>" placeholder="name@example.com">
                            <?php if (form_error($errors, 'email')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'email')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control <?= form_error($errors, 'phone') ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e((string) old($form, 'phone')) ?>" placeholder="+91 9876543210">
                            <?php if (form_error($errors, 'phone')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'phone')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control <?= form_error($errors, 'password') ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Use at least 6 characters">
                            <?php if (form_error($errors, 'password')): ?>
                                <div class="invalid-feedback"><?= e((string) form_error($errors, 'password')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 mt-4">Create Account</button>
                </form>

                <div class="auth-meta-row mt-4">
                    <div class="auth-meta-item">
                        <span>Saved details</span>
                        <strong>Keep your rider profile ready for future trips</strong>
                    </div>
                    <div class="auth-meta-item">
                        <span>Dashboard access</span>
                        <strong>Review bookings and status updates after sign in</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
