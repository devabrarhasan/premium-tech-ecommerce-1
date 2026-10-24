<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\NotificationRepository;
use PDO;

class AdminNotificationController extends Controller
{
    private NotificationRepository $notifRepo;

    public function __construct(?NotificationRepository $notifRepo = null)
    {
        $this->notifRepo = $notifRepo ?? new NotificationRepository();
    }

    /**
     * Admin Notifications Management Dashboard.
     * Dedicated center for monitoring store alerts, customer notices, and system events.
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 30;

        $validTabs = ['all', 'marked', 'account', 'order', 'order_status', 'payment', 'review', 'stock', 'promotions'];
        $activeTab = strtolower(trim((string) $request->query('tab', 'all')));
        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'all';
        }

        $data = $this->notifRepo->getNotificationsForAdmin($activeTab, $page, $perPage);
        $stats = $this->notifRepo->getStatsForAdmin();

        return $this->view('admin/notifications/index', [
            'pageTitle' => 'Notifications Center — ' . config('app.name', 'TechStore') . ' Admin',
            'notifications' => $data['notifications'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'stats' => $stats,
            'activeTab' => $activeTab,
        ], 'layouts/admin');
    }

    /**
     * Mark a single notification as read (moves it to Marked tab).
     */
    public function markAsRead(Request $request, int|string|null $id = null): Response
    {
        $notifId = (int) ($id !== null && $id !== '' ? $id : ($request->input('id', $request->post('id', 0))));
        $success = $notifId > 0 ? $this->notifRepo->markAsReadAdmin($notifId) : false;
        $tab = trim((string) ($request->input('tab', $request->query('tab', 'all'))));

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "Notification marked as read." : "Failed to update notification.",
                'stats' => $stats
            ]);
        }

        if ($success) {
            Session::flash('success', "Notification marked as read.");
        } else {
            Session::flash('error', "Failed to update notification.");
        }

        return $this->redirect('/admin/notifications?tab=' . urlencode($tab));
    }

    /**
     * Mark all notifications in a specific tab as read.
     */
    public function markTabAsRead(Request $request): Response
    {
        $tab = strtolower(trim((string) ($request->input('tab', $request->query('tab', 'all')))));
        $success = $this->notifRepo->markTabAsReadAdmin($tab);

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "All notifications in this tab have been marked as read." : "Failed to update notifications.",
                'stats' => $stats
            ]);
        }

        Session::flash('success', "All notifications in this tab have been marked as read.");
        return $this->redirect('/admin/notifications?tab=' . urlencode($tab));
    }

    /**
     * Mark all notifications across all tabs as read.
     */
    public function markAllAsRead(Request $request): Response
    {
        $success = $this->notifRepo->markAllAsReadAdmin();
        $tab = trim((string) ($request->input('tab', $request->query('tab', 'all'))));

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "All notifications have been marked as read." : "Failed to update notifications.",
                'stats' => $stats
            ]);
        }

        Session::flash('success', "All notifications have been marked as read.");
        return $this->redirect('/admin/notifications?tab=' . urlencode($tab));
    }

    /**
     * Delete a notification record.
     */
    public function delete(Request $request, int|string|null $id = null): Response
    {
        $notifId = (int) ($id !== null && $id !== '' ? $id : ($request->input('id', $request->post('id', 0))));
        $success = $notifId > 0 ? $this->notifRepo->deleteAdmin($notifId) : false;

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "Notification #{$notifId} deleted." : "Failed to delete notification.",
                'stats' => $stats
            ]);
        }

        if ($success) {
            Session::flash('success', "Notification #{$notifId} has been deleted.");
        } else {
            Session::flash('error', "Failed to delete notification #{$notifId}.");
        }

        return $this->redirect('/admin/notifications');
    }

    /**
     * Delete all notifications permanently across all tabs and categories.
     */
    public function deleteAll(Request $request): Response
    {
        $success = $this->notifRepo->deleteAllAdmin();

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "All notifications have been deleted permanently." : "Failed to delete notifications.",
                'stats' => $stats
            ]);
        }

        Session::flash('success', "All notifications have been deleted permanently.");
        return $this->redirect('/admin/notifications');
    }

    /**
     * Delete all notifications belonging to the specified tab.
     */
    public function deleteTab(Request $request): Response
    {
        $tab = trim((string) ($request->input('tab', $request->post('tab', 'all'))));
        $success = $this->notifRepo->deleteTabAdmin($tab);

        if ($request->isAjax()) {
            $stats = $this->notifRepo->getStatsForAdmin();
            return Response::json([
                'success' => $success,
                'message' => $success ? "All notifications in this tab have been deleted." : "Failed to delete tab notifications.",
                'stats' => $stats
            ]);
        }

        Session::flash('success', "All notifications in '{$tab}' tab have been deleted.");
        return $this->redirect('/admin/notifications?tab=' . urlencode($tab));
    }

    /**
     * Compose and dispatch a custom notification to a customer or broadcast to all.
     */
    public function send(Request $request): Response
    {
        $target = trim((string) $request->post('target_user', 'all'));
        $type = trim((string) $request->post('type', 'system'));
        $title = trim((string) $request->post('title', ''));
        $message = trim((string) $request->post('message', ''));
        $link = trim((string) $request->post('link', ''));

        if ($title === '' || $message === '') {
            Session::flash('error', 'Notification title and message content are required.');
            return $this->redirect('/admin/notifications');
        }

        $userId = ($target !== 'all' && is_numeric($target)) ? (int) $target : null;

        $dispatched = $this->notifRepo->broadcastNotification(
            $type,
            $title,
            $message,
            !empty($link) ? $link : null,
            $userId
        );

        Session::flash('success', "Successfully dispatched {$dispatched} notification(s).");
        return $this->redirect('/admin/notifications');
    }

    /**
     * Fetch recent notifications dynamically for admin header dropdown (last 3).
     */
    public function recent(Request $request): Response
    {
        $limit = max(1, min(10, (int) $request->query('limit', 3)));
        $notifications = $this->notifRepo->getRecentForAdmin($limit);
        $unreadCount = $this->notifRepo->getUnreadCountAdmin();

        return $this->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications,
        ]);
    }
}
