<section class="row g-4">
    <div class="col-xl-4">
        <div class="content-card admin-form-card">
            <div class="mb-4">
                <span class="section-kicker">Vehicle editor</span>
                <h2 class="section-title mb-1"><?= (int) $form['id'] > 0 ? 'Update Vehicle' : 'Add Vehicle' ?></h2>
                <p class="text-secondary mb-0">Add new vehicles, update pricing, and control availability from one form.</p>
            </div>

            <?php if (isset($errors['form'])): ?>
                <div class="alert alert-danger border-0 shadow-sm" role="alert"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="vehicle_id" value="<?= e((string) $form['id']) ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Vehicle Name</label>
                    <input type="text" class="form-control <?= form_error($errors, 'name') ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e((string) $form['name']) ?>">
                    <?php if (form_error($errors, 'name')): ?>
                        <div class="invalid-feedback"><?= e((string) form_error($errors, 'name')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="brand" class="form-label">Brand</label>
                    <input type="text" class="form-control <?= form_error($errors, 'brand') ? 'is-invalid' : '' ?>" id="brand" name="brand" value="<?= e((string) $form['brand']) ?>">
                    <?php if (form_error($errors, 'brand')): ?>
                        <div class="invalid-feedback"><?= e((string) form_error($errors, 'brand')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="vehicle_no" class="form-label">Vehicle Number</label>
                    <input type="text" class="form-control <?= form_error($errors, 'vehicle_no') ? 'is-invalid' : '' ?>" id="vehicle_no" name="vehicle_no" value="<?= e((string) $form['vehicle_no']) ?>">
                    <?php if (form_error($errors, 'vehicle_no')): ?>
                        <div class="invalid-feedback"><?= e((string) form_error($errors, 'vehicle_no')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Type</label>
                        <input type="text" class="form-control <?= form_error($errors, 'type') ? 'is-invalid' : '' ?>" id="type" name="type" value="<?= e((string) $form['type']) ?>" placeholder="Sedan, SUV, Scooter">
                        <?php if (form_error($errors, 'type')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'type')) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="seats" class="form-label">Seats</label>
                        <input type="number" min="1" class="form-control <?= form_error($errors, 'seats') ? 'is-invalid' : '' ?>" id="seats" name="seats" value="<?= e((string) $form['seats']) ?>">
                        <?php if (form_error($errors, 'seats')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'seats')) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="price_per_day" class="form-label">Price Per Day</label>
                        <input type="number" min="1" class="form-control <?= form_error($errors, 'price_per_day') ? 'is-invalid' : '' ?>" id="price_per_day" name="price_per_day" value="<?= e((string) $form['price_per_day']) ?>">
                        <?php if (form_error($errors, 'price_per_day')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'price_per_day')) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="availability_status" class="form-label">Availability</label>
                        <select class="form-select <?= form_error($errors, 'availability_status') ? 'is-invalid' : '' ?>" id="availability_status" name="availability_status">
                            <?php foreach (availability_options() as $status): ?>
                                <option value="<?= e($status) ?>" <?= $form['availability_status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error($errors, 'availability_status')): ?>
                            <div class="invalid-feedback"><?= e((string) form_error($errors, 'availability_status')) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Summarize comfort, use case, or important details"><?= e((string) $form['description']) ?></textarea>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-brand flex-grow-1"><?= (int) $form['id'] > 0 ? 'Update Vehicle' : 'Add Vehicle' ?></button>
                    <?php if ((int) $form['id'] > 0): ?>
                        <a href="<?= e(base_url('admin/vehicles.php')) ?>" class="btn btn-outline-dark flex-grow-1">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="content-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker">Fleet browser</span>
                    <h2 class="section-title mb-1">Vehicle Records</h2>
                    <p class="text-secondary mb-0">Filter the catalog while you manage edits and inventory status updates.</p>
                </div>
            </div>

            <form method="get" class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" value="<?= e((string) $filters['search']) ?>" placeholder="Name, brand or vehicle number">
                </div>
                <div class="col-md-3">
                    <label for="typeFilter" class="form-label">Type</label>
                    <select class="form-select" id="typeFilter" name="type">
                        <option value="">All types</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="availabilityFilter" class="form-label">Availability</label>
                    <select class="form-select" id="availabilityFilter" name="availability">
                        <option value="">All statuses</option>
                        <?php foreach (availability_options() as $status): ?>
                            <option value="<?= e($status) ?>" <?= $filters['availability'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-dark">Apply Filters</button>
                    <a href="<?= e(base_url('admin/vehicles.php')) ?>" class="btn btn-link text-decoration-none">Reset</a>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php if ($vehicles !== []): ?>
                <?php foreach ($vehicles as $vehicle): ?>
                    <div class="col-md-6">
                        <article class="vehicle-card h-100">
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
                                    <span class="badge rounded-pill <?= e(availability_class((string) $vehicle['availability_status'])) ?> vehicle-card-status">
                                        <?= e($vehicle['availability_status']) ?>
                                    </span>
                                </div>
                                <div class="vehicle-card-price">
                                    <span>From</span>
                                    <strong><?= e(currency($vehicle['price_per_day'])) ?></strong>
                                    <small>/ day</small>
                                </div>
                            </div>

                            <div class="vehicle-card-body">
                                <div class="vehicle-card-heading">
                                    <div>
                                        <h3 class="vehicle-card-title"><?= e($vehicle['name']) ?></h3>
                                        <p class="vehicle-card-subtitle mb-0"><?= e($vehicle['brand']) ?> &middot; <?= e($vehicle['vehicle_no']) ?></p>
                                    </div>
                                    <div class="vehicle-card-rating" aria-label="Vehicle rating <?= e(vehicle_rating($vehicle)) ?> out of 5">
                                        <span class="vehicle-card-rating-icon" aria-hidden="true">&#9733;</span>
                                        <span><?= e(vehicle_rating($vehicle)) ?></span>
                                    </div>
                                </div>

                                <div class="vehicle-card-specs">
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
                                    <p class="vehicle-card-description"><?= e((string) $vehicle['description']) ?></p>
                                <?php endif; ?>

                                <div class="vehicle-card-actions">
                                    <a class="btn btn-brand" href="<?= e(base_url('admin/vehicles.php?edit=' . (int) $vehicle['id'])) ?>">Edit Vehicle</a>
                                    <form method="post" onsubmit="return confirm('Delete this vehicle record?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="vehicle_id" value="<?= e((string) $vehicle['id']) ?>">
                                        <button type="submit" class="btn btn-outline-danger w-100">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-card text-center">
                        <h3 class="h5">No vehicles found.</h3>
                        <p class="text-secondary mb-0">Add a new vehicle or clear the filters to view the full fleet again.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
