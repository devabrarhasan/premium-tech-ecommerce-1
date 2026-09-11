<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? config('app.name', 'TechStore')) ?></title>
    
    <!-- Meta SEO -->
    <meta name="description" content="<?= \App\Core\View::e($metaDescription ?? 'Premium high-performance technology store. Shop flagship laptops, smartphones, acoustics, and accessories with official warranty.') ?>">
    
    <!-- Global Design System Stylesheet -->
    <link rel="stylesheet" href="/assets/css/main.css">
    
    <!-- Optional Page Specific Styles -->
    <?php if (!empty($extraCss)): ?>
        <style><?= $extraCss ?></style>
    <?php endif; ?>
</head>
<body>
    <!-- Global Storefront Header -->
    <?php require ROOT_PATH . '/resources/views/partials/header.php'; ?>

    <!-- Main Content Slot -->
    <main style="flex: 1; display: flex; flex-direction: column;">
        <?= $content ?? $slot ?? '' ?>
    </main>

    <!-- Global Storefront Footer -->
    <?php require ROOT_PATH . '/resources/views/partials/footer.php'; ?>

    <!-- Global Toast Container -->
    <div id="toast-container"></div>

    <!-- Global Storefront JavaScript System -->
    <script src="/assets/js/main.js"></script>

    <!-- Optional Page Specific Scripts -->
    <?php if (!empty($extraJs)): ?>
        <script><?= $extraJs ?></script>
    <?php endif; ?>
</body>
</html>
