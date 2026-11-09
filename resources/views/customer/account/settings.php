<?php
    /**
     * Unified Customer Account Settings (Specification Section 20 & 32)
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

            <!-- Main Settings Content Area -->
            <main class="account-main-content">

                <!-- Page Header -->
                <div class="account-section-header">
                    <div class="section-title-wrap">
                        <h1 class="page-main-heading">Account Settings</h1>
                        <p class="section-subtitle">Manage your personal profile, security credentials, and preferences.</p>
                    </div>
                </div>

                <!-- Flash Alerts (Immediate Feedback) -->
                <?php if ($flashSuccess = Session::getFlash('success')): ?>
                    <div class="alert-box alert-success" role="alert" style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 500; box-shadow: 0 1px 2px rgba(16,185,129,0.08);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span><?= View::e($flashSuccess) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($flashError = Session::getFlash('error')): ?>
                    <div class="alert-box alert-danger" role="alert" style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 500; box-shadow: 0 1px 2px rgba(239,68,68,0.08);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span><?= View::e($flashError) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Settings Section Quick Navigation -->
                <div class="settings-nav-pills" style="margin-bottom: 24px;">
                    <a href="#personal-info" class="settings-pill-link active">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Profile Info</span>
                    </a>
                    <a href="#password-security" class="settings-pill-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Password &amp; Security</span>
                    </a>
                    <a href="#danger-zone" class="settings-pill-link text-danger">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>Danger Zone</span>
                    </a>
                </div>

                <!-- 1. PERSONAL INFORMATION CARD -->
                <section id="personal-info" class="account-card settings-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.04);">
                    <div class="settings-card-header" style="display: flex; align-items: flex-start; gap: 14px; margin-bottom: 24px;">
                        <div class="settings-card-icon" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div>
                            <h2 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 4px;">Personal Profile Information</h2>
                            <p style="font-size: 13.5px; color: #64748B; margin: 0;">Update your contact information and display avatar.</p>
                        </div>
                    </div>

                    <form action="<?= url('/account/settings/profile') ?>" method="POST" enctype="multipart/form-data" class="settings-form" style="margin: 0;">
                        <?= csrf_field() ?>

                        <!-- Avatar Row -->
                        <div class="profile-avatar-row" style="display: flex; align-items: center; gap: 20px; padding: 18px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 24px;">
                            <div class="profile-current-avatar" style="width: 76px; height: 76px; border-radius: 50%; border: 3px solid #FED7AA; box-shadow: 0 4px 12px rgba(234,88,12,0.18); overflow: hidden; background: linear-gradient(135deg, #F97316 0%, #EA580C 100%); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <?php if (!empty($userAvatar)): ?>
                                    <img src="<?= url($userAvatar) ?>" alt="<?= View::e($userName) ?>" class="avatar-img-circle" style="width: 100%; height: 100%; object-fit: cover;" />
                                <?php else: ?>
                                    <div class="avatar-initials-circle" style="font-size: 24px; font-weight: 700; color: #FFFFFF;"><?= View::e($userInitials) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="profile-avatar-upload-info" style="flex: 1;">
                                <label for="avatar-file" class="btn-avatar-upload" style="display: inline-flex; align-items: center; gap: 8px; background: #FFFFFF; border: 1.5px solid #CBD5E1; color: #1E293B; font-weight: 600; font-size: 13px; padding: 9px 18px; border-radius: 8px; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 1px 2px rgba(15,23,42,0.05);">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span>Upload New Avatar</span>
                                </label>
                                <input type="file" id="avatar-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" style="display: none;" onchange="previewAvatar(this)">
                                <small class="form-hint" style="display: block; font-size: 12px; color: #64748B; margin-top: 8px;">
                                    Accepted formats: JPG, PNG, WEBP, GIF (Max 5MB). Recommended square 256×256.
                                </small>
                            </div>
                        </div>

                        <!-- Name & Phone Fields -->
                        <div class="form-grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label for="profile-name" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                    Full Name <span style="color: #DC2626;">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="profile-name"
                                    name="name"
                                    class="settings-form-control"
                                    value="<?= View::e($userName) ?>"
                                    placeholder="e.g. Md Alif Hasan"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="profile-phone" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                    Phone Number <span style="color: #DC2626;">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="profile-phone"
                                    name="phone"
                                    class="settings-form-control"
                                    value="<?= View::e($userPhone) ?>"
                                    placeholder="e.g. 017XXXXXXXX"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Email Field (Readonly) -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label for="profile-email" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                Email Address
                            </label>
                            <input
                                type="email"
                                id="profile-email"
                                class="settings-form-control settings-form-control-disabled"
                                value="<?= View::e($userEmail) ?>"
                                readonly
                                disabled
                            >
                            <small class="form-hint" style="display: block; font-size: 12px; color: #64748B; margin-top: 6px;">
                                To update your verified email address, please reach out to customer support.
                            </small>
                        </div>

                        <!-- Submit Footer -->
                        <div class="settings-card-footer" style="padding-top: 20px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn-primary-settings">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- 2. PASSWORD & SECURITY CARD -->
                <section id="password-security" class="account-card settings-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-top: 3.5px solid #EA580C; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.04);">
                    <div class="settings-card-header" style="display: flex; align-items: flex-start; gap: 14px; margin-bottom: 24px;">
                        <div class="settings-card-icon" style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); color: #EA580C; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div>
                            <h2 style="font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 4px;">Change Password</h2>
                            <p style="font-size: 13.5px; color: #64748B; margin: 0;">Ensure your account is using a secure, strong password.</p>
                        </div>
                    </div>

                    <form action="<?= url('/account/settings/password') ?>" method="POST" class="settings-form" style="margin: 0;">
                        <?= csrf_field() ?>

                        <!-- Current Password -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="current_password" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                Current Password <span style="color: #DC2626;">*</span>
                            </label>
                            <div class="password-input-group">
                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    class="settings-form-control password-input"
                                    placeholder="Enter your current password"
                                    required
                                    autocomplete="current-password"
                                >
                                <button
                                    type="button"
                                    class="btn-toggle-eye"
                                    onclick="togglePasswordVisibility('current_password', this)"
                                    title="Show/Hide Password"
                                    aria-label="Toggle current password visibility"
                                >
                                    <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="eye-slash-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                        <line x1="1" y1="1" x2="23" y2="23"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- New Password & Confirmation Grid -->
                        <div class="form-grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 24px;">
                            <div class="form-group">
                                <label for="new_password" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                    New Password <span style="color: #DC2626;">*</span>
                                </label>
                                <div class="password-input-group">
                                    <input
                                        type="password"
                                        id="new_password"
                                        name="new_password"
                                        class="settings-form-control password-input"
                                        placeholder="Minimum 8 characters"
                                        minlength="8"
                                        required
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        class="btn-toggle-eye"
                                        onclick="togglePasswordVisibility('new_password', this)"
                                        title="Show/Hide Password"
                                        aria-label="Toggle new password visibility"
                                    >
                                        <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="eye-slash-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                            <line x1="1" y1="1" x2="23" y2="23"/>
                                        </svg>
                                    </button>
                                </div>
                                <small class="form-hint" style="display: block; font-size: 12px; color: #64748B; margin-top: 6px;">
                                    Must be at least 8 characters long.
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="new_password_confirmation" class="form-label" style="display: block; font-size: 13.5px; font-weight: 700; color: #1E293B; margin-bottom: 7px;">
                                    Confirm New Password <span style="color: #DC2626;">*</span>
                                </label>
                                <div class="password-input-group">
                                    <input
                                        type="password"
                                        id="new_password_confirmation"
                                        name="new_password_confirmation"
                                        class="settings-form-control password-input"
                                        placeholder="Confirm new password"
                                        minlength="8"
                                        required
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        class="btn-toggle-eye"
                                        onclick="togglePasswordVisibility('new_password_confirmation', this)"
                                        title="Show/Hide Password"
                                        aria-label="Toggle confirm password visibility"
                                    >
                                        <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="eye-slash-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                            <line x1="1" y1="1" x2="23" y2="23"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Password Footer -->
                        <div class="settings-card-footer" style="padding-top: 20px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn-primary-settings">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- 3. DANGER ZONE: ACCOUNT DELETION -->
                <section id="danger-zone" class="account-card settings-card danger-zone-card" style="background: #FFFFFF; border: 1px solid #FECACA; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(239,68,68,0.04);">
                    <div class="settings-card-header" style="display: flex; align-items: flex-start; gap: 14px; margin-bottom: 20px;">
                        <div class="settings-card-icon" style="width: 44px; height: 44px; border-radius: 12px; background: #FEF2F2; color: #DC2626; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div>
                            <h2 style="font-size: 18px; font-weight: 700; color: #991B1B; margin: 0 0 4px;">Danger Zone</h2>
                            <p style="font-size: 13.5px; color: #64748B; margin: 0;">Irreversible actions that affect your customer account.</p>
                        </div>
                    </div>

                    <div class="danger-zone-content" style="display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap;">
                        <div class="danger-zone-desc" style="max-width: 600px;">
                            <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0 0 6px;">Delete Customer Account</h4>
                            <p style="font-size: 13px; color: #64748B; margin: 0; line-height: 1.6;">
                                Once your account is deleted, your profile, personal details, addresses, and wishlist items will be permanently erased. Past processed order records may be retained for statutory tax and warranty obligations.
                            </p>
                        </div>
                        <div class="danger-zone-cta">
                            <button
                                type="button"
                                class="btn-danger-settings"
                                onclick="document.getElementById('delete-account-modal').style.display='flex';"
                                style="display: inline-flex; align-items: center; gap: 8px; background: #DC2626; color: #FFFFFF; font-weight: 600; font-size: 13.5px; padding: 11px 22px; border-radius: 9px; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(220,38,38,0.25); transition: background 0.15s ease;"
                                onmouseover="this.style.background='#B91C1C';"
                                onmouseout="this.style.background='#DC2626';"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                <span>Delete Account</span>
                            </button>
                        </div>
                    </div>
                </section>

            </main>
        </div>
    </div>
</div>

<!-- Modal: Delete Account Confirmation -->
<div id="delete-account-modal" class="account-modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.65); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div class="account-modal-dialog" style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); overflow: hidden;">
        <div class="modal-header modal-header-danger" style="padding: 18px 24px; background: #FEF2F2; border-bottom: 1px solid #FEE2E2; display: flex; align-items: center; justify-content: space-between;">
            <h3 class="modal-title" style="margin: 0; font-size: 17px; font-weight: 700; color: #991B1B;">Delete Customer Account</h3>
            <button type="button" class="modal-close-btn" onclick="document.getElementById('delete-account-modal').style.display='none';" style="background: none; border: none; font-size: 24px; color: #94A3B8; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form action="<?= url('/account/settings/delete-account') ?>" method="POST" style="margin: 0; padding: 24px;">
            <?= csrf_field() ?>
            <div class="modal-body" style="display: flex; flex-direction: column; gap: 18px;">
                <div class="alert-box alert-danger" style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 14px; border-radius: 8px; font-size: 13px; line-height: 1.5; display: flex; align-items: flex-start; gap: 10px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 1px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span><strong>Warning:</strong> This action cannot be undone. All your saved addresses, cart items, and wishlist will be permanently removed.</span>
                </div>

                <div class="form-group">
                    <label class="form-label" style="display: block; font-size: 13px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                        Enter your password to confirm <span style="color: #DC2626;">*</span>
                    </label>
                    <div class="password-input-group">
                        <input
                            type="password"
                            id="delete_confirm_password"
                            name="password"
                            class="settings-form-control password-input"
                            placeholder="Your current password"
                            required
                        >
                        <button
                            type="button"
                            class="btn-toggle-eye"
                            onclick="togglePasswordVisibility('delete_confirm_password', this)"
                            title="Show/Hide Password"
                            aria-label="Toggle password visibility"
                        >
                            <svg class="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="eye-slash-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" style="display: block; font-size: 13px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">
                        Type <strong>DELETE</strong> in all capitals to proceed <span style="color: #DC2626;">*</span>
                    </label>
                    <input
                        type="text"
                        name="confirm_delete"
                        class="settings-form-control"
                        placeholder="DELETE"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>
            <div class="modal-footer" style="padding-top: 20px; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                <button
                    type="button"
                    onclick="document.getElementById('delete-account-modal').style.display='none';"
                    style="padding: 10px 18px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #475569; border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer;"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    style="padding: 10px 20px; background: #DC2626; color: #FFFFFF; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;"
                >
                    Permanently Delete Account
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Modern, robust styling for Account Settings inputs and cards */
.settings-form-control {
    width: 100% !important;
    box-sizing: border-box !important;
    height: 48px !important;
    padding: 12px 16px !important;
    border: 1.5px solid #CBD5E1 !important;
    border-radius: 10px !important;
    font-size: 14.5px !important;
    line-height: 1.5 !important;
    color: #0F172A !important;
    background-color: #FFFFFF !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.settings-form-control:focus {
    outline: none !important;
    border-color: #EA580C !important;
    box-shadow: 0 0 0 3.5px rgba(234, 88, 12, 0.15) !important;
    background-color: #FFFFFF !important;
}

.settings-form-control-disabled {
    background-color: #F8FAFC !important;
    color: #64748B !important;
    border-color: #E2E8F0 !important;
    cursor: not-allowed !important;
}

/* Password input group with eye toggle */
.password-input-group {
    position: relative !important;
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
}

.password-input-group .password-input {
    padding-right: 48px !important;
}

.btn-toggle-eye {
    position: absolute !important;
    right: 12px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    background: transparent !important;
    border: none !important;
    padding: 6px !important;
    border-radius: 6px !important;
    cursor: pointer !important;
    color: #64748B !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: color 0.15s ease, background-color 0.15s ease !important;
    z-index: 2 !important;
}

.btn-toggle-eye:hover {
    color: #EA580C !important;
    background-color: #FFF7ED !important;
}

.btn-toggle-eye:focus {
    outline: none !important;
}

/* Buttons */
.btn-primary-settings {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: linear-gradient(135deg, #F97316 0%, #EA580C 100%) !important;
    color: #FFFFFF !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    padding: 11px 24px !important;
    border-radius: 10px !important;
    border: none !important;
    cursor: pointer !important;
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35) !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.btn-primary-settings:hover {
    background: linear-gradient(135deg, #FB923C 0%, #EA580C 100%) !important;
    box-shadow: 0 6px 20px rgba(249, 115, 22, 0.45) !important;
    transform: translateY(-2px) !important;
}

.btn-avatar-upload:hover {
    border-color: #EA580C !important;
    color: #EA580C !important;
    background: #FFF7ED !important;
}

/* Quick nav pills */
.settings-nav-pills {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.settings-pill-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 18px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 999px;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}

.settings-pill-link:hover:not(.text-danger),
.settings-pill-link.active:not(.text-danger) {
    background: #FFF7ED !important;
    border: 1.5px solid #FED7AA !important;
    color: #EA580C !important;
    font-weight: 700 !important;
    box-shadow: 0 1px 3px rgba(234, 88, 12, 0.1) !important;
}

.settings-pill-link.text-danger:hover,
.settings-pill-link.text-danger.active {
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
    color: #DC2626 !important;
}
</style>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var container = document.querySelector('.profile-current-avatar');
            if (container) {
                container.innerHTML = '<img src="' + e.target.result + '" class="avatar-img-circle" style="width: 100%; height: 100%; object-fit: cover;" alt="Preview">';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePasswordVisibility(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var eyeIcon = btn.querySelector('.eye-icon');
    var eyeSlashIcon = btn.querySelector('.eye-slash-icon');

    if (input.type === 'password') {
        input.type = 'text';
        if (eyeIcon) eyeIcon.style.display = 'none';
        if (eyeSlashIcon) eyeSlashIcon.style.display = 'block';
        btn.setAttribute('aria-label', 'Hide password');
    } else {
        input.type = 'password';
        if (eyeIcon) eyeIcon.style.display = 'block';
        if (eyeSlashIcon) eyeSlashIcon.style.display = 'none';
        btn.setAttribute('aria-label', 'Show password');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var pills = document.querySelectorAll('.settings-pill-link');
    function syncPillFromHash() {
        var hash = window.location.hash || '#personal-info';
        pills.forEach(function(pill) {
            if (pill.getAttribute('href') === hash) {
                pill.classList.add('active');
            } else {
                pill.classList.remove('active');
            }
        });
    }

    pills.forEach(function(pill) {
        pill.addEventListener('click', function() {
            pills.forEach(function(p) { p.classList.remove('active'); });
            this.classList.add('active');
        });
    });

    syncPillFromHash();
    window.addEventListener('hashchange', syncPillFromHash);
});
</script>
