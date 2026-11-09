<?php
    /**
     * Customer Warranty & Service Portal (Specification Section 16)
     * 
     * @var object|array $user
     * @var array $warrantyProducts
     * @var array $serviceRequests
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $userPhone = is_array($user) ? ($user['phone'] ?? '') : ($user->phone ?? '');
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

            <!-- Main Warranty Content (Section 16) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Warranty &amp; Service Care</h1>
                        <p class="section-subtitle">Track authorized brand warranties, request hardware servicing, and monitor repair milestones.</p>
                    </div>
                </div>

                <!-- Tabs: Purchased Hardware Products vs Service Requests History (Coupons Structure) -->
                <div class="coupon-tabs-container account-tabs-bar" style="margin-bottom: 24px; background: transparent; border: none; padding: 0;">
                    <div class="coupon-filter-nav order-filter-tabs">
                        <button type="button" class="coupon-tab-btn order-filter-pill active" onclick="switchWarrantyTab('products', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                                <span>Covered Products</span>
                                <span class="tab-count-badge pill-count"><?= count($warrantyProducts) ?></span>
                            </div>
                        </button>
                        <button type="button" class="coupon-tab-btn order-filter-pill" onclick="switchWarrantyTab('requests', this)">
                            <div class="tab-btn-content">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                                <span>Service Requests</span>
                                <span class="tab-count-badge pill-count"><?= count($serviceRequests) ?></span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Covered Products -->
                <div class="warranty-tab-pane" id="tab-w-products">
                    <?php if (empty($warrantyProducts)): ?>
                        <div class="account-empty-card">
                            <div class="empty-card-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                            <h3 class="empty-card-title">No delivered hardware found</h3>
                            <p class="empty-card-desc">Once your ordered hardware (laptops, phones, peripherals) is delivered, warranty coverage will appear here automatically.</p>
                            <a href="<?= url('/products') ?>" class="btn btn-primary">Browse Tech Products</a>
                        </div>
                    <?php else: ?>
                        <div class="warranty-cards-grid">
                            <?php foreach ($warrantyProducts as $prod): ?>
                                <div class="warranty-card <?= $prod['is_expired'] ? 'card-expired' : 'card-active' ?>">
                                    <div class="warranty-card-top">
                                        <div class="warranty-thumb-wrap">
                                            <?php if (!empty($prod['thumbnail'])): ?>
                                                <img src="<?= View::e($prod['thumbnail']) ?>" alt="<?= View::e($prod['product_name']) ?>" />
                                            <?php else: ?>
                                                <div class="thumb-placeholder">💻</div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="warranty-header-info">
                                            <span class="warranty-order-num font-mono">Order #<?= View::e($prod['order_number']) ?></span>
                                            <h4 class="warranty-prod-title">
                                                <?php if (!empty($prod['product_slug'])): ?>
                                                    <a href="<?= url('/product/' . $prod['product_slug']) ?>"><?= View::e($prod['product_name']) ?></a>
                                                <?php else: ?>
                                                    <?= View::e($prod['product_name']) ?>
                                                <?php endif; ?>
                                            </h4>
                                            <span class="warranty-status-tag <?= $prod['is_expired'] ? 'tag-expired' : 'tag-active' ?>">
                                                <?= $prod['is_expired'] ? '● Warranty Expired' : '● Official Coverage Active' ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="warranty-meta-grid">
                                        <div class="meta-cell">
                                            <span class="cell-label">Purchase Date:</span>
                                            <span class="cell-val"><?= $prod['purchase_date'] ?></span>
                                        </div>
                                        <div class="meta-cell">
                                            <span class="cell-label">Duration:</span>
                                            <span class="cell-val"><?= View::e($prod['warranty_duration']) ?></span>
                                        </div>
                                        <div class="meta-cell">
                                            <span class="cell-label">Warranty Ends:</span>
                                            <span class="cell-val font-bold"><?= $prod['warranty_ends'] ?></span>
                                        </div>
                                    </div>

                                    <div class="warranty-card-actions">
                                        <a href="<?= url('/warranty') ?>" target="_blank" class="btn btn-ghost btn-sm">
                                            View Policy
                                        </a>
                                        <?php if (!$prod['is_expired']): ?>
                                            <button type="button" class="btn btn-primary btn-sm" onclick="openServiceModal(<?= (int)$prod['order_id'] ?>, <?= (int)$prod['product_id'] ?>, '<?= View::e(addslashes($prod['product_name'])) ?>')">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                                <span>Request Service</span>
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary btn-sm" disabled title="Warranty expired for this product">
                                                Coverage Expired
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: Service Requests History -->
                <div class="warranty-tab-pane" id="tab-w-requests" style="display: none;">
                    <?php if (empty($serviceRequests)): ?>
                        <div class="account-empty-card">
                            <h3 class="empty-card-title">No service requests submitted</h3>
                            <p class="empty-card-desc">If your hardware encounters any issues, you can submit a repair or replacement request directly from the Covered Products tab.</p>
                        </div>
                    <?php else: ?>
                        <div class="requests-timeline-list">
                            <?php foreach ($serviceRequests as $req): ?>
                                <?php 
                                    $reqStatus = strtolower((string)$req['status']);
                                    $date = date('d M Y, h:i A', strtotime($req['created_at']));
                                ?>
                                <div class="request-card">
                                    <div class="request-card-header">
                                        <div>
                                            <span class="request-number font-mono font-bold">#<?= View::e($req['request_number']) ?></span>
                                            <span class="request-order-ref">Order #<?= View::e($req['order_number']) ?></span>
                                        </div>
                                        <span class="account-badge badge-<?= $reqStatus ?>">
                                            <?= ucwords(str_replace('_', ' ', $reqStatus)) ?>
                                        </span>
                                    </div>
                                    <div class="request-card-body">
                                        <div class="request-product-row">
                                            <strong><?= View::e($req['product_name'] ?? 'Product') ?></strong>
                                            <span class="meta-tag">Issue: <?= ucwords(str_replace('_', ' ', $req['issue_type'])) ?></span>
                                        </div>
                                        <p class="request-desc"><?= View::e($req['description']) ?></p>
                                        <div style="font-size: 13px; color: var(--text-secondary); margin-top: 6px;">
                                            Contact Phone: <strong><?= View::e($req['contact_phone']) ?></strong>
                                        </div>
                                        <?php if (!empty($req['admin_notes'])): ?>
                                            <div class="request-admin-reply">
                                                <strong>Service Center Update:</strong> <?= View::e($req['admin_notes']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="request-card-footer">
                                        <span class="request-time">Logged on <?= $date ?></span>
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

<!-- Request Service Modal Form (Section 16) -->
<div class="account-modal-overlay" id="service-request-modal" style="display: none;">
    <div class="account-modal-dialog">
        <div class="account-modal-header">
            <div class="modal-header-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <div>
                <h3 class="modal-title">Request Hardware Service</h3>
                <p class="modal-subtitle" id="service-modal-product-name"></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="TechModal.close('service-request-modal')" aria-label="Close modal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form method="POST" action="<?= url('/account/warranty/service-request') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" id="service-modal-order-id" value="" />
            <input type="hidden" name="product_id" id="service-modal-product-id" value="" />

            <div class="account-modal-body">
                <div class="form-group">
                    <label for="service-issue-type" class="form-label">Issue Classification *</label>
                    <select name="issue_type" id="service-issue-type" class="form-select" required>
                        <option value="hardware_defect">Hardware defect / won't power on</option>
                        <option value="performance_issue">Performance / Thermal throttling</option>
                        <option value="display_screen">Display / Screen pixel issue</option>
                        <option value="battery_power">Battery / Charging problem</option>
                        <option value="connectivity">Port / Wi-Fi / Bluetooth failure</option>
                        <option value="other">Other issue</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service-phone" class="form-label">Contact Phone Number *</label>
                    <input type="tel" name="contact_phone" id="service-phone" class="form-input" value="<?= View::e($userPhone) ?>" placeholder="+8801XXXXXXXXX" required />
                </div>

                <div class="form-group">
                    <label for="service-desc" class="form-label">Symptom Description *</label>
                    <textarea name="description" id="service-desc" class="form-textarea" rows="4" placeholder="Describe the failure symptoms, error messages, or condition..." required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="service-attach" class="form-label">Optional Photo / Screenshot (max 5MB)</label>
                    <input type="file" name="attachment" id="service-attach" class="form-input" accept="image/jpeg,image/png,image/webp,application/pdf" />
                </div>
            </div>

            <div class="account-modal-footer">
                <button type="button" class="btn btn-secondary" onclick="TechModal.close('service-request-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Service Request</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchWarrantyTab(tabName, btnEl) {
    document.querySelectorAll('.warranty-tab-pane').forEach(pane => pane.style.display = 'none');
    document.querySelectorAll('.account-tabs-bar .order-filter-pill').forEach(btn => btn.classList.remove('active'));
    const target = document.getElementById('tab-w-' + tabName);
    if (target) target.style.display = 'block';
    if (btnEl) btnEl.classList.add('active');
}

function openServiceModal(orderId, productId, productName) {
    document.getElementById('service-modal-order-id').value = orderId;
    document.getElementById('service-modal-product-id').value = productId;
    document.getElementById('service-modal-product-name').textContent = productName;
    TechModal.open('service-request-modal');
}
</script>
