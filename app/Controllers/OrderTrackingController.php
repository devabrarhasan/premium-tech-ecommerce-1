<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\OrderRepository;

class OrderTrackingController extends Controller
{
    private OrderRepository $orderRepo;

    public function __construct(?OrderRepository $orderRepo = null)
    {
        $this->orderRepo = $orderRepo ?? new OrderRepository();
    }

    /**
     * Public Order Tracking Portal (Worklog Page 18 & PRD Section 69).
     */
    public function index(Request $request): Response
    {
        $orderNumber = (string) ($request->query('order_number') ?? $request->query('order_id') ?? '');
        $phone = (string) ($request->query('phone') ?? $request->query('email') ?? '');

        if (!empty($orderNumber) && !empty($phone)) {
            return $this->track($request);
        }

        return $this->view('storefront/track_order', [
            'pageTitle' => 'Track Your Order — ' . config('app.name', 'TechStore'),
            'orderNumber' => $orderNumber,
            'phone' => $phone,
            'order' => null,
            'timeline' => null,
            'searched' => false,
            'error' => null,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Track Order', 'url' => null],
            ],
        ]);
    }

    /**
     * Process Public Order Tracking Lookup (Worklog Page 18: Order ID + Phone number).
     */
    public function track(Request $request): Response
    {
        $orderNumber = trim((string) ($request->input('order_number') ?? $request->query('order_number') ?? ''));
        $phoneOrEmail = trim((string) ($request->input('phone') ?? $request->query('phone') ?? $request->input('phone_or_email') ?? ''));

        if (empty($orderNumber) || empty($phoneOrEmail)) {
            return $this->view('storefront/track_order', [
                'pageTitle' => 'Track Your Order — ' . config('app.name', 'TechStore'),
                'orderNumber' => $orderNumber,
                'phone' => $phoneOrEmail,
                'order' => null,
                'timeline' => null,
                'searched' => true,
                'error' => 'Please enter both your Order ID/Number and your Phone number or Email address.',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Track Order', 'url' => null],
                ],
            ]);
        }

        $order = $this->orderRepo->findForTracking($orderNumber, $phoneOrEmail);

        if (!$order) {
            return $this->view('storefront/track_order', [
                'pageTitle' => 'Track Your Order — ' . config('app.name', 'TechStore'),
                'orderNumber' => $orderNumber,
                'phone' => $phoneOrEmail,
                'order' => null,
                'timeline' => null,
                'searched' => true,
                'error' => "No order found matching Order ID '{$orderNumber}' and Phone/Email '{$phoneOrEmail}'. Please verify your details and try again.",
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Track Order', 'url' => null],
                ],
            ]);
        }

        $timeline = $this->buildTrackingTimeline($order);
        $returnRepo = new \App\Repositories\ReturnRequestRepository();
        $refundAppeal = $order ? $returnRepo->getByOrderId((int) $order['id']) : null;

        return $this->view('storefront/track_order', [
            'pageTitle' => 'Tracking Order #' . View::e($order['order_number']) . ' — ' . config('app.name', 'TechStore'),
            'orderNumber' => $orderNumber,
            'phone' => $phoneOrEmail,
            'order' => $order,
            'timeline' => $timeline,
            'refundAppeal' => $refundAppeal,
            'searched' => true,
            'error' => null,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Track Order', 'url' => '/track-order'],
                ['name' => 'Order #' . ($order['order_number'] ?? ''), 'url' => null],
            ],
        ]);
    }

    /**
     * Build 6-stage tracking timeline conforming to PRD Section 69 and Worklog Page 18:
     * Placed → Confirmed → Processing → Packed → Shipped → Delivered.
     */
    private function buildTrackingTimeline(array $order): array
    {
        $stages = [
            'pending' => ['key' => 'pending', 'label' => 'Order Placed', 'desc' => 'Your order has been recorded in our system.'],
            'confirmed' => ['key' => 'confirmed', 'label' => 'Confirmed', 'desc' => 'Order and payment details verified.'],
            'processing' => ['key' => 'processing', 'label' => 'Processing', 'desc' => 'Items are being prepared by warehouse.'],
            'packed' => ['key' => 'packed', 'label' => 'Packed', 'desc' => 'Items boxed and ready for courier pickup.'],
            'shipped' => ['key' => 'shipped', 'label' => 'Shipped', 'desc' => 'Handed over to courier for dispatch.'],
            'delivered' => ['key' => 'delivered', 'label' => 'Delivered', 'desc' => 'Package successfully delivered to destination.'],
        ];

        $currentStatus = strtolower((string) ($order['order_status'] ?? 'pending'));
        $history = $order['history'] ?? [];

        // Map status history timestamps
        $historyTimestamps = [];
        $historyNotes = [];
        foreach ($history as $h) {
            $st = strtolower((string) ($h['status'] ?? ''));
            if (!isset($historyTimestamps[$st])) {
                $historyTimestamps[$st] = $h['created_at'] ?? null;
                $historyNotes[$st] = $h['notes'] ?? null;
            }
        }

        if (!isset($historyTimestamps['pending'])) {
            $historyTimestamps['pending'] = $order['placed_at'] ?? $order['created_at'] ?? null;
        }

        $stageOrder = ['pending' => 0, 'confirmed' => 1, 'processing' => 2, 'packed' => 3, 'shipped' => 4, 'delivered' => 5];
        $currentStageIdx = $stageOrder[$currentStatus] ?? (in_array($currentStatus, ['cancelled', 'failed', 'returned', 'refunded']) ? -1 : 0);

        $result = [];
        foreach ($stages as $key => $meta) {
            $idx = $stageOrder[$key];
            $isComplete = false;
            $isCurrent = false;

            if ($currentStageIdx === -1) {
                $state = 'neutral';
            } elseif ($idx < $currentStageIdx) {
                $isComplete = true;
                $state = 'completed';
            } elseif ($idx === $currentStageIdx) {
                $isCurrent = true;
                $state = 'active';
            } else {
                $state = 'upcoming';
            }

            $timestamp = $historyTimestamps[$key] ?? null;
            $notes = $historyNotes[$key] ?? $meta['desc'];

            $result[] = [
                'key' => $key,
                'label' => $meta['label'],
                'description' => $notes,
                'timestamp' => $timestamp ? date('d M Y, h:i A', strtotime($timestamp)) : null,
                'state' => $state,
                'is_complete' => $isComplete,
                'is_current' => $isCurrent,
            ];
        }

        return [
            'stages' => $result,
            'is_cancelled' => in_array($currentStatus, ['cancelled', 'failed']),
            'is_returned' => $currentStatus === 'returned',
            'is_refunded' => $currentStatus === 'refunded',
            'cancelled_status' => $currentStatus,
            'current_status_label' => ucfirst($currentStatus),
        ];
    }
}
