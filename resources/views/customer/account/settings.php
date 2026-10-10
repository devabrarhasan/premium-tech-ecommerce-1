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
    $createdAt = is_array($user) ? ($user['created_at'] ?? null) : ($user->created_at ?? null);
    $memberSince = $createdAt ? date('F Y', strtotime($createdAt)) : 'Recent Member';

    $currentIp = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Modern Web Browser';
    $isChrome = stripos($userAgent, 'Chrome') !== false;
    $browserName = $isChrome ? 'Chrome / Chromium' : (stripos($userAgent, 'Firefox') !== false ? 'Firefox' : 'Web Browser');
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
                        <p class="section-subtitle">Manage your personal profile, security credentials, active sessions, and preferences.</p>
                    </div>
                </div>

                <!-- Settings Section Quick Navigation -->
                <div class="settings-nav-pills">
                    <a href="#personal-info" class="settings-pill-link active">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Profile Info</span>
                    </a>
                    <a href="#password-security" class="settings-pill-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Password &amp; Security</span>
                    </a>
                    <a href="#sessions-device" class="settings-pill-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        <span>Active Session</span>
                    </a>
                    <a href="#danger-zone" class="settings-pill-link text-danger">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>Danger Zone</span>
                    </a>
                </div>

                <!-- 1. PERSONAL INFORMATION CARD -->
                <section id="personal-info" class="account-card settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon icon-blue">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Personal Profile Information</h2>
                            <p class="settings-card-sub">Update your contact information and display avatar.</p>
                        </div>
                    </div>

                    <form action="<?= url('/account/settings/profile') ?>" method="POST" enctype="multipart/form-data" class="settings-form">
                        <?= csrf_field() ?>

                        <div class="profile-avatar-row">
                            <div class="profile-current-avatar">
                                <?php if (!empty($userAvatar)): ?>
                                    <img src="<?= url($userAvatar) ?>" alt="<?= View::e($userName) ?>" class="avatar-img-circle" />
                                <?php else: ?>
                                    <div class="avatar-initials-circle"><?= View::e($userInitials) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="profile-avatar-upload-info">
                                <label for="avatar-file" class="btn btn-outline btn-sm">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span>Upload New Avatar</span>
                                </label>
                                <input type="file" id="avatar-file" name="avatar" accept="image/*" class="visually-hidden" onchange="previewAvatar(this)">
                                <small class="form-hint">Accepted formats: JPG, PNG, WEBP (Max 2MB). Recommended square 256x256.</small>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="profile-name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="profile-name" name="name" class="form-control" value="<?= View::e($userName) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="profile-phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" id="profile-phone" name="phone" class="form-control" value="<?= View::e($userPhone) ?>" placeholder="+880 1XXXXXXXXX" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="profile-email" class="form-label">Email Address</label>
                            <input type="email" id="profile-email" class="form-control bg-light" value="<?= View::e($userEmail) ?>" readonly disabled>
                            <small class="form-hint">To update your verified email address, please contact support.</small>
                        </div>

                        <div class="settings-card-footer">
                            <button type="submit" class="btn btn-primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- 2. PASSWORD & SECURITY CARD -->
                <section id="password-security" class="account-card settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon icon-emerald">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Change Password</h2>
                            <p class="settings-card-sub">Ensure your account is using a long, random password to stay secure.</p>
                        </div>
                    </div>

                    <form action="<?= url('/account/settings/password') ?>" method="POST" class="settings-form">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                                <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Minimum 8 characters" minlength="8" required>
                                <small class="form-hint">At least 8 characters with letters &amp; numbers.</small>
                            </div>

                            <div class="form-group">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" placeholder="Confirm new password" minlength="8" required>
                            </div>
                        </div>

                        <div class="settings-card-footer">
                            <button type="submit" class="btn btn-primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- 3. SESSION & DEVICE CARD -->
                <section id="sessions-device" class="account-card settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon icon-purple">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Active Session &amp; Device</h2>
                            <p class="settings-card-sub">Information about your current session and connection.</p>
                        </div>
                    </div>

                    <div class="session-device-item">
                        <div class="device-icon-circle">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        </div>
                        <div class="device-details">
                            <div class="device-name-row">
                                <span class="device-name"><?= View::e($browserName) ?> on Current OS</span>
                                <span class="device-badge active-now">
                                    <span class="pulse-dot"></span> This Device (Active Now)
                                </span>
                            </div>
                            <div class="device-meta">
                                <span>IP: <?= View::e($currentIp) ?></span>
                                <span>·</span>
                                <span>Member since: <?= View::e($memberSince) ?></span>
                            </div>
                        </div>
                        <div class="device-action">
                            <a href="<?= url('/logout') ?>" class="btn btn-outline btn-sm">Sign Out</a>
                        </div>
                    </div>
                </section>

                <!-- 4. DANGER ZONE: ACCOUNT DELETION -->
                <section id="danger-zone" class="account-card settings-card danger-zone-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon icon-danger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div>
                            <h2 class="settings-card-title text-danger">Danger Zone</h2>
                            <p class="settings-card-sub">Irreversible actions that affect your customer account.</p>
                        </div>
                    </div>

                    <div class="danger-zone-content">
                        <div class="danger-zone-desc">
                            <h4>Delete Customer Account</h4>
                            <p>Once your account is deleted, your profile, personal details, addresses, and wishlist items will be permanently erased. Past processed order records may be retained for statutory tax and warranty obligations.</p>
                        </div>
                        <div class="danger-zone-cta">
                            <button type="button" class="btn btn-danger" onclick="TechModal.open('delete-account-modal')">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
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
<div id="delete-account-modal" class="account-modal-overlay" style="display:none;">
    <div class="account-modal-dialog">
        <div class="modal-header modal-header-danger">
            <h3 class="modal-title">Delete Customer Account</h3>
            <button type="button" class="modal-close-btn" onclick="TechModal.close('delete-account-modal')">&times;</button>
        </div>
        <form action="<?= url('/account/settings/delete-account') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="alert-box alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span><strong>Warning:</strong> This action cannot be undone. All your saved addresses, cart items, and wishlist will be erased immediately.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Enter your password to confirm <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Your current password" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Type <strong>DELETE</strong> in all capitals to proceed <span class="text-danger">*</span></label>
                    <input type="text" name="confirm_delete" class="form-control" placeholder="DELETE" required autocomplete="off">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="TechModal.close('delete-account-modal')">Cancel</button>
                <button type="submit" class="btn btn-danger">Permanently Delete Account</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var container = document.querySelector('.profile-current-avatar');
            if (container) {
                container.innerHTML = '<img src="' + e.target.result + '" class="avatar-img-circle" alt="Preview">';
            }
        };
        reader.readAsDataURL(input.files[0]);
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
