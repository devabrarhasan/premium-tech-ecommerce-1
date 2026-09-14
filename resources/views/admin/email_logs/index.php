<div style="max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #FFF;">Email Notifications &amp; Logs</h1>
                <span style="background: rgba(37, 99, 235, 0.15); color: #60A5FA; border: 1px solid rgba(37, 99, 235, 0.3); font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                    <?= (int) ($stats['total'] ?? 0) ?> logged
                </span>
            </div>
            <p style="font-size: 13px; color: var(--admin-muted);">Audit automated transactional emails, failure traces, order status notices, and inventory warnings (PRD Section 103).</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="document.getElementById('testEmailModal').style.display='flex';" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <span>✉️</span> Dispatch Test Email
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #34D399; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span>✓</span> <?= \App\Core\View::e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #F87171; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span>⚠️</span> <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- KPI Metric Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- Card 1: Total -->
        <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: var(--admin-muted); font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Dispatched</div>
            <div style="font-size: 26px; font-weight: 700; color: #FFF;"><?= (int) ($stats['total'] ?? 0) ?></div>
            <div style="font-size: 12px; color: var(--admin-muted); margin-top: 4px;">All outbound notifications</div>
        </div>

        <!-- Card 2: Sent -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #34D399; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Delivered / Sent</div>
            <div style="font-size: 26px; font-weight: 700; color: #34D399;"><?= (int) ($stats['sent'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(52, 211, 153, 0.7); margin-top: 4px;">Accepted by mail transport</div>
        </div>

        <!-- Card 3: Failed -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #F87171; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Failed / Errors</div>
            <div style="font-size: 26px; font-weight: 700; color: #F87171;"><?= (int) ($stats['failed'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(248, 113, 113, 0.7); margin-top: 4px;">SMTP socket or DNS timeout</div>
        </div>

        <!-- Card 4: Simulated -->
        <div style="background: var(--admin-surface); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 18px;">
            <div style="font-size: 12px; color: #38BDF8; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Simulated (Dev)</div>
            <div style="font-size: 26px; font-weight: 700; color: #38BDF8;"><?= (int) ($stats['simulated'] ?? 0) ?></div>
            <div style="font-size: 12px; color: rgba(56, 189, 248, 0.7); margin-top: 4px;">Mocked test dispatches</div>
        </div>
    </div>

    <!-- Status Tabs -->
    <?php
        $currStatus = strtolower($filters['status'] ?? 'all');
        $searchParam = !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '';
        $templateParam = !empty($filters['template']) ? '&template=' . urlencode($filters['template']) : '';
    ?>
    <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--admin-border); margin-bottom: 20px; overflow-x: auto; padding-bottom: 2px;">
        <a href="/admin/email-logs?status=all<?= $searchParam ?><?= $templateParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'all' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'all' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            All Logs (<?= (int) ($stats['total'] ?? 0) ?>)
        </a>
        <a href="/admin/email-logs?status=sent<?= $searchParam ?><?= $templateParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'sent' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'sent' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Sent (<?= (int) ($stats['sent'] ?? 0) ?>)
        </a>
        <a href="/admin/email-logs?status=failed<?= $searchParam ?><?= $templateParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'failed' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'failed' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Failed (<?= (int) ($stats['failed'] ?? 0) ?>)
        </a>
        <a href="/admin/email-logs?status=simulated<?= $searchParam ?><?= $templateParam ?>" 
           style="padding: 10px 16px; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?= $currStatus === 'simulated' ? 'var(--admin-accent)' : 'transparent' ?>; color: <?= $currStatus === 'simulated' ? '#FFF' : 'var(--admin-muted)' ?>; white-space: nowrap;">
            Simulated (<?= (int) ($stats['simulated'] ?? 0) ?>)
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; padding: 16px; margin-bottom: 24px;">
        <form method="GET" action="/admin/email-logs" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="status" value="<?= \App\Core\View::e($currStatus) ?>">

            <div style="flex: 1; min-width: 260px; position: relative;">
                <input type="text" 
                       name="search" 
                       value="<?= \App\Core\View::e($filters['search'] ?? '') ?>" 
                       placeholder="Search recipient email, name, or subject..." 
                       style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 14px 9px 36px; border-radius: 8px; font-size: 13px; outline: none;">
                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--admin-muted); font-size: 14px;">🔍</span>
            </div>

            <div style="min-width: 200px;">
                <select name="template" style="width: 100%; background: var(--admin-bg); border: 1px solid var(--admin-border); color: #FFF; padding: 9px 12px; border-radius: 8px; font-size: 13px; outline: none;">
                    <option value="">All Templates</option>
                    <optgroup label="Customer Templates">
                        <option value="customer/welcome" <?= ($filters['template'] ?? '') === 'customer/welcome' ? 'selected' : '' ?>>Welcome</option>
                        <option value="customer/verify_email" <?= ($filters['template'] ?? '') === 'customer/verify_email' ? 'selected' : '' ?>>Email Verification</option>
                        <option value="customer/order_placed" <?= ($filters['template'] ?? '') === 'customer/order_placed' ? 'selected' : '' ?>>Order Placed</option>
                        <option value="customer/payment_received" <?= ($filters['template'] ?? '') === 'customer/payment_received' ? 'selected' : '' ?>>Payment Received</option>
                        <option value="customer/order_processing" <?= ($filters['template'] ?? '') === 'customer/order_processing' ? 'selected' : '' ?>>Order Processing</option>
                        <option value="customer/order_shipped" <?= ($filters['template'] ?? '') === 'customer/order_shipped' ? 'selected' : '' ?>>Order Shipped</option>
                        <option value="customer/order_delivered" <?= ($filters['template'] ?? '') === 'customer/order_delivered' ? 'selected' : '' ?>>Order Delivered</option>
                        <option value="customer/password_reset" <?= ($filters['template'] ?? '') === 'customer/password_reset' ? 'selected' : '' ?>>Password Reset</option>
                    </optgroup>
                    <optgroup label="Admin Templates">
                        <option value="admin/new_order" <?= ($filters['template'] ?? '') === 'admin/new_order' ? 'selected' : '' ?>>Admin New Order</option>
                        <option value="admin/payment_received" <?= ($filters['template'] ?? '') === 'admin/payment_received' ? 'selected' : '' ?>>Admin Payment Received</option>
                        <option value="admin/low_stock" <?= ($filters['template'] ?? '') === 'admin/low_stock' ? 'selected' : '' ?>>Admin Low Stock</option>
                    </optgroup>
                </select>
            </div>

            <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                Filter
            </button>

            <?php if (!empty($filters['search']) || !empty($filters['template']) || $currStatus !== 'all'): ?>
                <a href="/admin/email-logs" style="background: transparent; color: var(--admin-muted); border: 1px solid var(--admin-border); padding: 9px 14px; border-radius: 8px; font-size: 13px; text-decoration: none;">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Logs Table Card -->
    <div style="background: var(--admin-surface); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-size: 15px; font-weight: 600; color: #FFF; margin: 0;">Dispatched Notifications Log</h2>
                <div style="font-size: 12px; color: var(--admin-muted); margin-top: 2px;">
                    Immutable transactional audit log of customer and administrative notifications.
                </div>
            </div>
            <div style="font-size: 12px; color: var(--admin-muted);">
                Showing <strong><?= count($logs) ?></strong> of <strong><?= $totalLogs ?></strong> entries
            </div>
        </div>

        <?php if (empty($logs)): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 42px; margin-bottom: 12px; opacity: 0.6;">✉️</div>
                <h3 style="font-size: 16px; font-weight: 600; color: #FFF; margin-bottom: 6px;">No email records found</h3>
                <p style="font-size: 13px; color: var(--admin-muted); max-width: 420px; margin: 0 auto 20px;">
                    <?= !empty($filters['search']) || !empty($filters['template']) || $currStatus !== 'all' ? 'Try adjusting your search query or template filter.' : 'Dispatched notifications will appear here automatically when triggered by customer or admin events.' ?>
                </p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--admin-border); background: rgba(255,255,255,0.02);">
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; width: 140px;">Timestamp</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Recipient</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Subject</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600;">Template</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; text-align: center; width: 100px;">Status</th>
                            <th style="padding: 12px 16px; color: var(--admin-muted); font-weight: 600; text-align: right; width: 100px;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr style="border-bottom: 1px solid var(--admin-border);">
                                <td style="padding: 12px 16px; color: var(--admin-muted); font-size: 12px; vertical-align: middle;">
                                    <?= $log->getFormattedCreatedAt() ?>
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #FFF;"><?= \App\Core\View::e($log->recipient_name ?: 'Recipient') ?></div>
                                    <div style="font-size: 12px; color: #38BDF8;"><?= \App\Core\View::e($log->recipient_email) ?></div>
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle; color: #FFF;">
                                    <?= \App\Core\View::e($log->subject) ?>
                                    <?php if (!empty($log->error_message)): ?>
                                        <div style="color: #F87171; font-size: 11px; margin-top: 4px; font-family: monospace;">
                                            Error: <?= \App\Core\View::e($log->error_message) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <span style="display: inline-block; background: rgba(255,255,255,0.06); color: #CBD5E1; font-size: 11px; font-family: monospace; padding: 3px 8px; border-radius: 4px;">
                                        <?= \App\Core\View::e($log->template) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center;">
                                    <?php if ($log->status === 'sent'): ?>
                                        <span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                            Sent
                                        </span>
                                    <?php elseif ($log->status === 'failed'): ?>
                                        <span style="background: rgba(239, 68, 68, 0.15); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                            Failed
                                        </span>
                                    <?php elseif ($log->status === 'simulated'): ?>
                                        <span style="background: rgba(56, 189, 248, 0.15); color: #38BDF8; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                            Simulated
                                        </span>
                                    <?php else: ?>
                                        <span style="background: rgba(107, 114, 128, 0.15); color: #9CA3AF; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                            <?= \App\Core\View::e($log->status) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: right;">
                                    <button type="button" 
                                            onclick='viewPayload(<?= json_encode($log->getPayloadArray(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                            style="background: var(--admin-surface); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 4px 8px; border-radius: 6px; font-size: 11px; cursor: pointer;">
                                        Payload
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 12px; color: var(--admin-muted);">
                        Page <?= $currentPage ?> of <?= $totalPages ?>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <?php if ($currentPage > 1): ?>
                            <a href="/admin/email-logs?page=<?= $currentPage - 1 ?>&status=<?= urlencode($currStatus) ?><?= $searchParam ?><?= $templateParam ?>" style="background: var(--admin-bg); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                                &larr; Prev
                            </a>
                        <?php endif; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="/admin/email-logs?page=<?= $currentPage + 1 ?>&status=<?= urlencode($currStatus) ?><?= $searchParam ?><?= $templateParam ?>" style="background: var(--admin-bg); color: var(--admin-text); border: 1px solid var(--admin-border); padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none;">
                                Next &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Test Email Modal -->
<div id="testEmailModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--admin-border); border-radius: 12px; max-width: 480px; width: 100%; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 16px; color: #FFF; font-weight: 700;">Dispatch Test Notification</h3>
            <button type="button" onclick="document.getElementById('testEmailModal').style.display='none';" style="background: transparent; border: none; color: var(--admin-muted); font-size: 18px; cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="/admin/email-logs/test">
            <?= csrf_field() ?>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                    Test Template Type
                </label>
                <select name="test_type" style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;">
                    <option value="welcome">Customer Welcome Email</option>
                    <option value="low_stock">Admin Low Stock Alert</option>
                    <option value="password_reset">Customer Password Reset Email</option>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #FFF; margin-bottom: 6px;">
                    Recipient Email Address <span style="color: #EF4444;">*</span>
                </label>
                <input type="email" 
                       name="recipient_email" 
                       required 
                       placeholder="test@example.com" 
                       style="width: 100%; padding: 10px 14px; background: #0E1117; border: 1px solid var(--admin-border); border-radius: 8px; color: #FFF; font-size: 13px;">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('testEmailModal').style.display='none';" style="background: transparent; border: 1px solid var(--admin-border); color: var(--admin-muted); padding: 9px 16px; border-radius: 8px; font-size: 13px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--admin-accent); color: #FFF; border: none; padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Dispatch Email
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Payload Inspection Modal -->
<div id="payloadModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); z-index: 999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #111827; border: 1px solid var(--admin-border); border-radius: 12px; max-width: 600px; width: 100%; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h3 style="margin: 0; font-size: 16px; color: #FFF; font-weight: 700;">Template Payload JSON</h3>
            <button type="button" onclick="document.getElementById('payloadModal').style.display='none';" style="background: transparent; border: none; color: var(--admin-muted); font-size: 18px; cursor: pointer;">&times;</button>
        </div>
        <pre id="payloadContent" style="background: #080B10; border: 1px solid var(--admin-border); border-radius: 8px; padding: 16px; color: #38BDF8; font-size: 12px; overflow: auto; max-height: 380px;"></pre>
    </div>
</div>

<script>
function viewPayload(data) {
    document.getElementById('payloadContent').textContent = JSON.stringify(data, null, 2);
    document.getElementById('payloadModal').style.display = 'flex';
}
</script>
