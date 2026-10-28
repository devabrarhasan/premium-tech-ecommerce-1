<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \App\Core\View::e($pageTitle ?? config('app.name', 'ubuyee')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800;900&display=swap">
    <link rel="stylesheet" href="<?= asset('assets/css/main.css') ?>">
    <style>
        body { background: #F8FAFC; color: #1E293B; font-family: var(--font-sans, system-ui, sans-serif); margin: 0; padding: 0; }
        @media print {
            body { background: #FFF !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <?= $content ?? $slot ?? '' ?>
</body>
</html>
