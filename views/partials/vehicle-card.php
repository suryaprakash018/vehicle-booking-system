<?php
$ctaText = $ctaText ?? 'Book Now';
$statusLabel = (string) ($vehicle['availability_status'] ?? 'Available');
$statusClass = availability_class($statusLabel);
$photoUrl = vehicle_photo_url($vehicle);
$fuelLabel = vehicle_fuel_label($vehicle);
$transmissionLabel = vehicle_transmission_label($vehicle);
$rating = vehicle_rating($vehicle);
$canBook = strtolower($statusLabel) === 'available';
?>
<article class="vehicle-card">
    <div class="vehicle-card-media">
        <img
            src="<?= e($photoUrl) ?>"
            alt="<?= e($vehicle['name']) ?> photo"
            class="vehicle-card-image"
            loading="lazy"
        >
        <div class="vehicle-card-media-overlay"></div>
        <div class="vehicle-card-topbar">
            <span class="vehicle-card-category"><?= e($vehicle['type']) ?></span>
            <span class="badge rounded-pill <?= e($statusClass) ?> vehicle-card-status">
                <?= e($statusLabel) ?>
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
            <div class="vehicle-card-rating" aria-label="Vehicle rating <?= e($rating) ?> out of 5">
                <span class="vehicle-card-rating-icon" aria-hidden="true">&#9733;</span>
                <span><?= e($rating) ?></span>
            </div>
        </div>

        <div class="vehicle-card-specs">
            <div class="vehicle-spec-item">
                <span class="vehicle-spec-label">Seats</span>
                <strong><?= e((string) $vehicle['seats']) ?></strong>
            </div>
            <div class="vehicle-spec-item">
                <span class="vehicle-spec-label">Fuel</span>
                <strong><?= e($fuelLabel) ?></strong>
            </div>
            <div class="vehicle-spec-item">
                <span class="vehicle-spec-label">Transmission</span>
                <strong><?= e($transmissionLabel) ?></strong>
            </div>
        </div>

        <?php if (trim((string) ($vehicle['description'] ?? '')) !== ''): ?>
            <p class="vehicle-card-description"><?= e((string) $vehicle['description']) ?></p>
        <?php endif; ?>

        <?php if ($canBook): ?>
            <a class="btn btn-brand vehicle-card-cta" href="<?= e(base_url('book.php?vehicle_id=' . (int) $vehicle['id'])) ?>">
                <?= e($ctaText) ?>
            </a>
        <?php else: ?>
            <button type="button" class="btn btn-outline-secondary vehicle-card-cta" disabled>
                Currently Unavailable
            </button>
        <?php endif; ?>
    </div>
</article>
