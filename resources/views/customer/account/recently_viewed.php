<?php
    /**
     * Customer Account Recently Viewed Products View (Step 46 / PRD Section 64 & 65)
     *
     * @var object|array $user
     * @var array<\App\Models\Product> $products
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $count = count($products);
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumb Navigation -->
        <nav class="breadcrumb-nav" aria-label="Breadcrumb">
            <ol class="breadcrumb-list">
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <li class="breadcrumb-item <?= $crumb['url'] === null ? 'active' : '' ?>">
                        <?php if ($crumb['url'] !== null): ?>
                            <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['name']) ?></a>
                        <?php else: ?>
                            <span><?= View::e($crumb['name']) ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <div class="account-layout-grid">

            <!-- Sidebar Partial (PRD Section 65) -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Recently Viewed Content -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="section-title-wrap">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <h1 class="page-main-heading" style="margin: 0;">Recently Viewed</h1>
                            <?php if ($count > 0): ?>
                                <span class="badge badge-primary" style="font-size: 0.75rem; padding: 4px 10px; border-radius: 9999px;">
                                    <?= $count ?> <?= $count === 1 ? 'Item' : 'Items' ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="section-subtitle" style="margin-top: 6px; color: var(--text-muted); font-size: 0.9375rem;">
                            Items you recently viewed on TechStore. Products stay synced across your account.
                        </p>
                    </div>

                    <?php if ($count > 0): ?>
                        <div class="header-actions" style="display: flex; align-items: center; gap: 10px;">
                            <form action="/account/recently-viewed/clear" method="POST" onsubmit="return confirm('Clear all recently viewed items from your history?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--status-danger, #ef4444); display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: var(--radius-md, 8px);">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                    <span>Clear History</span>
                                </button>
                            </form>
                            <a href="/shop" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: var(--radius-md, 8px);">
                                <span>Browse Catalog</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Flash Messages -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert" style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--radius-md, 8px); background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashInfo = Session::getFlash('info')): ?>
                    <div class="alert-box alert-info" role="alert" style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--radius-md, 8px); background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.3); color: #60a5fa;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <span><?= View::e($flashInfo) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Product Content / Empty State -->
                <?php if ($count > 0): ?>
                    <div class="products-grid grid-3-col" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px;">
                        <?php foreach ($products as $product): ?>
                            <?php require ROOT_PATH . '/resources/views/components/product-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="account-empty-card" style="text-align: center; padding: 60px 24px; background: var(--color-surface, #11141c); border: 1px dashed var(--color-border, #262c3d); border-radius: var(--radius-lg, 12px);">
                        <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255, 255, 255, 0.04); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; color: var(--text-muted, #717d96);">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 8px; color: var(--text-main, #f8fafc);">No recently viewed products</h2>
                        <p style="color: var(--text-muted, #8b949e); max-width: 440px; margin: 0 auto 24px auto; font-size: 0.9375rem; line-height: 1.6;">
                            You haven't browsed any products yet while logged in. Explore our flagship devices to see them listed here.
                        </p>
                        <a href="/shop" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: var(--radius-md, 8px);">
                            <span>Explore Catalog</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>

            </main>

        </div>
    </div>
</div>
