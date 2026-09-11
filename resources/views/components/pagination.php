<?php
    $currentPage = max(1, (int) ($currentPage ?? 1));
    $totalPages = max(1, (int) ($totalPages ?? 1));
    $baseUrl = $baseUrl ?? '';
    $params = $queryParams ?? [];
?>

<?php if ($totalPages > 1): ?>
    <ul class="pagination">
        <!-- Previous Page -->
        <?php if ($currentPage > 1): ?>
            <?php $params['page'] = $currentPage - 1; ?>
            <li class="page-item">
                <a class="page-link" href="<?= $baseUrl . '?' . http_build_query($params) ?>" aria-label="Previous">&laquo;</a>
            </li>
        <?php endif; ?>

        <!-- Numbered Pages -->
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php 
                if ($totalPages > 7) {
                    if ($p > 2 && $p < $totalPages - 1 && abs($p - $currentPage) > 1) {
                        if ($p === 3 || $p === $totalPages - 2) {
                            echo '<li class="page-item"><span class="page-link" style="border: none; background: none;">...</span></li>';
                        }
                        continue;
                    }
                }
                $params['page'] = $p;
            ?>
            <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                <a class="page-link" href="<?= $baseUrl . '?' . http_build_query($params) ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>

        <!-- Next Page -->
        <?php if ($currentPage < $totalPages): ?>
            <?php $params['page'] = $currentPage + 1; ?>
            <li class="page-item">
                <a class="page-link" href="<?= $baseUrl . '?' . http_build_query($params) ?>" aria-label="Next">&raquo;</a>
            </li>
        <?php endif; ?>
    </ul>
<?php endif; ?>
