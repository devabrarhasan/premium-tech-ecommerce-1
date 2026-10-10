<?php
    $defaultSvg = '<div style="width: 72px; height: 72px; margin: 0 auto 16px; border-radius: 20px; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.18); display: flex; align-items: center; justify-content: center; color: var(--accent-primary);"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path><line x1="8" y1="11" x2="14" y2="11"></line></svg></div>';
    $icon = $icon ?? $emptyIcon ?? $defaultSvg;
    $title = $title ?? $emptyTitle ?? 'No Hardware Found';
    $message = $message ?? $emptyMessage ?? 'We could not find any items matching your selected criteria. Try adjusting your filters or price range.';
    $actionText = $actionText ?? $emptyActionText ?? null;
    $actionUrl = $actionUrl ?? $emptyActionUrl ?? null;
?>

<div class="empty-state" style="padding: 60px 24px; text-align: center; background: #FFFFFF; border: 1px solid var(--color-border); border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
    <div class="empty-state-icon" style="margin-bottom: 8px;"><?= $icon ?></div>
    <h3 class="empty-state-title" style="font-size: 20px; font-weight: 800; color: var(--text-primary); margin-bottom: 8px; letter-spacing: -0.02em;"><?= \App\Core\View::e($title) ?></h3>
    <p class="empty-state-desc" style="font-size: 14px; color: var(--text-secondary); max-width: 440px; margin: 0 auto 20px; line-height: 1.6;"><?= \App\Core\View::e($message) ?></p>
    <?php if (!empty($actionText) && !empty($actionUrl)): ?>
        <a href="<?= \App\Core\View::e($actionUrl) ?>" class="btn btn-primary" style="padding: 10px 24px; font-weight: 700; border-radius: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);">
            <?= \App\Core\View::e($actionText) ?>
        </a>
    <?php endif; ?>
</div>
