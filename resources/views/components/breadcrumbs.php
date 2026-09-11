<?php
    /** @var array $items e.g. [['title' => 'Home', 'url' => '/'], ['title' => 'Laptops', 'url' => '/products?cat=laptops'], ['title' => 'MacBook Pro']] */
?>
<?php if (!empty($items)): ?>
    <nav aria-label="Breadcrumb">
        <ol class="breadcrumbs">
            <?php foreach ($items as $idx => $item): ?>
                <?php $isLast = ($idx === count($items) - 1); ?>
                <li class="breadcrumb-item <?= $isLast ? 'active' : '' ?>" <?= $isLast ? 'aria-current="page"' : '' ?>>
                    <?php if (!$isLast && !empty($item['url'])): ?>
                        <a href="<?= \App\Core\View::e($item['url']) ?>"><?= \App\Core\View::e($item['title']) ?></a>
                    <?php else: ?>
                        <span><?= \App\Core\View::e($item['title']) ?></span>
                    <?php endif; ?>
                </li>
                <?php if (!$isLast): ?>
                    <li class="breadcrumb-separator" aria-hidden="true">&rsaquo;</li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
