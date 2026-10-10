<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\OrderRepository;
use App\Services\Mail\MailService;

class AdminOrderController extends Controller
{
    private OrderRepository $orderRepo;
    private MailService $mailService;

    public function __construct(
        ?OrderRepository $orderRepo = null,
        ?MailService $mailService = null
    ) {
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->mailService = $mailService ?? new MailService();
    }

    /**
     * Admin Orders Listing with Search, Filters, and KPIs (PRD Section 90).
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 15;

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => trim((string) $request->query('status', 'all')),
            'payment_method' => trim((string) $request->query('payment_method', 'all')),
            'payment_status' => trim((string) $request->query('payment_status', 'all')),
            'date_from' => trim((string) $request->query('date_from', '')),
            'date_to' => trim((string) $request->query('date_to', '')),
        ];

        $data = $this->orderRepo->getOrdersForAdmin($filters, $page, $perPage);

        return $this->view('admin/orders/index', [
            'pageTitle' => 'Orders Management — ' . config('app.name', 'TechStore') . ' Admin',
            'orders' => $data['orders'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'statusCounts' => $data['status_counts'],
            'kpis' => $data['kpis'],
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Admin Order Details Inspection (PRD Section 91).
     */
    public function show(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('id', 0)));
        $order = $this->orderRepo->findOrderForAdmin($orderId);

        if (!$order) {
            Session::flash('error', 'The requested order could not be found.');
            return $this->redirect('/admin/orders');
        }

        return $this->view('admin/orders/show', [
            'pageTitle' => 'Order #' . ($order['order_number'] ?? $orderId) . ' — ' . config('app.name', 'TechStore') . ' Admin',
            'order' => $order,
        ], 'layouts/admin');
    }

    /**
     * Update Order Fulfillment Status (PRD Section 91 & Worklog Pages 19-20).
     */
    public function updateStatus(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $newStatus = trim((string) $request->post('order_status', ''));
        $notes = trim((string) $request->post('status_notes', ''));

        $allowedStatuses = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered', 'cancelled', 'failed', 'returned', 'refunded'];
        if (!in_array($newStatus, $allowedStatuses, true)) {
            Session::flash('error', 'Invalid order status selected.');
            return $this->redirect('/admin/orders/' . $orderId);
        }

        $adminName = Session::get('admin_name', 'Administrator');
        $updated = $this->orderRepo->updateOrderAdmin($orderId, [
            'order_status' => $newStatus,
            'status_notes' => !empty($notes) ? $notes : null,
        ], $adminName);

        if ($updated) {
            Session::flash('success', 'Order fulfillment status updated to ' . ucfirst($newStatus) . '.');

            // Dispatch Lifecycle Status Email (PRD Section 103)
            try {
                $orderRecord = $this->orderRepo->findById($orderId);
                if ($orderRecord) {
                    if ($newStatus === 'processing') {
                        $this->mailService->sendOrderProcessing($orderRecord);
                    } elseif ($newStatus === 'shipped') {
                        $this->mailService->sendOrderShipped($orderRecord, $notes ?: null);
                    } elseif ($newStatus === 'delivered') {
                        $this->mailService->sendOrderDelivered($orderRecord);
                    }
                }
            } catch (\Throwable $mailErr) {
                // Non-blocking
            }
        } else {
            Session::flash('error', 'Failed to update order status.');
        }

        if ($request->isAjax() || $request->isJson() || $request->header('Accept') === 'application/json') {
            return $this->json([
                'success' => $updated,
                'new_status' => $newStatus,
                'message' => $updated ? 'Order status updated to ' . ucfirst($newStatus) . '.' : 'Failed to update order status.',
            ]);
        }

        return $this->redirect('/admin/orders/' . $orderId);
    }

    /**
     * Update Order Courier Name and Tracking Code (PRD Section 91 & Orders Revamp).
     */
    public function updateTracking(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $courierName = trim((string) $request->post('courier_name', ''));
        $trackingCode = trim((string) $request->post('tracking_code', ''));
        $adminName = Session::get('admin_name', 'Administrator');

        $updated = $this->orderRepo->updateTrackingAdmin($orderId, $courierName, $trackingCode, $adminName);

        $displayTracking = '-';
        if (!empty($courierName) && !empty($trackingCode)) {
            $displayTracking = $courierName . ': ' . $trackingCode;
        } elseif (!empty($courierName)) {
            $displayTracking = $courierName;
        } elseif (!empty($trackingCode)) {
            $displayTracking = $trackingCode;
        }

        if ($request->isAjax() || $request->isJson() || $request->header('Accept') === 'application/json') {
            return $this->json([
                'success' => $updated,
                'message' => $updated ? 'Courier tracking details updated successfully.' : 'Failed to update tracking details.',
                'courier_name' => $courierName,
                'tracking_code' => $trackingCode,
                'display_tracking' => $displayTracking,
            ]);
        }

        if ($updated) {
            Session::flash('success', 'Tracking details updated successfully.');
        } else {
            Session::flash('error', 'Failed to update tracking details.');
        }

        return $this->redirect('/admin/orders');
    }

    /**
     * Soft-delete Order from Admin Display (DB record preserved with deleted_at timestamp).
     */
    public function delete(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $adminName = Session::get('admin_name', 'Administrator');

        $deleted = $this->orderRepo->softDeleteOrderAdmin($orderId, $adminName);

        if ($request->isAjax() || $request->isJson() || $request->header('Accept') === 'application/json') {
            return $this->json([
                'success' => $deleted,
                'message' => $deleted ? 'Order removed from display successfully.' : 'Failed to remove order.',
            ]);
        }

        if ($deleted) {
            Session::flash('success', 'Order removed from display successfully.');
        } else {
            Session::flash('error', 'Failed to remove order.');
        }

        return $this->redirect('/admin/orders');
    }

    /**
     * Return JSON payload with full order details and items for quick invoice preview modal.
     */
    public function invoiceData(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('id', 0)));
        $order = $this->orderRepo->findOrderForAdmin($orderId);

        if (!$order) {
            return $this->json(['success' => false, 'message' => 'The requested order was not found.'], 404);
        }

        $items = $this->orderRepo->getOrderItems($orderId);
        $order['items'] = $items;

        return $this->json([
            'success' => true,
            'order' => $order,
        ]);
    }

    /**
     * Clean Printable Invoice for Admin.
     */
    public function printInvoice(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('id', 0)));
        $order = $this->orderRepo->findOrderForAdmin($orderId);

        if (!$order) {
            Session::flash('error', 'Order not found.');
            return $this->redirect('/admin/orders');
        }

        $items = $this->orderRepo->getOrderItems($orderId);
        $order['items'] = $items;

        return $this->view('admin/orders/invoice', [
            'order' => $order,
            'pageTitle' => 'Invoice #' . ($order['order_number'] ?? $orderId) . ' — ' . config('app.name', 'TechStore'),
        ]);
    }

    /**
     * Update Order Payment Status.
     */
    public function updatePayment(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $newPaymentStatus = trim((string) $request->post('payment_status', ''));

        $allowedPaymentStatuses = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'];
        if (!in_array($newPaymentStatus, $allowedPaymentStatuses, true)) {
            Session::flash('error', 'Invalid payment status selected.');
            return $this->redirect('/admin/orders/' . $orderId);
        }

        $adminName = Session::get('admin_name', 'Administrator');
        $updated = $this->orderRepo->updateOrderAdmin($orderId, [
            'payment_status' => $newPaymentStatus,
        ], $adminName);

        if ($updated) {
            Session::flash('success', 'Payment status updated to ' . ucfirst($newPaymentStatus) . '.');
        } else {
            Session::flash('error', 'Failed to update payment status.');
        }

        return $this->redirect('/admin/orders/' . $orderId);
    }

    /**
     * Update Internal Admin Notes (PRD Section 91).
     * "Admin notes must never appear to customer."
     */
    public function updateNotes(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $internalNotes = trim((string) $request->post('internal_notes', ''));

        $updated = $this->orderRepo->updateOrderAdmin($orderId, [
            'internal_notes' => $internalNotes,
        ]);

        if ($updated) {
            Session::flash('success', 'Internal notes updated successfully.');
        } else {
            Session::flash('error', 'Failed to save internal notes.');
        }

        return $this->redirect('/admin/orders/' . $orderId);
    }

    /**
     * Cancel Order from Admin and Restore Inventory Stock.
     */
    public function cancel(Request $request, int|string|null $id = null): Response
    {
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->post('order_id', 0)));
        $reason = trim((string) $request->post('cancel_reason', ''));
        $adminName = Session::get('admin_name', 'Administrator');

        $cancelled = $this->orderRepo->cancelOrderAdmin($orderId, $reason, $adminName);

        if ($cancelled) {
            Session::flash('success', 'Order has been cancelled and inventory stock has been restored.');
        } else {
            Session::flash('error', 'Failed to cancel order.');
        }

        return $this->redirect('/admin/orders/' . $orderId);
    }
}
