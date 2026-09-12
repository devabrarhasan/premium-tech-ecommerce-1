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
                        <li>TechStore representatives will never call or message asking for your password.</li>
                        <li>If you suspect unauthorized activity, change your password immediately and contact support.</li>
                    </ul>
                </div>

            </main>

        </div>

    </div>
</div>
