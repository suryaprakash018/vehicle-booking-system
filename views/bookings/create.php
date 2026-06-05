<section class="row g-4">
    <div class="col-lg-5">
        <div class="content-card booking-summary-card h-100">
            <div class="section-header mb-4">
                <div>
                    <span class="section-kicker">Selected vehicle</span>
                    <h1 class="section-title h3 mt-3 mb-1"><?= e($vehicle['name']) ?></h1>
                    <p class="text-secondary mb-0"><?= e($vehicle['brand']) ?> &middot; <?= e($vehicle['vehicle_no']) ?></p>
                </div>
                <span class="badge rounded-pill <?= e(availability_class((string) $vehicle['availability_status'])) ?>">
                    <?= e($vehicle['availability_status']) ?>
                </span>
            </div>

            <div class="vehicle-card vehicle-card-static mb-4">
                <div class="vehicle-card-media">
                    <img
                        src="<?= e(vehicle_photo_url($vehicle)) ?>"
                        alt="<?= e($vehicle['name']) ?> photo"
                        class="vehicle-card-image"
                        loading="lazy"
                    >
                    <div class="vehicle-card-media-overlay"></div>
                    <div class="vehicle-card-topbar">
                        <span class="vehicle-card-category"><?= e($vehicle['type']) ?></span>
                        <span class="vehicle-card-rating" aria-label="Vehicle rating <?= e(vehicle_rating($vehicle)) ?> out of 5">
                            <span class="vehicle-card-rating-icon" aria-hidden="true">&#9733;</span>
                            <span><?= e(vehicle_rating($vehicle)) ?></span>
                        </span>
                    </div>
                    <div class="vehicle-card-price">
                        <span>From</span>
                        <strong><?= e(currency($vehicle['price_per_day'])) ?></strong>
                        <small>/ day</small>
                    </div>
                </div>
            </div>

            <div class="vehicle-card-specs mb-3">
                <div class="vehicle-spec-item">
                    <span class="vehicle-spec-label">Seats</span>
                    <strong><?= e((string) $vehicle['seats']) ?></strong>
                </div>
                <div class="vehicle-spec-item">
                    <span class="vehicle-spec-label">Fuel</span>
                    <strong><?= e(vehicle_fuel_label($vehicle)) ?></strong>
                </div>
                <div class="vehicle-spec-item">
                    <span class="vehicle-spec-label">Transmission</span>
                    <strong><?= e(vehicle_transmission_label($vehicle)) ?></strong>
                </div>
            </div>

            <?php if (trim((string) $vehicle['description']) !== ''): ?>
                <p class="vehicle-card-description mb-4"><?= e((string) $vehicle['description']) ?></p>
            <?php endif; ?>

            <div class="estimate-card booking-estimate-card">
                <div class="booking-estimate-grid">
                    <div>
                        <span class="vehicle-spec-label">Estimated days</span>
                        <strong id="bookingDays">0</strong>
                    </div>
                    <div>
                        <span class="vehicle-spec-label">Estimated total</span>
                        <strong id="bookingTotal"><?= currency(0) ?></strong>
                    </div>
                </div>
                <p class="text-secondary small mt-3 mb-0">Final confirmation still depends on date availability and admin approval.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="content-card">
            <div class="section-header mb-4">
                <div>
                    <span class="section-kicker">Reservation form</span>
                    <h2 class="section-title mb-1">Book vehicle</h2>
                    <p class="text-secondary mb-0">Choose valid dates, confirm your pickup point, and submit the request for review.</p>
                </div>
                <a href="<?= e(base_url('vehicles.php')) ?>" class="btn btn-outline-dark">Back to vehicles</a>
            </div>

            <?php if (isset($errors['form'])): ?>
                <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" data-booking-form data-price="<?= e((string) $vehicle['price_per_day']) ?>" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="pickup_date" class="form-label">Pickup Date</label>
                        <input type="date" min="<?= e($todayDate) ?>" class="form-control <?= form_error($errors, 'pickup_date') ? 'is-invalid' : '' ?>" id="pickup_date" name="pickup_date" value="<?= e((string) old($form, 'pickup_date')) ?>">
                        <?php if (form_error($errors, 'pickup_date')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'pickup_date')) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="return_date" class="form-label">Return Date</label>
                        <input type="date" min="<?= e($todayDate) ?>" class="form-control <?= form_error($errors, 'return_date') ? 'is-invalid' : '' ?>" id="return_date" name="return_date" value="<?= e((string) old($form, 'return_date')) ?>">
                        <?php if (form_error($errors, 'return_date')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'return_date')) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label for="pickup_location" class="form-label">Pickup Location</label>
                        <input type="text" class="form-control <?= form_error($errors, 'pickup_location') ? 'is-invalid' : '' ?>" id="pickup_location" name="pickup_location" value="<?= e((string) old($form, 'pickup_location')) ?>" placeholder="Airport, station, office pickup point">
                        <?php if (form_error($errors, 'pickup_location')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'pickup_location')) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label for="message" class="form-label">Message or Special Request</label>
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Optional note for the admin team"><?= e((string) old($form, 'message')) ?></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand mt-4 w-100">Submit Booking Request</button>
            </form>
        </div>
    </div>
</section>
