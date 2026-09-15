<div class="container" style="padding: 96px 16px; text-align: center; max-width: 600px; margin: 0 auto;">
    <div style="font-size: 72px; font-weight: 900; letter-spacing: -0.05em; color: var(--status-warning, #F59E0B); line-height: 1; margin-bottom: 16px;">
        500
    </div>
    <h1 style="font-size: 28px; font-weight: 800; color: #FFF; margin-bottom: 12px; letter-spacing: -0.02em;">
        Internal Server Error
    </h1>
    <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.6; margin-bottom: 32px;">
        <?= \App\Core\View::e($message ?? "Our high-performance infrastructure encountered an unexpected exception. The anomaly has been securely logged.") ?>
    </p>
    <div style="display: flex; gap: 12px; justify-content: center;">
        <a href="/" class="btn btn-primary" style="gap: 8px;">
            <span>Return to Home</span>
            <span>→</span>
        </a>
        <a href="javascript:location.reload()" class="btn btn-secondary">
            Retry
        </a>
    </div>
</div>
