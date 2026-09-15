<div class="container" style="padding: 96px 16px; text-align: center; max-width: 600px; margin: 0 auto;">
    <div style="font-size: 72px; font-weight: 900; letter-spacing: -0.05em; color: var(--status-danger, #EF4444); line-height: 1; margin-bottom: 16px;">
        403
    </div>
    <h1 style="font-size: 28px; font-weight: 800; color: #FFF; margin-bottom: 12px; letter-spacing: -0.02em;">
        Access Forbidden
    </h1>
    <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.6; margin-bottom: 32px;">
        <?= \App\Core\View::e($message ?? "You do not have administrative clearance or permission to access this secure resource.") ?>
    </p>
    <div style="display: flex; gap: 12px; justify-content: center;">
        <a href="/" class="btn btn-primary" style="gap: 8px;">
            <span>Return to Storefront</span>
            <span>→</span>
        </a>
        <a href="/login" class="btn btn-secondary">
            Sign In
        </a>
    </div>
</div>
