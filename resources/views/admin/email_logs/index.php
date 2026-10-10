<div style="max-width:1440px;margin:0 auto;display:flex;flex-direction:column;gap:24px;">

    <!-- Header -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
        <div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
                <h1 style="font-size:22px;font-weight:700;color:var(--admin-text);letter-spacing:-0.02em;margin:0;">Email Notifications &amp; Logs</h1>
                <span style="background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;font-size:12px;font-weight:600;padding:2px 10px;border-radius:9999px;">
                    <?= (int) ($stats['total'] ?? 0) ?> logged
                </span>
            </div>
            <p style="font-size:13px;color:var(--admin-muted);margin:0;">Audit transactional emails, failure traces, order notices, and inventory warnings.</p>
        </div>
        <div>
            <button type="button" onclick="document.getElementById('testEmailModal').style.display='flex';"
                    style="background:var(--admin-accent);color:#fff;border:none;padding:9px 16px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:7px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Dispatch Test Email
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($flashSuccess = \App\Core\Session::getFlash('success')): ?>
        <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:12px 16px;border-radius:8px;font-size:13px;display:flex;align-items:center;gap:8px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <?= \App\Core\View::e($flashSuccess) ?>
        </div>
    <?php endif; ?>
    <?php if ($flashError = \App\Core\Session::getFlash('error')): ?>
        <div style="background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:12px 16px;border-radius:8px;font-size:13px;display:flex;align-items:center;gap:8px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= \App\Core\View::e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;">
        <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;padding:18px;">
            <div style="font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px;">Total Dispatched</div>
            <div style="font-size:26px;font-weight:700;color:var(--admin-text);"><?= (int)($stats['total'] ?? 0) ?></div>
            <div style="font-size:12px;color:var(--admin-muted);margin-top:2px;">All outbound notifications</div>
        </div>
        <div style="background:var(--admin-surface);border:1px solid #A7F3D0;border-radius:12px;padding:18px;">
            <div style="font-size:11px;font-weight:600;color:#065F46;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px;">Delivered / Sent</div>
            <div style="font-size:26px;font-weight:700;color:#059669;"><?= (int)($stats['sent'] ?? 0) ?></div>
            <div style="font-size:12px;color:#6EE7B7;margin-top:2px;">Accepted by mail transport</div>
        </div>
        <div style="background:var(--admin-surface);border:1px solid #FECACA;border-radius:12px;padding:18px;">
            <div style="font-size:11px;font-weight:600;color:#991B1B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px;">Failed / Errors</div>
            <div style="font-size:26px;font-weight:700;color:#EF4444;"><?= (int)($stats['failed'] ?? 0) ?></div>
            <div style="font-size:12px;color:#FCA5A5;margin-top:2px;">SMTP / DNS timeout</div>
        </div>
        <div style="background:var(--admin-surface);border:1px solid #BAE6FD;border-radius:12px;padding:18px;">
            <div style="font-size:11px;font-weight:600;color:#075985;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px;">Simulated (Dev)</div>
            <div style="font-size:26px;font-weight:700;color:#0284C7;"><?= (int)($stats['simulated'] ?? 0) ?></div>
            <div style="font-size:12px;color:#7DD3FC;margin-top:2px;">Mocked test dispatches</div>
        </div>
    </div>

    <!-- Status Tabs + Search -->
    <?php
        $currStatus    = strtolower($filters['status'] ?? 'all');
        $searchParam   = !empty($filters['search'])   ? '&search='   . urlencode($filters['search'])   : '';
        $templateParam = !empty($filters['template']) ? '&template=' . urlencode($filters['template']) : '';
    ?>
    <div style="background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:12px;overflow:hidden;">
        <!-- Tabs -->
        <div style="display:flex;gap:0;border-bottom:1px solid var(--admin-border);padding:0 20px;overflow-x:auto;">
            <?php
            $statusTabs = [
                'all'       => 'All Logs (' . (int)($stats['total']     ?? 0) . ')',
                'sent'      => 'Sent ('     . (int)($stats['sent']      ?? 0) . ')',
                'failed'    => 'Failed ('   . (int)($stats['failed']    ?? 0) . ')',
                'simulated' => 'Simulated (' . (int)($stats['simulated'] ?? 0) . ')',
            ];
            foreach ($statusTabs as $key => $label):
                $active = ($currStatus === $key);
            ?>
                <a href="/admin/email-logs?status=<?= $key ?><?= $searchParam ?><?= $templateParam ?>"
                   style="padding:13px 16px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;border-bottom:2px solid <?= $active ? 'var(--admin-accent)' : 'transparent' ?>;color:<?= $active ? 'var(--admin-accent)' : 'var(--admin-muted)' ?>;display:inline-block;">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Search & Filter -->
        <div style="padding:14px 20px;border-bottom:1px solid var(--admin-border);background:#F8FAFC;">
            <form method="GET" action="/admin/email-logs" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                <input type="hidden" name="status" value="<?= \App\Core\View::e($currStatus) ?>">
                <div style="flex:1;min-width:260px;position:relative;">
                    <input type="text" name="search"
                           value="<?= \App\Core\View::e($filters['search'] ?? '') ?>"
                           placeholder="Search recipient, subject..."
                           style="width:100%;background:#fff;border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 14px 8px 36px;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
                    <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--admin-muted);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <div style="min-width:200px;">
                    <select name="template"
                            style="width:100%;background:#fff;border:1px solid var(--admin-border);color:var(--admin-text);padding:8px 12px;border-radius:8px;font-size:13px;outline:none;">
                        <option value="">All Templates</option>
                        <optgroup label="Customer Templates">
                            <?php foreach (['customer/welcome'=>'Welcome','customer/verify_email'=>'Email Verification','customer/order_placed'=>'Order Placed','customer/payment_received'=>'Payment Received','customer/order_processing'=>'Order Processing','customer/order_shipped'=>'Order Shipped','customer/order_delivered'=>'Order Delivered','customer/password_reset'=>'Password Reset'] as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= ($filters['template'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Admin Templates">
                            <?php foreach (['admin/new_order'=>'Admin New Order','admin/payment_received'=>'Admin Payment Received','admin/low_stock'=>'Admin Low Stock'] as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= ($filters['template'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <button type="submit"
                        style="background:var(--admin-accent);color:#fff;border:none;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                    Search
                </button>
                <?php if (!empty($filters['search']) || !empty($filters['template']) || $currStatus !== 'all'): ?>
                    <a href="/admin/email-logs"
                       style="color:var(--admin-muted);text-decoration:none;font-size:13px;padding:8px;">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Table Header -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 20px;border-bottom:1px solid var(--admin-border);">
            <h2 style="font-size:14px;font-weight:600;color:var(--admin-text);margin:0;">Dispatched Notifications Log</h2>
            <span style="font-size:12px;color:var(--admin-muted);">
                Showing <strong><?= count($logs) ?></strong> of <strong><?= $totalLogs ?></strong> entries
            </span>
        </div>

        <!-- Table -->
        <?php if (empty($logs)): ?>
            <div style="text-align:center;padding:60px 20px;color:var(--admin-muted);">
                <div style="font-size:36px;margin-bottom:12px;opacity:0.4;">✉️</div>
                <div style="font-weight:600;font-size:15px;color:var(--admin-text);margin-bottom:5px;">No email records found</div>
                <p style="font-size:13px;margin:0;max-width:420px;margin-left:auto;margin-right:auto;">
                    <?= !empty($filters['search']) || !empty($filters['template']) || $currStatus !== 'all'
                        ? 'Try adjusting your search or template filter.'
                        : 'Dispatched notifications will appear here automatically when triggered.' ?>
                </p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <?php foreach (['Timestamp','Recipient','Subject','Template','Status','Details'] as $h): ?>
                                <th style="padding:11px 16px;font-size:11px;font-weight:600;color:var(--admin-muted);text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid var(--admin-border);"><?= $h ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr style="border-bottom:1px solid var(--admin-border);">
                                <td style="padding:12px 16px;color:var(--admin-muted);font-size:12px;white-space:nowrap;vertical-align:middle;">
                                    <?= $log->getFormattedCreatedAt() ?>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;">
                                    <div style="font-weight:600;color:var(--admin-text);"><?= \App\Core\View::e($log->recipient_name ?: 'Recipient') ?></div>
                                    <div style="font-size:12px;color:#2563EB;"><?= \App\Core\View::e($log->recipient_email) ?></div>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;color:var(--admin-text);max-width:280px;">
                                    <div><?= \App\Core\View::e($log->subject) ?></div>
                                    <?php if (!empty($log->error_message)): ?>
                                        <div style="color:#EF4444;font-size:11px;margin-top:3px;font-family:monospace;">
                                            Error: <?= \App\Core\View::e($log->error_message) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;">
                                    <span style="display:inline-block;background:#F1F5F9;color:#475569;font-size:11px;font-family:monospace;padding:3px 8px;border-radius:4px;">
                                        <?= \App\Core\View::e($log->template) ?>
                                    </span>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;text-align:center;">
                                    <?php if ($log->status === 'sent'): ?>
                                        <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:600;padding:3px 10px;border-radius:9999px;">Sent</span>
                                    <?php elseif ($log->status === 'failed'): ?>
                                        <span style="background:#FEE2E2;color:#991B1B;font-size:11px;font-weight:600;padding:3px 10px;border-radius:9999px;">Failed</span>
                                    <?php elseif ($log->status === 'simulated'): ?>
                                        <span style="background:#DBEAFE;color:#1E40AF;font-size:11px;font-weight:600;padding:3px 10px;border-radius:9999px;">Simulated</span>
                                    <?php else: ?>
                                        <span style="background:#F3F4F6;color:#6B7280;font-size:11px;font-weight:600;padding:3px 10px;border-radius:9999px;"><?= \App\Core\View::e($log->status) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;text-align:right;">
                                    <button type="button"
                                            onclick='viewPayload(<?= json_encode($log->getPayloadArray(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                            style="background:var(--admin-surface);color:var(--admin-text);border:1px solid var(--admin-border);padding:4px 10px;border-radius:6px;font-size:11px;cursor:pointer;font-weight:500;">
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
                <div style="padding:14px 20px;border-top:1px solid var(--admin-border);display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12px;color:var(--admin-muted);">Page <?= $currentPage ?> of <?= $totalPages ?></span>
                    <div style="display:flex;gap:6px;">
                        <?php if ($currentPage > 1): ?>
                            <a href="/admin/email-logs?page=<?= $currentPage - 1 ?>&status=<?= urlencode($currStatus) ?><?= $searchParam ?><?= $templateParam ?>"
                               style="background:var(--admin-surface);color:var(--admin-text);border:1px solid var(--admin-border);padding:6px 12px;border-radius:6px;font-size:12px;text-decoration:none;">&larr; Prev</a>
                        <?php endif; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="/admin/email-logs?page=<?= $currentPage + 1 ?>&status=<?= urlencode($currStatus) ?><?= $searchParam ?><?= $templateParam ?>"
                               style="background:var(--admin-surface);color:var(--admin-text);border:1px solid var(--admin-border);padding:6px 12px;border-radius:6px;font-size:12px;text-decoration:none;">Next &rarr;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</div>

<!-- Test Email Modal -->
<div id="testEmailModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.5);z-index:999;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border:1px solid var(--admin-border);border-radius:14px;max-width:460px;width:100%;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,0.15);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 style="margin:0;font-size:16px;color:var(--admin-text);font-weight:700;">Dispatch Test Notification</h3>
            <button type="button" onclick="document.getElementById('testEmailModal').style.display='none';"
                    style="background:transparent;border:none;color:var(--admin-muted);font-size:20px;cursor:pointer;line-height:1;">&times;</button>
        </div>
        <form method="POST" action="/admin/email-logs/test" style="display:flex;flex-direction:column;gap:16px;">
            <?= csrf_field() ?>
            <div style="display:flex;flex-direction:column;gap:5px;">
                <label style="font-size:13px;font-weight:600;color:var(--admin-text);">Test Template Type</label>
                <select name="test_type" style="width:100%;padding:9px 13px;background:#F8FAFC;border:1px solid var(--admin-border);border-radius:8px;color:var(--admin-text);font-size:13px;outline:none;">
                    <option value="welcome">Customer Welcome Email</option>
                    <option value="low_stock">Admin Low Stock Alert</option>
                    <option value="password_reset">Customer Password Reset Email</option>
                </select>
            </div>
            <div style="display:flex;flex-direction:column;gap:5px;">
                <label style="font-size:13px;font-weight:600;color:var(--admin-text);">Recipient Email <span style="color:#EF4444;">*</span></label>
                <input type="email" name="recipient_email" required placeholder="test@example.com"
                       style="width:100%;padding:9px 13px;background:#F8FAFC;border:1px solid var(--admin-border);border-radius:8px;color:var(--admin-text);font-size:13px;outline:none;box-sizing:border-box;">
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:4px;">
                <button type="button" onclick="document.getElementById('testEmailModal').style.display='none';"
                        style="background:transparent;border:1px solid var(--admin-border);color:var(--admin-muted);padding:9px 16px;border-radius:8px;font-size:13px;cursor:pointer;">
                    Cancel
                </button>
                <button type="submit"
                        style="background:var(--admin-accent);color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                    Dispatch Email
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Payload Inspection Modal -->
<div id="payloadModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.5);z-index:999;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border:1px solid var(--admin-border);border-radius:14px;max-width:600px;width:100%;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,0.15);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;font-size:16px;color:var(--admin-text);font-weight:700;">Template Payload JSON</h3>
            <button type="button" onclick="document.getElementById('payloadModal').style.display='none';"
                    style="background:transparent;border:none;color:var(--admin-muted);font-size:20px;cursor:pointer;line-height:1;">&times;</button>
        </div>
        <pre id="payloadContent" style="background:#F8FAFC;border:1px solid var(--admin-border);border-radius:8px;padding:16px;color:#1D4ED8;font-size:12px;overflow:auto;max-height:380px;margin:0;"></pre>
    </div>
</div>

<script>
function viewPayload(data) {
    document.getElementById('payloadContent').textContent = JSON.stringify(data, null, 2);
    document.getElementById('payloadModal').style.display = 'flex';
}
</script>
