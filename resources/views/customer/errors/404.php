<div class="container" style="padding: 96px 16px; text-align: center; max-width: 600px; margin: 0 auto;">
    <div style="font-size: 72px; font-weight: 900; letter-spacing: -0.05em; color: var(--accent-primary); line-height: 1; margin-bottom: 16px;">
        404
    </div>
    <h1 style="font-size: 28px; font-weight: 800; color: #FFF; margin-bottom: 12px; letter-spacing: -0.02em;">
        Requested Hardware Not Found
    </h1>
    <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.6; margin-bottom: 32px;">
        <?= \App\Core\View::e($message ?? "The page or category you are looking for has been relocated or doesn't exist.") ?>
    </p>
    <div style="display: flex; gap: 12px; justify-content: center;">
        <a href="/products" class="btn btn-primary" style="gap: 8px;">
            <span>Browse Full Catalog</span>
            <span>→</span>
        </a>
        <a href="/" class="btn btn-secondary">
            Back to Home
        </a>
    </div>
</div>
