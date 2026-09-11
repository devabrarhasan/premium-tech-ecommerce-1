<?php
    $modalId = $modalId ?? 'modal-' . bin2hex(random_bytes(4));
    $title = $title ?? 'Notification';
    $size = $size ?? 'md'; // sm, md, lg
    $maxWidth = match ($size) {
        'sm' => '400px',
        'lg' => '720px',
        default => '520px',
    };
?>

<div id="<?= \App\Core\View::e($modalId) ?>" class="modal-backdrop" role="dialog" aria-modal="true">
    <div class="modal-dialog" style="max-width: <?= $maxWidth ?>;">
        <div class="modal-header">
            <h4 class="modal-title"><?= \App\Core\View::e($title) ?></h4>
            <button type="button" class="modal-close" onclick="window.Modal.close('<?= \App\Core\View::e($modalId) ?>')" aria-label="Close modal">&times;</button>
        </div>
        <div class="modal-body">
            <?= $body ?? $slot ?? '' ?>
        </div>
        <?php if (!empty($footer)): ?>
            <div class="modal-footer">
                <?= $footer ?>
            </div>
        <?php endif; ?>
    </div>
</div>
