<div style="max-width: 800px; width: 100%;">
    <div style="background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 16px; padding: 32px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
            <div>
                <span style="color: #60A5FA; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Architecture Verification</span>
                <h1 style="font-size: 24px; font-weight: 700; margin-top: 4px;">Target Flow Pipeline</h1>
            </div>
            <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                All Layers Verified &bull; 200 OK
            </span>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 24px; padding: 14px 18px; background: rgba(0,0,0,0.3); border-radius: 12px; border: 1px solid var(--border-color); font-size: 13px; font-family: monospace;">
            <span style="color: #F6F7F9;">Request (<?= \App\Core\View::e($requestMethod) ?> <?= \App\Core\View::e($requestUri) ?>)</span>
            <span style="color: #8B919C;">&rarr;</span>
            <span style="color: #60A5FA;">Router</span>
            <span style="color: #8B919C;">&rarr;</span>
            <span style="color: #A78BFA;">Middleware (ExampleMiddleware)</span>
            <span style="color: #8B919C;">&rarr;</span>
            <span style="color: #34D399;">Controller (TestController)</span>
            <span style="color: #8B919C;">&rarr;</span>
            <span style="color: #FBBF24;">Service (TestProductService)</span>
            <span style="color: #8B919C;">&rarr;</span>
            <span style="color: #F472B6;">Repository (TestProductRepository)</span>
        </div>

        <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: var(--text-secondary);">
            Resolved Data from Service &amp; Repository:
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;">
            <?php foreach ($flowResult['data'] as $item): ?>
                <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px;">
                        <h3 style="font-size: 16px; font-weight: 600;"><?= \App\Core\View::e($item['name']) ?></h3>
                        <strong style="color: #60A5FA; font-size: 16px;"><?= \App\Core\View::e($item['formatted_price']) ?></strong>
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 8px;">
                        SKU: <code><?= \App\Core\View::e($item['sku']) ?></code> | 
                        Status: <span style="color: #34D399;"><?= $item['in_stock'] ? 'In Stock (' . $item['stock'] . ')' : 'Out of Stock' ?></span>
                    </div>
                    <p style="font-size: 13px; color: #9CA3AF; line-height: 1.5;"><?= \App\Core\View::e($item['specs']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <a href="/" style="color: var(--text-secondary); text-decoration: none; font-size: 14px;">&larr; Back to Home</a>
            <a href="/test-mvc?format=json" target="_blank" style="color: #60A5FA; text-decoration: none; font-size: 14px;">View JSON Response &rarr;</a>
        </div>
    </div>
</div>
