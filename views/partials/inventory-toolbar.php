<?php
$inventoryTitle = $inventoryTitle ?? 'Featured Vehicles';
$inventorySubtitle = $inventorySubtitle ?? 'Browse premium-ready vehicles.';
$inventoryAction = $inventoryAction ?? base_url('vehicles.php');
$inventoryFilters = $inventoryFilters ?? [];
$inventoryTypes = $inventoryTypes ?? [];
$inventoryButtonHref = $inventoryButtonHref ?? null;
$inventoryButtonLabel = $inventoryButtonLabel ?? null;
$inventoryResultText = $inventoryResultText ?? null;
$priceRanges = price_range_options();
?>
<section class="inventory-surface">
    <div class="inventory-toolbar-head">
        <div>
            <span class="inventory-eyebrow">Inventory</span>
            <h2 class="inventory-title"><?= e($inventoryTitle) ?></h2>
            <p class="inventory-subtitle mb-0"><?= e($inventorySubtitle) ?></p>
        </div>

        <form method="get" action="<?= e($inventoryAction) ?>" class="inventory-form">
            <div class="inventory-search-row">
                <label class="visually-hidden" for="inventory_search">Search vehicles</label>
                <input
                    type="text"
                    class="form-control inventory-search-input"
                    id="inventory_search"
                    name="search"
                    value="<?= e((string) ($inventoryFilters['search'] ?? '')) ?>"
                    placeholder="Search by vehicle, brand, or number"
                >
                <button type="submit" class="btn btn-brand inventory-search-button">Search</button>
            </div>

            <div class="inventory-filter-row">
                <div>
                    <label class="form-label" for="inventory_type">Vehicle Type</label>
                    <select class="form-select inventory-select" id="inventory_type" name="type">
                        <option value="">All types</option>
                        <?php foreach ($inventoryTypes as $type): ?>
                            <option value="<?= e($type) ?>" <?= ($inventoryFilters['type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="inventory_price_range">Price Range</label>
                    <select class="form-select inventory-select" id="inventory_price_range" name="price_range">
                        <?php foreach ($priceRanges as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= ($inventoryFilters['price_range'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="inventory_availability">Availability</label>
                    <select class="form-select inventory-select" id="inventory_availability" name="availability">
                        <option value="">All statuses</option>
                        <?php foreach (availability_options() as $status): ?>
                            <option value="<?= e($status) ?>" <?= ($inventoryFilters['availability'] ?? '') === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inventory-filter-actions">
                    <button type="submit" class="btn btn-brand w-100">Apply Filters</button>
                    <a href="<?= e($inventoryAction) ?>" class="btn btn-outline-dark w-100">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <?php if ($inventoryResultText !== null || ($inventoryButtonHref && $inventoryButtonLabel)): ?>
        <div class="inventory-toolbar-footer">
            <p class="inventory-result-text mb-0"><?= e((string) $inventoryResultText) ?></p>
            <?php if ($inventoryButtonHref && $inventoryButtonLabel): ?>
                <a href="<?= e($inventoryButtonHref) ?>" class="btn btn-outline-dark inventory-utility-link"><?= e($inventoryButtonLabel) ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
