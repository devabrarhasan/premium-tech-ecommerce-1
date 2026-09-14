<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\Admin\SettingService;

/**
 * Admin Settings Controller
 * Phase 15 — Step 44 (PRD Section 101, 151 & Worklog Step 44)
 */
class AdminSettingController extends Controller
{
    private SettingService $settingService;

    public function __construct(?SettingService $settingService = null)
    {
        $this->settingService = $settingService ?? SettingService::getInstance();
    }

    /**
     * Display the Admin Settings Dashboard with tabbed navigation.
     * Route: GET /admin/settings
     */
    public function index(Request $request): Response
    {
        $activeTab = strtolower(trim((string) $request->query('tab', 'general')));
        $validTabs = array_keys(SettingService::GROUPS);

        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'general';
        }

        $allSettings = $this->settingService->getAllGrouped();

        return $this->view('admin/settings/index', [
            'pageTitle' => SettingService::GROUPS[$activeTab] . ' — ' . config('app.name', 'TechStore') . ' Admin',
            'activeTab' => $activeTab,
            'groups' => SettingService::GROUPS,
            'settings' => $allSettings,
            'flashSuccess' => Session::getFlash('success'),
            'flashError' => Session::getFlash('error'),
        ]);
    }

    /**
     * Update settings for a specific group.
     * Route: POST /admin/settings
     */
    public function update(Request $request): Response
    {
        $group = strtolower(trim((string) $request->input('group', 'general')));
        $validTabs = array_keys(SettingService::GROUPS);

        if (!in_array($group, $validTabs, true)) {
            Session::flash('error', "Invalid settings group requested.");
            return $this->redirect('/admin/settings');
        }

        $result = $this->settingService->saveGroup($group, $request->all(), $_FILES ?? []);

        if ($result['success']) {
            $this->logAdminAction("settings_update_{$group}", "Updated configuration for {$group} settings.");
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/admin/settings?tab=' . urlencode($group));
    }

    /**
     * Audit log helper for administrative trace.
     */
    private function logAdminAction(string $action, string $description): void
    {
        try {
            $db = Database::getConnection();
            $adminId = Session::get('admin_id') ? (int) Session::get('admin_id') : 1;
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $stmt = $db->prepare(
                "INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`, `created_at`)
                 VALUES (:admin_id, :action, 'settings', 0, :description, :ip, NOW())"
            );
            $stmt->execute([
                'admin_id' => $adminId,
                'action' => $action,
                'description' => $description,
                'ip' => $ip,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking log failure
        }
    }
}
