<?php
    /**
     * Customer Returns & Refunds Portal (Specification Section 15)
     * 
     * @var object|array $user
     * @var array $returnableItems
     * @var array $activeRequests
     * @var array $completedRequests
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
?>

<div class="account-page-container">
    <div class="container">

        <!-- Breadcrumbs -->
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

            <!-- Sidebar Partial -->
            <?php require __DIR__ . '/partials/sidebar.php'; ?>

            <!-- Main Returns Content (Section 15) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Returns &amp; Refunds</h1>
                        <p class="section-subtitle">Track return requests, submit replacement claims, and monitor refund statuses.</p>
                    </div>
                </div>

                <!-- Tabs: Returnable Products / Active Requests / Completed Requests -->
                <div class="account-tabs-bar" style="margin-bottom: 24px;">
                    <div class="order-filter-tabs">
                        <button type="button" class="order-filter-pill active" onclick="switchReturnTab('returnable', this)">
                            <span>Returnable Products</span>
                            <span class="pill-count"><?= count($returnableItems) ?></span>
                        </button>
                        <button type="button" class="order-filter-pill" onclick="switchReturnTab('active', this)">
                            <span>Active Requests</span>
                            <span class="pill-count"><?= count($activeRequests) ?></span>
                        </button>
                        <button type="button" class="order-filter-pill" onclick="switchReturnTab('completed', this)">
                            <span>Completed History</span>
                            <span class="pill-count"><?= count($completedRequests) ?></span>
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Returnable Products -->
                <div class="return-tab-pane" id="tab-returnable">
                    <?php if (empty($returnableItems)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/><path d="M10 9a3 3 0 1 1 5 2l-3 3h3"/></svg>
                            </div>
                            <h3 class="empty-card-title">No returnable products found</h3>
                            <p class="empty-card-desc">Only delivered products within the 7–14 day return window are eligible for online return requests.</p>
                        </div>
                    <?php else: ?>
                        <div class="returnable-items-grid">
                            <?php foreach ($returnableItems as $item): ?>
                                <?php 
                                    $price = number_format((float)($item['price'] ?? 0), 0);
                                    $placedDate = !empty($item['placed_at']) ? date('d M Y', strtotime($item['placed_at'])) : date('d M Y');
                                ?>
                                <div class="returnable-card">
                                    <div class="returnable-thumb-wrap">
                                        <?php if (!empty($item['thumbnail'])): ?>
                                            <img src="<?= View::e($item['thumbnail']) ?>" alt="<?= View::e($item['product_name']) ?>" />
                                        <?php else: ?>
                                            <div class="thumb-placeholder">⚡</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="returnable-info">
                                        <div class="returnable-order-num font-mono">Order #<?= View::e($item['order_number']) ?></div>
                                        <h4 class="returnable-prod-title">
                                            <?php if (!empty($item['product_slug'])): ?>
                                                <a href="<?= url('/product/' . $item['product_slug']) ?>"><?= View::e($item['product_name']) ?></a>
                                            <?php else: ?>
                                                <?= View::e($item['product_name']) ?>
                                            <?php endif; ?>
                                        </h4>
                                        <div class="returnable-meta">
                                            <span>Price: <strong>৳<?= $price ?></strong></span>
                                            <span class="meta-dot">•</span>
                                            <span>Delivered Order</span>
                                        </div>
                                    </div>
                                    <div class="returnable-actions">
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="openReturnModal(<?= (int)$item['order_id'] ?>, <?= (int)$item['order_item_id'] ?>, <?= (int)$item['product_id'] ?>, '<?= View::e(addslashes($item['product_name'])) ?>', <?= (int)$item['quantity'] ?>)">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M10 9a3 3 0 1 1 5 2l-3 3h3"/></svg>
                                            <span>Request Return</span>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: Active Return Requests -->
                <div class="return-tab-pane" id="tab-active" style="display: none;">
                    <?php if (empty($activeRequests)): ?>
                        <div class="account-empty-card">
                            <h3 class="empty-card-title">No active return requests</h3>
                            <p class="empty-card-desc">You currently have no return or replacement claims under review.</p>
                        </div>
                    <?php else: ?>
                        <div class="requests-timeline-list">
                            <?php foreach ($activeRequests as $req): ?>
                                <?php 
                                    $reqStatus = strtolower((string)$req['status']);
                                    $date = date('d M Y, h:i A', strtotime($req['created_at']));
                                ?>
                                <div class="request-card">
                                    <div class="request-card-header">
                                        <div>
                                            <span class="request-number font-mono font-bold">#<?= View::e($req['return_number']) ?></span>
                                            <span class="request-order-ref">for Order #<?= View::e($req['order_number']) ?></span>
                                        </div>
                                        <span class="account-badge badge-<?= $reqStatus ?>">
                                            <?= ucwords(str_replace('_', ' ', $reqStatus)) ?>
                                        </span>
                                    </div>
                                    <div class="request-card-body">
                                        <div class="request-product-row">
                                            <strong><?= View::e($req['product_name'] ?? 'Product') ?></strong>
                                            <span class="meta-tag">Reason: <?= ucwords(str_replace('_', ' ', $req['reason'])) ?></span>
                                        </div>
                                        <p class="request-desc"><?= View::e($req['description']) ?></p>
                                        <?php if (!empty($req['admin_notes'])): ?>
                                            <div class="request-admin-reply">
                                                <strong>Store Response:</strong> <?= View::e($req['admin_notes']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="request-card-footer">
                                        <span class="request-time">Submitted on <?= $date ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 3: Completed Requests -->
                <div class="return-tab-pane" id="tab-completed" style="display: none;">
                    <?php if (empty($completedRequests)): ?>
                        <div class="account-empty-card">
                            <h3 class="empty-card-title">No completed returns</h3>
                            <p class="empty-card-desc">Past refunded or finalized claims will be archived here.</p>
                        </div>
                    <?php else: ?>
                        <div class="requests-timeline-list">
                            <?php foreach ($completedRequests as $req): ?>
                                <?php 
                                    $reqStatus = strtolower((string)$req['status']);
                                    $date = date('d M Y, h:i A', strtotime($req['created_at']));
                                ?>
                                <div class="request-card">
                                    <div class="request-card-header">
                                        <div>
                                            <span class="request-number font-mono font-bold">#<?= View::e($req['return_number']) ?></span>
                                            <span class="request-order-ref">for Order #<?= View::e($req['order_number']) ?></span>
                                        </div>
                                        <span class="account-badge badge-<?= $reqStatus ?>">
                                            <?= ucwords(str_replace('_', ' ', $reqStatus)) ?>
                                        </span>
                                    </div>
                                    <div class="request-card-body">
                                        <div class="request-product-row">
                                            <strong><?= View::e($req['product_name'] ?? 'Product') ?></strong>
                                            <span class="meta-tag">Reason: <?= ucwords(str_replace('_', ' ', $req['reason'])) ?></span>
                                        </div>
                                        <p class="request-desc"><?= View::e($req['description']) ?></p>
                                    </div>
                                    <div class="request-card-footer">
                                        <span class="request-time">Archived • <?= $date ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </main>

        </div>
    </div>
</div>

<!-- Request Return Modal Form (Section 15) -->
<div class="account-modal-overlay" id="return-request-modal" style="display: none;">
    <div class="account-modal-dialog">
        <div class="account-modal-header">
            <div class="modal-header-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M10 9a3 3 0 1 1 5 2l-3 3h3"/></svg>
            </div>
            <div>
                <h3 class="modal-title">Request Product Return</h3>
                <p class="modal-subtitle" id="return-modal-product-name"></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="TechModal.close('return-request-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" action="<?= url('/account/returns') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" id="return-modal-order-id" value="" />
            <input type="hidden" name="order_item_id" id="return-modal-item-id" value="" />
            <input type="hidden" name="product_id" id="return-modal-product-id" value="" />

            <div class="account-modal-body">
                <div class="form-group">
                    <label for="return-reason-select" class="form-label">Return Reason *</label>
                    <select name="reason" id="return-reason-select" class="form-select" required>
                        <option value="damaged">Damaged during delivery</option>
                        <option value="defective">Defective / Hardware issue</option>
                        <option value="wrong_product">Wrong product received</option>
                        <option value="missing_item">Missing accessories or item</option>
                        <option value="other">Other reason</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="return-quantity-input" class="form-label">Quantity to Return *</label>
                    <input type="number" name="quantity" id="return-quantity-input" class="form-input" min="1" max="10" value="1" required />
                </div>

                <div class="form-group">
                    <label for="return-desc-input" class="form-label">Detailed Description of Issue *</label>
                    <textarea name="description" id="return-desc-input" class="form-textarea" rows="4" placeholder="Please describe what is wrong with the product..." required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="return-image-input" class="form-label">Attachment / Photo of Issue (Optional, max 5MB)</label>
                    <input type="file" name="image" id="return-image-input" class="form-input" accept="image/jpeg,image/png,image/webp" />
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="TechModal.close('return-request-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Return Request</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchReturnTab(tabName, btnEl) {
    document.querySelectorAll('.return-tab-pane').forEach(pane => pane.style.display = 'none');
    document.querySelectorAll('.account-tabs-bar .order-filter-pill').forEach(btn => btn.classList.remove('active'));
    const target = document.getElementById('tab-' + tabName);
    if (target) target.style.display = 'block';
    if (btnEl) btnEl.classList.add('active');
}

function openReturnModal(orderId, orderItemId, productId, productName, maxQty) {
    document.getElementById('return-modal-order-id').value = orderId;
    document.getElementById('return-modal-item-id').value = orderItemId;
    document.getElementById('return-modal-product-id').value = productId;
    document.getElementById('return-modal-product-name').textContent = productName;
    const qtyInput = document.getElementById('return-quantity-input');
    if (qtyInput) {
        qtyInput.max = maxQty || 1;
        qtyInput.value = 1;
    }
    TechModal.open('return-request-modal');
}
</script>
