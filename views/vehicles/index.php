<?php
$inventoryTitle = 'Fleet Catalog';
$inventorySubtitle = 'Filter by vehicle type, price range, and availability before sending a booking request.';
$inventoryAction = base_url('vehicles.php');
$inventoryFilters = $filters;
$inventoryTypes = $types;
$inventoryButtonHref = base_url('admin/login.php');
$inventoryButtonLabel = 'Admin Sign In';
$inventoryResultText = count($vehicles) . ' vehicle(s) found.';
require ROOT_PATH . '/views/partials/inventory-toolbar.php';
?>

<section class="row g-4 inventory-grid">
    <?php if ($vehicles !== []): ?>
        <?php foreach ($vehicles as $vehicle): ?>
            <div class="col-md-6 col-xl-4">
                <?php $ctaText = 'Book Now'; require ROOT_PATH . '/views/partials/vehicle-card.php'; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="empty-card text-center inventory-empty-state">
                <h3 class="h5">No vehicles matched the current filters.</h3>
                <p class="text-secondary mb-3">Try a broader search or reset the filters to view the full fleet again.</p>
                <a href="<?= e(base_url('vehicles.php')) ?>" class="btn btn-outline-dark">Reset filters</a>
            </div>
        </div>
    <?php endif; ?>
</section>
