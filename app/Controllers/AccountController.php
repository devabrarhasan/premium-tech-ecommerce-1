<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Repositories\WishlistRepository;
use App\Services\AuthService;

class AccountController extends Controller
{
    private OrderRepository $orderRepo;
    private WishlistRepository $wishlistRepo;
    private UserRepository $userRepo;
    private AuthService $authService;
    private CartRepository $cartRepo;

    public function __construct(
        ?OrderRepository $orderRepo = null,
        ?WishlistRepository $wishlistRepo = null,
        ?UserRepository $userRepo = null,
        ?AuthService $authService = null,
        ?CartRepository $cartRepo = null
    ) {
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->wishlistRepo = $wishlistRepo ?? new WishlistRepository();
        $this->userRepo = $userRepo ?? new UserRepository();
        $this->authService = $authService ?? new AuthService();
        $this->cartRepo = $cartRepo ?? new CartRepository();
    }

    /**
     * Customer Account Dashboard (PRD Section 64 & 66 & Worklog Step 28).
     */
    public function dashboard(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account');
            Session::flash('error', 'Please log in to access your customer dashboard.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));

        // Order statistics (Total, Pending, Delivered) - PRD Section 66 & Worklog Step 28
        $stats = $this->orderRepo->getUserOrderStatistics($userId);

        // Recent orders (Last 5 orders) - PRD Section 66 & 67
        $recentOrders = $this->orderRepo->getRecentOrdersByUser($userId, 5);

        // Wishlist items count - PRD Section 66
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $stats['wishlist_count'] = $wishlistCount;

        return $this->view('customer/account/dashboard', [
            'pageTitle' => 'Dashboard — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'dashboard',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Dashboard', 'url' => null],
            ],
        ]);
    }

    /**
     * Customer Orders Listing (PRD Section 67: My Orders & Worklog Step 29).
     */
    public function orders(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/orders');
            Session::flash('error', 'Please log in to view your orders.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $status = (string) $request->query('status', 'all');
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 10;

        $orderData = $this->orderRepo->getOrdersByUserWithFilter($userId, $status, $page, $perPage);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->view('customer/account/orders', [
            'pageTitle' => 'My Orders — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'orders' => $orderData['orders'],
            'total' => $orderData['total'],
            'currentPage' => $orderData['current_page'],
            'lastPage' => $orderData['last_page'],
            'perPage' => $orderData['per_page'],
            'statusCounts' => $orderData['status_counts'],
            'currentStatus' => $status,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'orders',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Orders', 'url' => null],
            ],
        ]);
    }

    /**
     * Customer Order Details & Tracking (PRD Section 68 & 69 & Worklog Step 29).
     */
    public function orderDetails(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', $request->uri());
            Session::flash('error', 'Please log in to view order details.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderNum = $orderNumber ?? (string) $request->param('orderNumber') ?? (string) $request->query('orderNumber', '');

        if (empty($orderNum)) {
            return $this->redirect('/account/orders');
        }

        $order = $this->orderRepo->findCustomerOrderByNumber($userId, $orderNum);

        if (!$order) {
            Session::flash('error', 'Order not found or you do not have permission to view it.');
            return $this->redirect('/account/orders');
        }

        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        // Tracking timeline stages (Worklog Page 18: Placed → Confirmed → Processing → Packed → Shipped → Delivered)
        $timeline = $this->buildTrackingTimeline($order);

        return $this->view('customer/account/order_details', [
            'pageTitle' => 'Order #' . View::e($order['order_number']) . ' — Details — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'order' => $order,
            'timeline' => $timeline,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'orders',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Orders', 'url' => '/account/orders'],
                ['name' => 'Order #' . ($order['order_number'] ?? ''), 'url' => null],
            ],
        ]);
    }

    /**
     * Re-order previous order items into active shopping cart (Worklog Step 29).
     */
    public function reorder(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to re-order items.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderNum = $orderNumber ?? (string) $request->param('orderNumber') ?? (string) $request->post('order_number', '');

        $order = $this->orderRepo->findCustomerOrderByNumber($userId, $orderNum);

        if (!$order || empty($order['items'])) {
            Session::flash('error', 'Order items could not be loaded for re-ordering.');
            return $this->redirect('/account/orders');
        }

        $cart = $this->cartRepo->getOrCreateCart($userId, session_id() ?: null);
        $addedCount = 0;

        foreach ($order['items'] as $item) {
            $productId = !empty($item['product_id']) ? (int) $item['product_id'] : 0;
            $variantId = !empty($item['variant_id']) ? (int) $item['variant_id'] : null;
            $quantity = max(1, (int) ($item['quantity'] ?? 1));

            if ($productId > 0) {
                $res = $this->cartRepo->addItem((int) $cart->id, $productId, $quantity, $variantId);
                if (!empty($res['success'])) {
                    $addedCount++;
                }
            }
        }

        if ($addedCount > 0) {
            Session::flash('success', "Added {$addedCount} items from Order #{$order['order_number']} to your cart.");
        } else {
            Session::flash('warning', 'The products from this order are currently out of stock.');
        }

        return $this->redirect('/cart');
    }

    /**
     * Resolve currently authenticated customer entity.
     */
    private function resolveAuthenticatedUser(): mixed
    {
        $user = $this->authService->user();
        if (!$user) {
            $userId = Session::get('user_id') ?? Session::get('customer_id');
            if ($userId) {
                $user = $this->userRepo->findById((int) $userId);
            }
        }
        return $user;
    }

    /**
     * Build 6-stage tracking timeline conforming to PRD Section 69 and Worklog Page 18:
     * Placed → Confirmed → Processing → Packed → Shipped → Delivered.
     *
     * @param array $order
     * @return array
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

        // Add order placed timestamp fallback
        if (!isset($historyTimestamps['pending'])) {
            $historyTimestamps['pending'] = $order['placed_at'] ?? $order['created_at'] ?? null;
        }

        // Sequence order index
        $stageOrder = ['pending' => 0, 'confirmed' => 1, 'processing' => 2, 'packed' => 3, 'shipped' => 4, 'delivered' => 5];
        $currentStageIdx = $stageOrder[$currentStatus] ?? (in_array($currentStatus, ['cancelled', 'failed', 'returned', 'refunded']) ? -1 : 0);

        $result = [];
        foreach ($stages as $key => $meta) {
            $idx = $stageOrder[$key];
            $isComplete = false;
            $isCurrent = false;

            if ($currentStageIdx === -1) {
                // Cancelled or refunded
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
            'is_cancelled' => in_array($currentStatus, ['cancelled', 'failed', 'returned', 'refunded']),
            'cancelled_status' => $currentStatus,
            'current_status_label' => ucfirst($currentStatus),
        ];
    }
}
