<?php
    $icon = $icon ?? $emptyIcon ?? '📦';
    $title = $title ?? $emptyTitle ?? 'No Items Found';
    $message = $message ?? $emptyMessage ?? 'There are no items matching your criteria.';
    $actionText = $actionText ?? $emptyActionText ?? null;
    $actionUrl = $actionUrl ?? $emptyActionUrl ?? null;
?>

<div class="empty-state">
    <div class="empty-state-icon"><?= $icon ?></div>
    <h3 class="empty-state-title"><?= \App\Core\View::e($title) ?></h3>
    <p class="empty-state-desc"><?= \App\Core\View::e($message) ?></p>
    <?php if (!empty($actionText) && !empty($actionUrl)): ?>
        <a href="<?= \App\Core\View::e($actionUrl) ?>" class="btn btn-primary">
            <?= \App\Core\View::e($actionText) ?>
        </a>
    <?php endif; ?>
</div>
