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
        $perPage = 15;

        $filters = [
            'type' => trim((string) $request->query('type', 'all')),
            'status' => trim((string) $request->query('status', 'all')),
            'search' => trim((string) $request->query('search', '')),
        ];

        $data = $this->notifRepo->getNotificationsForAdmin($filters, $page, $perPage);
        $stats = $this->notifRepo->getStatsForAdmin();

        // Retrieve customer users list for compose notification modal
        $db = Database::getConnection();
        $usersStmt = $db->query("SELECT id, name, email FROM users ORDER BY name ASC LIMIT 200");
        $customers = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->view('admin/notifications/index', [
            'pageTitle' => 'Notifications Center — ' . config('app.name', 'TechStore') . ' Admin',
            'notifications' => $data['notifications'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'stats' => $stats,
            'filters' => $filters,
            'customers' => $customers,
        ], 'layouts/admin');
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, int|string|null $id = null): Response
    {
        $notifId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $success = $this->notifRepo->markAsReadAdmin($notifId);

        if ($request->isAjax()) {
            return Response::json([
                'success' => $success,
                'message' => $success ? "Notification #{$notifId} marked as read." : "Failed to update notification."
            ]);
        }

        if ($success) {
            Session::flash('success', "Notification #{$notifId} marked as read.");
        } else {
            Session::flash('error', "Failed to update notification #{$notifId}.");
        }

        return $this->redirect('/admin/notifications');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Request $request): Response
    {
        $success = $this->notifRepo->markAllAsReadAdmin();

        if ($request->isAjax()) {
            return Response::json([
                'success' => $success,
                'message' => $success ? "All unread notifications marked as read." : "Failed to update notifications."
            ]);
        }

        Session::flash('success', "All unread notifications have been marked as read.");
        return $this->redirect('/admin/notifications');
    }

    /**
     * Delete a notification record.
     */
    public function delete(Request $request, int|string|null $id = null): Response
    {
        $notifId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $success = $this->notifRepo->deleteAdmin($notifId);

        if ($request->isAjax()) {
            return Response::json([
                'success' => $success,
                'message' => $success ? "Notification #{$notifId} deleted." : "Failed to delete notification."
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
}
