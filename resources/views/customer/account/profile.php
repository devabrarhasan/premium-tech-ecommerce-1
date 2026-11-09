<?php
    /**
     * Customer Profile Management View (PRD Section 70 & Worklog Step 30)
     * Fields: Name, Email, Phone, Avatar
     * 
     * @var object|array $user
     * @var int $wishlistCount
     * @var string $activeTab
     * @var array $breadcrumbs
     * @var string $pageTitle
     */
    use App\Core\View;
    use App\Core\Session;

    $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
    $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');
    $userEmail = is_array($user) ? ($user['email'] ?? '') : ($user->email ?? '');
    $userPhone = is_array($user) ? ($user['phone'] ?? '') : ($user->phone ?? '');
    $userAvatar = is_array($user) ? ($user['avatar'] ?? null) : ($user->avatar ?? null);
    $userInitials = strtoupper(mb_substr(trim($userName), 0, 2) ?: 'C');
    $createdAt = is_array($user) ? ($user['created_at'] ?? null) : ($user->created_at ?? null);
    $memberSince = $createdAt ? date('F Y', strtotime($createdAt)) : 'Recent Member';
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

            <!-- Main Profile Area (PRD Section 70) -->
            <main class="account-main-content">

                <!-- Section Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">My Profile</h1>
                        <p class="section-subtitle">Manage your personal details, contact information, and account preferences.</p>
                    </div>
                    <div class="header-extra-action">
                        <a href="<?= url('/account/settings#personal-info') ?>" class="btn btn-secondary btn-sm" title="Manage in Account Settings">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                            <span>Go to Settings</span>
                        </a>
                    </div>
                </div>

                <!-- Unified Settings Banner -->
                <div style="background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); border: 1px solid #FED7AA; border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFEDD5; color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 14px; color: #1E3A8A;">Unified Account Settings Available</div>
                            <div style="font-size: 12.5px; color: #475569;">Profile and Security settings are now conveniently managed in one place under Account Settings.</div>
                        </div>
                    </div>
                    <a href="<?= url('/account/settings#personal-info') ?>" class="btn btn-primary btn-sm" style="font-size: 13px; padding: 7px 16px; border-radius: 8px;">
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

                <!-- Profile Overview Card (PRD Section 70) -->
                <div class="profile-hero-card">
                    <div class="profile-hero-avatar-wrap">
                        <?php if (!empty($userAvatar)): ?>
                            <img src="<?= View::e($userAvatar) ?>" alt="<?= View::e($userName) ?>" class="profile-hero-avatar-img" />
                        <?php else: ?>
                            <div class="profile-hero-avatar-initials"><?= View::e($userInitials) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="profile-hero-info">
                        <div class="profile-hero-name-row">
                            <h2 class="profile-hero-name"><?= View::e($userName) ?></h2>
                            <span class="account-badge badge-active">Active Customer</span>
                        </div>
                        <p class="profile-hero-meta">
                            <span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                                <?= View::e($userEmail) ?>
                            </span>
                            <?php if (!empty($userPhone)): ?>
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                    </svg>
                                    <?= View::e($userPhone) ?>
                                </span>
                            <?php endif; ?>
                            <span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                Member since <?= View::e($memberSince) ?>
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Profile Edit Form (PRD Section 70) -->
                <div class="account-card profile-form-card">
                    <div class="card-header-clean">
                        <h2 class="card-title-clean">Personal Details</h2>
                        <span class="card-desc-clean">Keep your personal contact information up to date for deliveries and invoices.</span>
                    </div>

                    <form action="/account/profile" method="POST" enctype="multipart/form-data" class="account-form">
                        <?= csrf_field() ?>

                        <div class="form-row-grid">
                            <!-- Full Name -->
                            <div class="form-group-custom">
                                <label for="profile_name" class="form-label-custom">
                                    Full Name <span class="required-mark">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                    <input type="text" 
                                           id="profile_name" 
                                           name="name" 
                                           value="<?= View::e($userName) ?>" 
                                           class="input-custom with-icon" 
                                           required 
                                           minlength="2" 
                                           placeholder="Your full legal name" />
                                </div>
                            </div>

                            <!-- Email Address (Primary Identity) -->
                            <div class="form-group-custom">
                                <label for="profile_email" class="form-label-custom">
                                    Email Address <span class="helper-text">(Account Identity)</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                    <input type="email" 
                                           id="profile_email" 
                                           name="email" 
                                           value="<?= View::e($userEmail) ?>" 
                                           class="input-custom with-icon readonly-input" 
                                           readonly 
                                           title="Email cannot be changed directly for security reasons" />
                                </div>
                            </div>
                        </div>

                        <div class="form-row-grid">
                            <!-- Phone Number -->
                            <div class="form-group-custom">
                                <label for="profile_phone" class="form-label-custom">
                                    Phone Number
                                </label>
                                <div class="input-icon-wrap">
                                    <svg class="input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                    </svg>
                                    <input type="tel" 
                                           id="profile_phone" 
                                           name="phone" 
                                           value="<?= View::e($userPhone) ?>" 
                                           class="input-custom with-icon" 
                                           placeholder="e.g. 01712345678" />
                                </div>
                                <span class="input-hint">Used by couriers for real-time delivery coordination.</span>
                            </div>

                            <!-- Avatar Upload or URL -->
                            <div class="form-group-custom">
                                <label for="profile_avatar" class="form-label-custom">
                                    Profile Picture
                                </label>
                                <div class="avatar-input-wrapper">
                                    <input type="file" 
                                           id="profile_avatar" 
                                           name="avatar" 
                                           accept="image/jpeg,image/png,image/webp,image/gif" 
                                           class="file-input-custom" />
                                </div>
                                <span class="input-hint">Supported formats: JPG, PNG, WEBP. Max 3MB.</span>
                            </div>
                        </div>

                        <!-- Optional Avatar URL -->
                        <div class="form-group-custom" style="margin-top: 10px;">
                            <label for="profile_avatar_url" class="form-label-custom">
                                Or Avatar Image URL <span class="helper-text">(Optional)</span>
                            </label>
                            <input type="url" 
                                   id="profile_avatar_url" 
                                   name="avatar_url" 
                                   value="<?= !empty($userAvatar) && str_starts_with($userAvatar, 'http') ? View::e($userAvatar) : '' ?>" 
                                   class="input-custom" 
                                   placeholder="https://example.com/avatar.jpg" />
                        </div>

                        <div class="form-actions-bar">
                            <button type="submit" class="btn btn-primary btn-save-profile">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Shortcuts Grid -->
                <div class="account-shortcuts-grid">
                    <a href="/account/addresses" class="shortcut-card">
                        <div class="shortcut-icon icon-blue">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="shortcut-text">
                            <h3>Delivery Addresses</h3>
                            <p>Manage shipping locations and set primary address.</p>
                        </div>
                        <span class="shortcut-arrow">&rarr;</span>
                    </a>

                    <a href="/account/security" class="shortcut-card">
                        <div class="shortcut-icon icon-amber">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <div class="shortcut-text">
                            <h3>Security & Password</h3>
                            <p>Update credentials and protect your account session.</p>
                        </div>
                        <span class="shortcut-arrow">&rarr;</span>
                    </a>
                </div>

            </main>

        </div>

    </div>
</div>
