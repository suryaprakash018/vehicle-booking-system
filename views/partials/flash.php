<?php
$flash = $flash ?? flash_message();

if (!$flash) {
    return;
}

$alertType = match ($flash['type'] ?? 'info') {
    'success' => 'success',
    'warning' => 'warning',
    'danger', 'error' => 'danger',
    default => 'primary',
};
?>
<div class="alert alert-<?= e($alertType) ?> border-0 shadow-sm app-alert" data-autohide="true" role="alert">
    <?= e($flash['text'] ?? '') ?>
</div>
