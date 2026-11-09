<?php
    /**
     * Customer Security & Password Change View (Worklog Page 18 & Step 30)
     * 
     * @var object|array $user
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $userEmail = is_array($user) ? ($user['email'] ?? '') : ($user->email ?? '');
    $updatedAt = is_array($user) ? ($user['updated_at'] ?? null) : ($user->updated_at ?? null);
    $lastUpdated = $updatedAt ? date('M d, Y', strtotime($updatedAt)) : 'Never';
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

            <!-- Main Security Area (Worklog Page 18) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Security & Password</h1>
                        <p class="section-subtitle">Keep your account guarded with strong credentials and real-time session protections.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="<?= url('/account/settings#password-security') ?>" class="btn btn-secondary btn-sm" title="Manage in Account Settings">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0 2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                            <span>Go to Settings</span>
                        </a>
                    </div>
                </div>

                <!-- Unified Settings Banner -->
                <div style="background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); border: 1px solid #FED7AA; border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFEDD5; color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0 2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 14px; color: #1E3A8A;">Unified Account Settings Available</div>
                            <div style="font-size: 12.5px; color: #475569;">Security credentials and password management are now conveniently managed under Account Settings.</div>
                        </div>
                    </div>
                    <a href="<?= url('/account/settings#password-security') ?>" class="btn btn-primary btn-sm" style="font-size: 13px; padding: 7px 16px; border-radius: 8px;">
                        Open Account Settings →
                    </a>
                </div>

                <!-- Flash Notifications -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="alert-box alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Security Overview Card -->
                <div class="security-overview-card">
                    <div class="security-overview-header">
                        <div class="security-badge-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </div>
                        <div class="security-overview-info">
                            <h3>Account Protection Status</h3>
                            <p>Signed in as <strong style="color: #F3F4F6;"><?= View::e($userEmail) ?></strong>. Last updated on <?= View::e($lastUpdated) ?>.</p>
                        </div>
                    </div>
                    <div class="security-status-grid">
                        <div class="security-indicator-pill active">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Argon2 / Bcrypt Password Hash</span>
                        </div>
                        <div class="security-indicator-pill active">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>CSRF Guard Active</span>
                        </div>
                        <div class="security-indicator-pill active">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Rate Limiting Protected</span>
                        </div>
                    </div>
                </div>

                <!-- Change Password Form Card (Worklog Page 18) -->
                <div class="account-card security-form-card" style="margin-top: 28px;">
                    <div class="card-header-clean">
                        <div class="card-title-wrap">
                            <h2 class="card-title-clean">Change Password</h2>
                            <span class="card-desc-clean">Enter your current password to authorize setting a new secret.</span>
                        </div>
                    </div>

                    <form action="/account/security/password" method="POST" class="account-form">
                        <?= csrf_field() ?>

                        <!-- Current Password -->
                        <div class="form-group-custom">
                            <label for="current_password" class="form-label-custom">
                                Current Password <span class="required-mark">*</span>
                            </label>
                            <div class="input-icon-wrap">
                                <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input type="password" 
                                       id="current_password" 
                                       name="current_password" 
                                       required 
                                       class="input-custom with-icon" 
                                       placeholder="Enter your current password" 
                                       autocomplete="current-password" />
                            </div>
                        </div>

                        <div class="form-row-grid">
                            <!-- New Password -->
                            <div class="form-group-custom">
                                <label for="new_password" class="form-label-custom">
                                    New Password <span class="required-mark">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                                    </svg>
                                    <input type="password" 
                                           id="new_password" 
                                           name="new_password" 
                                           required 
                                           minlength="8" 
                                           class="input-custom with-icon" 
                                           placeholder="At least 8 characters" 
                                           autocomplete="new-password" />
                                </div>
                                <span class="input-hint">Minimum 8 characters with letters, numbers, and symbols.</span>
                            </div>

                            <!-- Confirm New Password -->
                            <div class="form-group-custom">
                                <label for="new_password_confirmation" class="form-label-custom">
                                    Confirm New Password <span class="required-mark">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <input type="password" 
                                           id="new_password_confirmation" 
                                           name="new_password_confirmation" 
                                           required 
                                           minlength="8" 
                                           class="input-custom with-icon" 
                                           placeholder="Re-enter your new password" 
                                           autocomplete="new-password" />
                                </div>
                            </div>
                        </div>

                        <div class="form-actions-bar">
                            <button type="submit" class="btn btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Password Tips & Best Practices -->
                <div class="security-tips-card">
                    <h4>Security Best Practices</h4>
                    <ul class="security-tips-list">
                        <li>Never share your account password or one-time verification tokens with anyone.</li>
                        <li>ubuyee representatives will never call or message asking for your password.</li>
                        <li>If you suspect unauthorized activity, change your password immediately and contact support.</li>
                    </ul>
                </div>

            </main>

        </div>

    </div>
</div>
