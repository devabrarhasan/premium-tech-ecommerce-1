<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AddressRepository;
use App\Repositories\CartRepository;
use App\Repositories\CouponRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\ReturnRequestRepository;
use App\Repositories\ServiceRequestRepository;
use App\Repositories\SupportTicketRepository;
use App\Repositories\UserRepository;
use App\Repositories\RecentlyViewedRepository;
use App\Repositories\WishlistRepository;
use App\Repositories\LiveStoreRepository;
use App\Services\AuthService;

class AccountController extends Controller
{
    private OrderRepository $orderRepo;
    private WishlistRepository $wishlistRepo;
    private UserRepository $userRepo;
    private AuthService $authService;
    private CartRepository $cartRepo;
    private AddressRepository $addressRepo;
    private ReviewRepository $reviewRepo;
    private NotificationRepository $notificationRepo;
    private RecentlyViewedRepository $recentRepo;
    private CouponRepository $couponRepo;
    private ReturnRequestRepository $returnRepo;
    private ServiceRequestRepository $serviceRepo;
    private SupportTicketRepository $supportRepo;
    private LiveStoreRepository $liveStoreRepo;

    public function __construct(
        ?OrderRepository $orderRepo = null,
        ?WishlistRepository $wishlistRepo = null,
        ?UserRepository $userRepo = null,
        ?AuthService $authService = null,
        ?CartRepository $cartRepo = null,
        ?AddressRepository $addressRepo = null,
        ?ReviewRepository $reviewRepo = null,
        ?NotificationRepository $notificationRepo = null,
        ?RecentlyViewedRepository $recentRepo = null,
        ?CouponRepository $couponRepo = null,
        ?ReturnRequestRepository $returnRepo = null,
        ?ServiceRequestRepository $serviceRepo = null,
        ?SupportTicketRepository $supportRepo = null,
        ?LiveStoreRepository $liveStoreRepo = null
    ) {
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->wishlistRepo = $wishlistRepo ?? new WishlistRepository();
        $this->userRepo = $userRepo ?? new UserRepository();
        $this->authService = $authService ?? new AuthService();
        $this->cartRepo = $cartRepo ?? new CartRepository();
        $this->addressRepo = $addressRepo ?? new AddressRepository();
        $this->reviewRepo = $reviewRepo ?? new ReviewRepository();
        $this->notificationRepo = $notificationRepo ?? new NotificationRepository();
        $this->recentRepo = $recentRepo ?? new RecentlyViewedRepository();
        $this->couponRepo = $couponRepo ?? new CouponRepository();
        $this->returnRepo = $returnRepo ?? new ReturnRequestRepository();
        $this->serviceRepo = $serviceRepo ?? new ServiceRequestRepository();
        $this->supportRepo = $supportRepo ?? new SupportTicketRepository();
        $this->liveStoreRepo = $liveStoreRepo ?? new LiveStoreRepository();
    }

    /**
     * Render view with no-cache headers for authenticated account security.
     */
    protected function accountView(string $template, array $data = [], ?string $layout = 'layouts/main'): Response
    {
        $html = View::render($template, $data, $layout);
        return Response::html($html, 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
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

        $stats = $this->orderRepo->getUserOrderStatistics($userId);
        $recentOrders = $this->orderRepo->getRecentOrdersByUser($userId, 5);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $stats['wishlist_count'] = $wishlistCount;

        // Enrich recent orders with product items, thumbnails, and quantities
        if (!empty($recentOrders)) {
            try {
                $orderIds = array_column($recentOrders, 'id');
                $db = \App\Core\Database::getConnection();
                $inClause = implode(',', array_map('intval', $orderIds));
                $itemsStmt = $db->query("SELECT * FROM `order_items` WHERE `order_id` IN ({$inClause}) ORDER BY `id` ASC");
                $allItems = $itemsStmt->fetchAll(\PDO::FETCH_ASSOC);
                $itemsByOrderId = [];
                foreach ($allItems as $it) {
                    $itemsByOrderId[$it['order_id']][] = $it;
                }
                foreach ($recentOrders as &$ro) {
                    $ro['items'] = $itemsByOrderId[$ro['id']] ?? [];
                }
                unset($ro);
            } catch (\Throwable $e) {
                // Fallback gracefully if order items fail
            }
        }

        // Resolve customer's last placed order for Live Tracking widget
        $lastOrder = !empty($recentOrders) ? $recentOrders[0] : null;
        $lastOrderTimeline = $lastOrder ? $this->buildTrackingTimeline($lastOrder) : null;
        $activeOrder = $lastOrder;
        $activeTimeline = $lastOrderTimeline;

        // Primary default shipping address
        $defaultAddress = null;
        $addressCount = 0;
        try {
            $defaultAddress = $this->addressRepo->getDefaultByUserId($userId);
            $addressCount = count($this->addressRepo->getByUserId($userId));
        } catch (\Throwable $e) {}

        // Active promo vouchers available to copy
        $availableCoupons = [];
        try {
            $categorizedCoupons = $this->couponRepo->getCustomerCoupons($userId);
            $availableCoupons = array_slice($categorizedCoupons['available'] ?? [], 0, 3);
        } catch (\Throwable $e) {}

        // Saved wishlist preview items
        $wishlistItems = [];
        try {
            $wishlistItems = array_slice($this->wishlistRepo->getWishlistItems($userId, session_id() ?: null), 0, 4);
        } catch (\Throwable $e) {}

        // Unread notifications count
        $unreadNotificationsCount = 0;
        try {
            $unreadNotificationsCount = $this->notificationRepo->getUnreadCount($userId);
        } catch (\Throwable $e) {}

        return $this->accountView('customer/account/dashboard', [
            'pageTitle' => 'Dashboard — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lastOrder' => $lastOrder,
            'lastOrderTimeline' => $lastOrderTimeline,
            'activeOrder' => $activeOrder,
            'activeTimeline' => $activeTimeline,
            'defaultAddress' => $defaultAddress,
            'addressCount' => $addressCount,
            'availableCoupons' => $availableCoupons,
            'wishlistItems' => $wishlistItems,
            'wishlistCount' => $wishlistCount,
            'unreadNotificationsCount' => $unreadNotificationsCount,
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

        return $this->accountView('customer/account/orders', [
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
        $timeline = $this->buildTrackingTimeline($order);
        $refundAppeal = $this->returnRepo->getByOrderId((int) $order['id']);

        return $this->accountView('customer/account/order_details', [
            'pageTitle' => 'Order #' . View::e($order['order_number']) . ' — Details — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'order' => $order,
            'timeline' => $timeline,
            'refundAppeal' => $refundAppeal,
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

    // =========================================================================
    // STEP 30: PROFILE MANAGEMENT (PRD Section 70 & Worklog Page 18)
    // =========================================================================

    /**
     * Customer Profile View (PRD Section 70: Fields - Name, Email, Phone, Avatar).
     */
    public function profile(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/profile');
            Session::flash('error', 'Please log in to manage your profile.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/profile', [
            'pageTitle' => 'My Profile — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'profile',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Profile', 'url' => null],
            ],
        ]);
    }

    /**
     * Update Customer Profile (PRD Section 70: Name, Email, Phone, Avatar).
     */
    public function updateProfile(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to update your profile.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $name = trim((string) $request->post('name', ''));
        $phone = trim((string) $request->post('phone', ''));
        $avatarUrl = trim((string) $request->post('avatar_url', ''));

        $isSettings = str_contains($request->path(), 'settings') || str_contains($_SERVER['HTTP_REFERER'] ?? '', 'settings');
        $returnUrl = $isSettings ? '/account/settings#personal-info' : '/account/profile';

        if (empty($name) || mb_strlen($name) < 2) {
            Session::flash('error', 'Please provide a valid name (at least 2 characters).');
            return $this->redirect($returnUrl);
        }

        $data = [
            'name' => $name,
            'phone' => !empty($phone) ? $phone : null,
        ];

        // Handle Avatar File Upload if present
        $avatarFile = $request->file('avatar');
        if ($avatarFile && !empty($avatarFile['tmp_name']) && $avatarFile['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            $fileType = mime_content_type($avatarFile['tmp_name']) ?: ($avatarFile['type'] ?? '');

            if (in_array($fileType, $allowedTypes) && $avatarFile['size'] <= 5 * 1024 * 1024) {
                $ext = pathinfo($avatarFile['name'], PATHINFO_EXTENSION) ?: 'jpg';
                $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $uploadDir = ROOT_PATH . '/public/uploads/avatars';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $destination = $uploadDir . '/' . $filename;
                if (move_uploaded_file($avatarFile['tmp_name'], $destination)) {
                    $data['avatar'] = '/uploads/avatars/' . $filename;
                }
            } else {
                Session::flash('error', 'Avatar must be a valid image (JPG, PNG, WEBP, GIF) up to 5MB.');
                return $this->redirect($returnUrl);
            }
        } elseif (!empty($avatarUrl)) {
            $data['avatar'] = $avatarUrl;
        }

        $this->userRepo->updateProfile($userId, $data);

        // Synchronize active session user data
        Session::set('user_name', $name);
        if (!empty($data['avatar'])) {
            Session::set('user_avatar', $data['avatar']);
        }

        Session::flash('success', 'Profile updated successfully.');
        return $this->redirect($returnUrl);
    }

    // =========================================================================
    // STEP 30: ADDRESS MANAGEMENT (PRD Section 71: Add, Edit, Delete, Set Default)
    // =========================================================================

    /**
     * Customer Saved Addresses (PRD Section 71).
     */
    public function addresses(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/addresses');
            Session::flash('error', 'Please log in to manage your addresses.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addresses = $this->addressRepo->getByUserId($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        $editId = (int) $request->query('edit', 0);
        $editingAddress = $editId > 0 ? $this->addressRepo->findByIdAndUser($editId, $userId) : null;

        return $this->accountView('customer/account/addresses', [
            'pageTitle' => 'My Addresses — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'addresses' => $addresses,
            'editingAddress' => $editingAddress,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'addresses',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Addresses', 'url' => null],
            ],
        ]);
    }

    /**
     * Store New Customer Address (PRD Section 71).
     */
    public function storeAddress(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please log in to add an address.'], 401);
            }
            Session::flash('error', 'Please log in to add an address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $name = trim((string) $request->post('name', ''));
        $phone = trim((string) $request->post('phone', ''));
        $address = trim((string) $request->post('address', ''));
        $description = trim((string) $request->post('description', ''));
        $district = trim((string) $request->post('district', 'Dhaka'));
        $division = trim((string) $request->post('division', ''));
        $area = trim((string) $request->post('area', ''));
        $type = in_array($request->post('type'), ['home', 'office', 'other']) ? $request->post('type') : 'home';
        $isDefault = !empty($request->post('is_default'));

        if (empty($name) || empty($phone) || empty($address) || empty($district) || empty($area) || empty($division)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please fill in all required fields (Name, Phone, Address, District, Area, Division).'], 422);
            }
            Session::flash('error', 'Please fill in all required address fields (Name, Phone, Address, District, Area, Division).');
            return $this->redirect('/account/addresses');
        }

        $newId = $this->addressRepo->createForUser($userId, [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'description' => !empty($description) ? $description : null,
            'district' => $district,
            'division' => !empty($division) ? $division : null,
            'area' => !empty($area) ? $area : null,
            'type' => $type,
            'is_default' => $isDefault ? 1 : 0,
        ]);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => true,
                'message' => 'Address added successfully.',
                'address_id' => $newId,
            ]);
        }

        Session::flash('success', 'Address added successfully.');
        return $this->redirect('/account/addresses');
    }

    /**
     * Edit Address (PRD Section 71).
     */
    public function editAddress(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to edit address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) $request->param('id');
        $address = $this->addressRepo->findByIdAndUser($addrId, $userId);

        if (!$address) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Address not found or unauthorized.'], 404);
            }
            Session::flash('error', 'Address not found or unauthorized.');
            return $this->redirect('/account/addresses');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json(['success' => true, 'address' => $address]);
        }

        return $this->redirect('/account/addresses?edit=' . $addrId);
    }

    /**
     * Update Address (PRD Section 71).
     */
    public function updateAddress(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please log in to update address.'], 401);
            }
            Session::flash('error', 'Please log in to update address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $name = trim((string) $request->post('name', ''));
        $phone = trim((string) $request->post('phone', ''));
        $address = trim((string) $request->post('address', ''));
        $description = trim((string) $request->post('description', ''));
        $district = trim((string) $request->post('district', 'Dhaka'));
        $division = trim((string) $request->post('division', ''));
        $area = trim((string) $request->post('area', ''));
        $type = in_array($request->post('type'), ['home', 'office', 'other']) ? $request->post('type') : 'home';
        $isDefault = !empty($request->post('is_default'));

        if (empty($name) || empty($phone) || empty($address) || empty($district) || empty($area) || empty($division)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please fill in all required address fields (Name, Phone, Address, District, Area, Division).'], 422);
            }
            Session::flash('error', 'Please fill in all required address fields (Name, Phone, Address, District, Area, Division).');
            return $this->redirect('/account/addresses');
        }

        $success = $this->addressRepo->updateForUser($addrId, $userId, [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'description' => !empty($description) ? $description : null,
            'district' => $district,
            'division' => !empty($division) ? $division : null,
            'area' => !empty($area) ? $area : null,
            'type' => $type,
            'is_default' => $isDefault ? 1 : 0,
        ]);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $success,
                'message' => $success ? 'Address updated successfully.' : 'Address could not be updated.',
            ]);
        }

        if ($success) {
            Session::flash('success', 'Address updated successfully.');
        } else {
            Session::flash('error', 'Address could not be updated.');
        }

        return $this->redirect('/account/addresses');
    }

    /**
     * Delete Address (PRD Section 71).
     */
    public function deleteAddress(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please log in to delete address.'], 401);
            }
            Session::flash('error', 'Please log in to delete address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $success = $this->addressRepo->deleteForUser($addrId, $userId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $success,
                'message' => $success ? 'Address removed successfully.' : 'Address could not be deleted.',
            ]);
        }

        if ($success) {
            Session::flash('success', 'Address removed successfully.');
        } else {
            Session::flash('error', 'Address could not be deleted.');
        }

        return $this->redirect('/account/addresses');
    }

    /**
     * Set Address as Default (PRD Section 71).
     */
    public function setDefaultAddress(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please log in.'], 401);
            }
            Session::flash('error', 'Please log in.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $success = $this->addressRepo->setDefault($addrId, $userId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $success,
                'message' => $success ? 'Default address updated.' : 'Could not set default address.',
            ]);
        }

        if ($success) {
            Session::flash('success', 'Default address updated.');
        } else {
            Session::flash('error', 'Could not set default address.');
        }

        return $this->redirect('/account/addresses');
    }

    // =========================================================================
    // STEP 30: SECURITY MANAGEMENT (Worklog Page 18: Password change & security)
    // =========================================================================

    /**
     * Security & Password Change View (Worklog Page 18).
     */
    public function security(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/security');
            Session::flash('error', 'Please log in to access account security.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/security', [
            'pageTitle' => 'Security & Password — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'security',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Security', 'url' => null],
            ],
        ]);
    }

    /**
     * Process Password Change (Worklog Page 18).
     */
    public function changePassword(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to change your password.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $currentPassword = (string) $request->post('current_password', '');
        $newPassword = (string) $request->post('new_password', '');
        $confirmPassword = (string) $request->post('new_password_confirmation', '');

        $isSettings = str_contains($request->path(), 'settings') || str_contains($_SERVER['HTTP_REFERER'] ?? '', 'settings');
        $returnUrl = $isSettings ? '/account/settings#password-security' : '/account/security';

        if (empty($currentPassword) || empty($newPassword)) {
            Session::flash('error', 'Please fill in all password fields.');
            return $this->redirect($returnUrl);
        }

        // Verify current password against database hash
        if (!$this->userRepo->verifyPassword($userId, $currentPassword)) {
            Session::flash('error', 'The current password you entered is incorrect.');
            return $this->redirect($returnUrl);
        }

        if (strlen($newPassword) < 8) {
            Session::flash('error', 'The new password must be at least 8 characters long.');
            return $this->redirect($returnUrl);
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'New password confirmation does not match.');
            return $this->redirect($returnUrl);
        }

        // Hash and update
        $hashed = Hash::make($newPassword);
        $this->userRepo->updatePassword($userId, $hashed);

        Session::flash('success', 'Your password has been changed successfully.');
        return $this->redirect($returnUrl);
    }

    // =========================================================================
    // STEP 31: CUSTOMER REVIEWS (PRD Section 72 & Worklog Page 19)
    // =========================================================================

    /**
     * Customer Reviews View (PRD Section 72: Submitted Reviews & Eligible Products).
     */
    public function reviews(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/reviews');
            Session::flash('error', 'Please log in to access your product reviews.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $allReviews = $this->reviewRepo->getByUserId($userId);
        
        $pendingReviews = [];
        $approvedReviews = [];
        foreach ($allReviews as $rev) {
            $st = is_object($rev) ? ($rev->status ?? 'pending') : ($rev['status'] ?? 'pending');
            if ($st === 'approved') {
                $approvedReviews[] = $rev;
            } else {
                $pendingReviews[] = $rev;
            }
        }

        $pendingProducts = $this->reviewRepo->getEligiblePendingProducts($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $unreadNotificationsCount = $this->notificationRepo->getUnreadCount($userId);

        return $this->accountView('customer/account/reviews', [
            'pageTitle' => 'My Reviews & Ratings — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'allReviews' => $allReviews,
            'pendingReviews' => $pendingReviews,
            'approvedReviews' => $approvedReviews,
            'pendingProducts' => $pendingProducts,
            'wishlistCount' => $wishlistCount,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'activeTab' => 'reviews',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Reviews', 'url' => null],
            ],
        ]);
    }

    /**
     * Submit a Product Review from Account (PRD Section 72 & Worklog Page 19).
     */
    public function storeReview(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to submit a review.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $userName = is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer');

        $productId = (int) ($request->post('product_id') ?? $request->input('product_id', 0));
        $rating = max(1, min(5, (int) ($request->post('rating') ?? $request->input('rating', 5))));
        $title = trim((string) ($request->post('title') ?? $request->input('title', '')));
        $comment = trim((string) ($request->post('comment') ?? $request->input('comment', '')));

        if ($productId <= 0 || empty($comment)) {
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please select a valid rating and write your review comments.',
                ], 422);
            }
            Session::flash('error', 'Please select a valid rating and write your review comments.');
            return $this->redirect('/account/reviews');
        }

        // Strict Review Eligibility
        $eligibility = $this->reviewRepo->getReviewEligibility($userId, $productId);
        if (!$eligibility['can_review']) {
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json([
                    'success' => false,
                    'message' => $eligibility['message'],
                ], 403);
            }
            Session::flash($eligibility['status'] === 'already_reviewed' ? 'info' : 'error', $eligibility['message']);
            return $this->redirect('/account/reviews');
        }

        $this->reviewRepo->submitReview([
            'product_id' => $productId,
            'user_id' => $userId,
            'customer_name' => $userName,
            'rating' => $rating,
            'title' => !empty($title) ? $title : null,
            'comment' => $comment,
            'is_verified_purchase' => 1,
            'status' => 'pending',
        ]);

        // Send a customer notification
        $this->notificationRepo->createNotification(
            $userId,
            'system',
            'Review Submitted for Moderation',
            'Thank you for reviewing your purchased product! Your feedback has been received and will appear on the store once approved.',
            '/account/reviews'
        );

        // Dispatch activity notification to Admin Notifications Center (Review tab)
        try {
            $prod = (new \App\Repositories\ProductRepository())->find((int) $productId);
            $pName = $prod ? (string) $prod->name : 'Product';
            $this->notificationRepo->createNotification(
                null,
                'review',
                'Review Pending',
                "Review pending from {$userName} for product '{$pName}'.",
                "/admin/reviews?status=pending"
            );
        } catch (\Throwable $e) {
            // Non-blocking
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Thank you! Your verified customer review has been submitted for moderation.',
            ]);
        }

        Session::flash('success', 'Thank you! Your verified customer review has been submitted for moderation.');
        return $this->redirect('/account/reviews');
    }

    /**
     * Delete a customer's own review.
     */
    public function deleteReview(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json(['success' => false, 'message' => 'Please log in to delete review.'], 401);
            }
            Session::flash('error', 'Please log in to delete review.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $reviewId = $id !== null ? (int) $id : (int) ($request->input('id') ?? $request->post('review_id', 0));

        $deleted = $this->reviewRepo->deleteForUser($reviewId, $userId);
        if ($deleted) {
            Session::flash('success', 'Your review has been removed.');
        } else {
            Session::flash('error', 'Review could not be found or unauthorized.');
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => $deleted,
                'message' => $deleted ? 'Your review has been removed.' : 'Review could not be found or unauthorized.',
            ]);
        }

        $referer = $request->server('HTTP_REFERER');
        if ($referer && (str_contains($referer, '/product/') || str_contains($referer, '/account/reviews'))) {
            return $this->redirect($referer);
        }

        return $this->redirect('/account/reviews');
    }

    // =========================================================================
    // STEP 31: CUSTOMER NOTIFICATIONS (PRD Section 73 & Worklog Page 19)
    // =========================================================================

    /**
     * Customer Notifications View (PRD Section 73).
     */
    public function notifications(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/notifications');
            Session::flash('error', 'Please log in to view your notifications.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 20;

        $validTabs = ['all', 'marked', 'order', 'payment', 'review', 'promotions', 'system'];
        $filterTab = strtolower(trim((string) $request->query('tab', 'all')));
        if (!in_array($filterTab, $validTabs, true)) {
            $filterTab = 'all';
        }

        $data = $this->notificationRepo->getNotificationsForCustomer($userId, $filterTab, $page, $perPage);
        $stats = $this->notificationRepo->getStatsForCustomer($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/notifications', [
            'pageTitle' => 'Notifications Center — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'notifications' => $data['notifications'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'stats' => $stats,
            'activeTab' => 'notifications',
            'filterTab' => $filterTab,
            'activeFilterTab' => $filterTab,
            'tab' => $filterTab,
            'unreadCount' => $stats['counts']['all'] ?? 0,
            'unreadNotificationsCount' => $stats['counts']['all'] ?? 0,
            'wishlistCount' => $wishlistCount,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Notifications', 'url' => null],
            ],
        ]);
    }

    /**
     * Fetch recent notifications dynamically for customer header dropdown (last 3).
     */
    public function recentNotifications(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        $userId = $user ? (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0)) : null;

        if (!$userId || $userId <= 0) {
            return $this->json([
                'success' => true,
                'unread_count' => 0,
                'notifications' => [],
            ]);
        }

        $limit = max(1, min(10, (int) $request->query('limit', 3)));
        $notifications = $this->notificationRepo->getRecentForUser($userId, $limit);
        $unreadCount = $this->notificationRepo->getUnreadCount($userId);

        return $this->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markNotificationRead(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $request->isAjax() ? $this->json(['success' => false, 'message' => 'Please log in.'], 401) : $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $notifId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('notification_id', $request->input('id', 0))));
        $tab = trim((string) ($request->input('tab', $request->query('tab', 'all'))));

        $success = $this->notificationRepo->markAsRead($notifId, $userId);

        if ($request->isAjax()) {
            $stats = $this->notificationRepo->getStatsForCustomer($userId);
            return $this->json([
                'success' => $success,
                'message' => $success ? 'Notification marked as read.' : 'Failed to update notification.',
                'stats' => $stats,
                'unread_count' => $stats['counts']['all'] ?? 0
            ]);
        }

        if ($success) {
            Session::flash('success', 'Notification marked as read.');
        } else {
            Session::flash('error', 'Failed to update notification.');
        }

        return $this->redirect('/account/notifications?tab=' . urlencode($tab));
    }

    /**
     * Mark all notifications of a specific tab as read.
     */
    public function markTabNotificationsRead(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $request->isAjax() ? $this->json(['success' => false, 'message' => 'Please log in.'], 401) : $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $tab = strtolower(trim((string) ($request->input('tab', $request->query('tab', 'all')))));

        $success = $this->notificationRepo->markTabAsReadForUser($userId, $tab);

        if ($request->isAjax()) {
            $stats = $this->notificationRepo->getStatsForCustomer($userId);
            return $this->json([
                'success' => $success,
                'message' => 'All notifications in this category marked as read.',
                'stats' => $stats,
                'unread_count' => $stats['counts']['all'] ?? 0
            ]);
        }

        Session::flash('success', 'All notifications in this category marked as read.');
        return $this->redirect('/account/notifications?tab=' . urlencode($tab));
    }

    /**
     * Mark all notifications for user as read.
     */
    public function markAllNotificationsRead(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $request->isAjax() ? $this->json(['success' => false, 'message' => 'Please log in.'], 401) : $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $tab = trim((string) ($request->input('tab', $request->query('tab', 'all'))));

        $success = $this->notificationRepo->markAllAsRead($userId);

        if ($request->isAjax()) {
            $stats = $this->notificationRepo->getStatsForCustomer($userId);
            return $this->json([
                'success' => $success,
                'message' => 'All notifications marked as read.',
                'stats' => $stats,
                'unread_count' => 0
            ]);
        }

        Session::flash('success', 'All notifications marked as read.');
        return $this->redirect('/account/notifications?tab=' . urlencode($tab));
    }

    /**
     * Delete a single notification.
     */
    public function deleteNotification(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $request->isAjax() ? $this->json(['success' => false, 'message' => 'Please log in.'], 401) : $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $notifId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('notification_id', $request->input('id', 0))));
        $tab = trim((string) ($request->input('tab', $request->query('tab', 'all'))));

        $success = $this->notificationRepo->deleteForUser($notifId, $userId);

        if ($request->isAjax()) {
            $stats = $this->notificationRepo->getStatsForCustomer($userId);
            return $this->json([
                'success' => $success,
                'message' => $success ? "Notification #{$notifId} removed." : "Failed to remove notification.",
                'stats' => $stats,
                'unread_count' => $stats['counts']['all'] ?? 0
            ]);
        }

        if ($success) {
            Session::flash('success', 'Notification removed.');
        } else {
            Session::flash('error', 'Failed to remove notification.');
        }

        return $this->redirect('/account/notifications?tab=' . urlencode($tab));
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

    /**
     * Customer Account Wishlist (PRD Section 64 & 65).
     */
    public function wishlist(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/wishlist');
            Session::flash('error', 'Please log in to manage your wishlist.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $sessionId = session_id() ?: null;

        $items = $this->wishlistRepo->getWishlistItems($userId, $sessionId);
        $count = count($items);
        Session::set('wishlist_count', $count);

        // Suggested products from the same categories user has wishlisted
        $suggestedProducts = [];
        if ($count > 0) {
            $categoryIds = [];
            $excludeIds = [];
            foreach ($items as $item) {
                $pid = (int) ($item->product_id ?? 0);
                if ($pid > 0) {
                    $excludeIds[] = $pid;
                }
                $catId = $item->category_id ?? null;
                if (!empty($catId)) {
                    $categoryIds[] = (int) $catId;
                }
            }
            $categoryIds = array_unique(array_filter($categoryIds));
            $excludeIds = array_unique(array_filter($excludeIds));

            if (!empty($categoryIds)) {
                $prodRepo = new \App\Repositories\ProductRepository();
                $suggestedProducts = $prodRepo->getProductsByCategories($categoryIds, 4, $excludeIds);
            }
        }

        return $this->accountView('customer/account/wishlist', [
            'pageTitle' => 'My Wishlist — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'items' => $items,
            'count' => $count,
            'suggestedProducts' => $suggestedProducts,
            'wishlistCount' => $count,
            'activeTab' => 'wishlist',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Wishlist', 'url' => null],
            ],
        ]);
    }

    /**
     * Customer Recently Viewed Products (PRD Section 64 & Route Map).
     */
    public function recentlyViewed(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/recently-viewed');
            Session::flash('error', 'Please log in to view your recently viewed products.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $products = $this->recentRepo->getRecentProductsForUser($userId, 20);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/recently_viewed', [
            'pageTitle' => 'Recently Viewed — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'products' => $products,
            'wishlistCount' => $wishlistCount,
            'recentlyViewedCount' => count($products),
            'activeTab' => 'recently-viewed',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Recently Viewed', 'url' => null],
            ],
        ]);
    }

    /**
     * Clear customer recently viewed products from database.
     */
    public function clearRecentlyViewed(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $this->recentRepo->clearForUser($userId);

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Your recently viewed history has been cleared.',
            ]);
        }

        Session::flash('success', 'Your recently viewed history has been cleared.');
        return $this->redirect('/account/recently-viewed');
    }

    /**
     * Remove a single product from customer recently viewed history.
     */
    public function removeRecentlyViewed(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $productId = (int) ($id ?? $request->input('product_id') ?? 0);

        if ($productId > 0) {
            $this->recentRepo->removeProductForUser($userId, $productId);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Product removed from recently viewed history.',
            ]);
        }

        Session::flash('info', 'Product removed from recently viewed history.');
        return $this->redirect('/account/recently-viewed');
    }

    // =========================================================================
    // ORDER ACTIONS: CANCEL & INVOICE
    // =========================================================================

    /**
     * Cancel customer order with strict server validation.
     */
    public function cancelOrder(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderNum = $orderNumber ?? (string) $request->param('orderNumber') ?? (string) $request->post('order_number', '');
        $reason = trim((string) $request->post('reason', 'Customer requested cancellation'));

        if (empty($orderNum)) {
            Session::flash('error', 'Please specify a valid order number to cancel.');
            return $this->redirect('/account/orders');
        }

        $result = $this->orderRepo->cancelOrderCustomer($userId, $orderNum, $reason);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        if ($result['success']) {
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        return $this->redirect('/account/orders');
    }

    /**
     * Printable Tax Invoice for Customer Order.
     */
    public function invoice(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderNum = $orderNumber ?? (string) $request->param('orderNumber') ?? (string) $request->query('orderNumber', '');

        $order = $this->orderRepo->findCustomerOrderByNumber($userId, $orderNum);
        if (!$order) {
            Session::flash('error', 'Order not found or unauthorized.');
            return $this->redirect('/account/orders');
        }

        return $this->accountView('customer/account/invoice', [
            'pageTitle' => 'Invoice #' . View::e($order['order_number']) . ' — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'order' => $order,
        ], 'layouts/blank');
    }

    /**
     * Return JSON order data for customer invoice modal preview.
     */
    public function invoiceData(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Please log in.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderNum = $orderNumber ?? (string) $request->param('orderNumber') ?? (string) $request->query('orderNumber', '');

        $order = $this->orderRepo->findCustomerOrderByNumber($userId, $orderNum);
        if (!$order) {
            return $this->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        return $this->json([
            'success' => true,
            'order' => $order,
        ]);
    }

    // =========================================================================
    // ORDER TRACKING IN DASHBOARD (PRD Section 10)
    // =========================================================================

    /**
     * Dedicated Customer Order Tracking View (Cards for running orders).
     */
    public function trackOrder(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/track-order');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));

        // Fetch user's orders with items hydrated
        $orders = $this->orderRepo->getRecentOrdersByUser($userId, 50);
        if (!empty($orders)) {
            $orderIds = array_column($orders, 'id');
            $db = \App\Core\Database::getConnection();
            $inClause = implode(',', array_map('intval', $orderIds));
            $itemsStmt = $db->query("SELECT * FROM `order_items` WHERE `order_id` IN ({$inClause}) ORDER BY `id` ASC");
            $allItems = $itemsStmt->fetchAll(\PDO::FETCH_ASSOC);
            $itemsByOrderId = [];
            foreach ($allItems as $it) {
                $itemsByOrderId[$it['order_id']][] = $it;
            }
            foreach ($orders as &$ord) {
                $ord['items'] = $itemsByOrderId[$ord['id']] ?? [];
                $ord['timeline'] = $this->buildTrackingTimeline($ord);
            }
            unset($ord);
        }

        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/track_order', [
            'pageTitle' => 'Track Order — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'orders' => $orders,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'track-order',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Track Order', 'url' => null],
            ],
        ]);
    }

    // =========================================================================
    // COUPONS & OFFERS (PRD Section 14)
    // =========================================================================

    /**
     * Customer Coupons & Offers.
     */
    public function coupons(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/coupons');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $categorizedCoupons = $this->couponRepo->getCustomerCoupons($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $unreadNotificationsCount = $this->notificationRepo->getUnreadCount($userId);

        return $this->accountView('customer/account/coupons', [
            'pageTitle' => 'Coupons & Offers — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'availableCoupons' => $categorizedCoupons['available'],
            'usedCoupons' => $categorizedCoupons['used'],
            'expiredCoupons' => $categorizedCoupons['expired'] ?? [],
            'wishlistCount' => $wishlistCount,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'activeTab' => 'coupons',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Coupons & Offers', 'url' => null],
            ],
        ]);
    }

    // =========================================================================
    // RETURNS & REFUNDS (5 Tabs Workflow)
    // =========================================================================

    /**
     * Customer Returns & Refunds Portal (5 Tabs: Returnable, Active Returns, Refundable, Active Refunds, Refunded).
     */
    public function returns(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/returns');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $returnsData = $this->orderRepo->getReturnsAndRefundsData($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $activeTabParam = trim((string) $request->query('tab', 'returnable'));

        return $this->accountView('customer/account/returns', [
            'pageTitle' => 'Returns & Refunds — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'returnableItems' => $returnsData['returnable_items'],
            'activeReturnRequests' => $returnsData['active_return_requests'],
            'refundableItems' => $returnsData['refundable_items'],
            'activeRefundRequests' => $returnsData['active_refund_requests'],
            'refundedItems' => $returnsData['refunded_items'],
            'wishlistCount' => $wishlistCount,
            'activeSubTab' => $activeTabParam,
            'activeTab' => 'returns',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Returns & Refunds', 'url' => null],
            ],
        ]);
    }

    /**
     * Customer Requests Return from Returnable Products Tab (Modal submission).
     */
    public function requestReturn(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Please log in to submit a return request.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderId = (int) ($request->post('order_id') ?? $request->input('order_id', 0));
        $reason = trim((string) ($request->post('reason') ?? $request->input('reason', '')));

        if ($orderId <= 0 || empty($reason)) {
            return $this->json(['success' => false, 'message' => 'Please provide a valid reason for return.'], 422);
        }

        $res = $this->orderRepo->requestCustomerReturn($orderId, $userId, $reason);

        if ($res['success']) {
            Session::flash('success', $res['message']);
        } else {
            Session::flash('error', $res['message']);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json($res);
        }

        return $this->redirect('/account/returns?tab=active_return');
    }

    /**
     * Customer Requests Refund from Refundable Products Tab.
     */
    public function requestRefund(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Please log in to submit a refund request.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderId = (int) ($request->post('order_id') ?? $request->input('order_id', 0));

        if ($orderId <= 0) {
            return $this->json(['success' => false, 'message' => 'Invalid order specified.'], 422);
        }

        $res = $this->orderRepo->requestCustomerRefund($orderId, $userId);

        if ($res['success']) {
            Session::flash('success', $res['message']);
        } else {
            Session::flash('error', $res['message']);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json($res);
        }

        return $this->redirect('/account/returns?tab=active_refund');
    }

    /**
     * Customer Views Refund Proof Submitted by Admin.
     */
    public function getCustomerRefundProof(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Please log in.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->query('order_id', 0)));

        $order = $this->orderRepo->findById($orderId);
        if (!$order || (int)$order['user_id'] !== $userId) {
            return $this->json(['success' => false, 'message' => 'Order not found or unauthorized.'], 404);
        }

        $proof = $this->orderRepo->getRefundProof($orderId);

        return $this->json([
            'success' => true,
            'order' => [
                'id' => $order['id'],
                'order_number' => $order['order_number'],
                'total_amount' => $order['total_amount'],
                'refunded_at' => $order['refunded_at'],
                'payment_method' => $order['payment_method'],
            ],
            'proof' => $proof,
        ]);
    }

    /**
     * Submit a Return Request.
     */
    public function storeReturn(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderId = (int) $request->post('order_id', 0);
        $orderItemId = (int) $request->post('order_item_id', 0);
        $productId = (int) $request->post('product_id', 0);
        $reason = (string) $request->post('reason', 'defective');
        $quantity = max(1, (int) $request->post('quantity', 1));
        $description = trim((string) $request->post('description', ''));

        if ($orderId <= 0 || empty($description)) {
            Session::flash('error', 'Please provide complete details for your return request.');
            return $this->redirect('/account/returns');
        }

        // Verify order ownership
        $db = \App\Core\Database::getConnection();
        $stmt = $db->prepare("SELECT id, order_number, order_status, delivered_at, updated_at FROM `orders` WHERE `id` = ? AND `user_id` = ? LIMIT 1");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order || $order['order_status'] !== 'delivered') {
            Session::flash('error', 'Only delivered orders can be requested for return.');
            return $this->redirect('/account/returns');
        }

        // Real-world 7-day return window validation
        $deliveredTime = !empty($order['delivered_at']) ? strtotime($order['delivered_at']) : strtotime($order['updated_at'] ?? 'now');
        if ((time() - $deliveredTime) > (7 * 86400)) {
            Session::flash('error', 'The return window for this order has expired. According to store policy, products can only be returned within 7 days of delivery.');
            return $this->redirect('/account/returns');
        }

        // Check if already requested
        if ($this->returnRepo->hasExistingReturn($userId, $orderId, $orderItemId ?: null)) {
            Session::flash('error', 'A return request for this item is already active.');
            return $this->redirect('/account/returns');
        }

        // Handle Image Upload if attached
        $imageUrl = null;
        $imageFile = $request->file('image');
        if ($imageFile && !empty($imageFile['tmp_name']) && $imageFile['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($imageFile['tmp_name']) ?: ($imageFile['type'] ?? '');
            if (in_array($fileType, $allowedTypes) && $imageFile['size'] <= 5 * 1024 * 1024) {
                $ext = pathinfo($imageFile['name'], PATHINFO_EXTENSION) ?: 'jpg';
                $filename = 'return_' . $userId . '_' . time() . '.' . $ext;
                $uploadDir = ROOT_PATH . '/public/uploads/returns';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                if (move_uploaded_file($imageFile['tmp_name'], $uploadDir . '/' . $filename)) {
                    $imageUrl = '/uploads/returns/' . $filename;
                }
            }
        }

        $returnNumber = $this->returnRepo->createReturnRequest([
            'user_id' => $userId,
            'order_id' => $orderId,
            'order_item_id' => $orderItemId ?: null,
            'product_id' => $productId ?: null,
            'reason' => $reason,
            'quantity' => $quantity,
            'description' => $description,
            'image_url' => $imageUrl,
        ]);

        // Send notification
        $this->notificationRepo->createNotification(
            $userId,
            'order',
            "Return Request #{$returnNumber} Submitted",
            "Your return request for Order #{$order['order_number']} has been received and is under review.",
            "/account/returns"
        );

        Session::flash('success', "Return Request #{$returnNumber} has been created successfully. Our team will review it within 24–48 hours.");
        return $this->redirect('/account/returns');
    }

    /**
     * Get single return request details.
     */
    public function returnDetails(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $returnId = (int) ($id ?? $request->param('id') ?? 0);
        $returnRequest = $this->returnRepo->findByIdAndUser($returnId, $userId);

        if (!$returnRequest) {
            return $request->isAjax() ? $this->json(['error' => 'Not found'], 404) : $this->redirect('/account/returns');
        }

        return $this->json(['success' => true, 'return' => $returnRequest]);
    }

    /**
     * Submit an appeal for refund on a returned order.
     * Enforces that order must have status 'returned' and was paid
     * (online payment completed OR Cash on Delivery completed upon delivery).
     */
    public function appealRefund(Request $request, ?string $orderNumber = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => 'Please log in to appeal for a refund.'], 401);
            }
            Session::flash('error', 'Please log in to submit a refund appeal.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $ordNum = $orderNumber ?? (string) ($request->param('orderNumber') ?? $request->post('order_number', ''));

        if (empty($ordNum)) {
            Session::flash('error', 'Valid order number is required to appeal for refund.');
            return $this->redirect('/account/orders');
        }

        $order = $this->orderRepo->findCustomerOrderByNumber($userId, $ordNum);
        if (!$order) {
            Session::flash('error', 'Order not found or unauthorized.');
            return $this->redirect('/account/orders');
        }

        $orderStatus = strtolower((string) ($order['order_status'] ?? ''));
        $paymentStatus = strtolower((string) ($order['payment_status'] ?? ''));
        $paymentMethod = strtolower((string) ($order['payment_method'] ?? ''));

        // 1. Must be strictly 'returned'
        if ($orderStatus !== 'returned') {
            Session::flash('error', 'A refund appeal can only be submitted after your returned product has been received and verified by admin (status: Returned).');
            return $this->redirect('/account/track-order?order=' . urlencode($ordNum));
        }

        // 2. Must be paid (Online paid completed, or COD completed upon delivery)
        $isOnlinePaid = ($paymentMethod !== 'cod' && in_array($paymentStatus, ['completed', 'paid'], true));
        $isCodPaid = ($paymentMethod === 'cod' && in_array($paymentStatus, ['completed', 'paid'], true));

        if (!$isOnlinePaid && !$isCodPaid) {
            Session::flash('error', 'This order is not eligible for a refund appeal as no product payment was collected.');
            return $this->redirect('/account/track-order?order=' . urlencode($ordNum));
        }

        // 3. Validation
        $refundMethod = strtolower(trim((string) $request->post('refund_method', '')));
        $accountDetails = trim((string) $request->post('refund_account_details', ''));
        $reason = trim((string) $request->post('reason', ''));
        $description = trim((string) $request->post('description', ''));

        $allowedMethods = ['bkash', 'nagad', 'rocket', 'bank'];
        if (!in_array($refundMethod, $allowedMethods, true)) {
            Session::flash('error', 'Please select a valid refund payment method (bKash, Nagad, Rocket, or Bank Transfer).');
            return $this->redirect('/account/track-order?order=' . urlencode($ordNum));
        }

        if (empty($accountDetails) || empty($reason)) {
            Session::flash('error', 'Please provide your account details and the reason for product return.');
            return $this->redirect('/account/track-order?order=' . urlencode($ordNum));
        }

        $appealNumber = $this->returnRepo->submitRefundAppeal([
            'user_id' => $userId,
            'order_id' => (int) $order['id'],
            'refund_method' => $refundMethod,
            'refund_account_details' => $accountDetails,
            'reason' => $reason,
            'description' => $description,
            'refund_amount' => (float) ($order['total_amount'] ?? 0),
        ]);

        // Customer notification
        $this->notificationRepo->createNotification(
            $userId,
            'order',
            "Refund Appeal Submitted",
            "Your refund appeal for Order #{$ordNum} has been received and is under review by admin.",
            "/account/track-order?order=" . urlencode($ordNum)
        );

        // Admin notification (Order tab)
        try {
            $customerName = (string) ($order['customer_name'] ?? 'Customer');
            $methodUpper = strtoupper($refundMethod);
            $this->notificationRepo->createNotification(
                null,
                'order',
                'Refund Appeal Submitted',
                "Customer {$customerName} submitted a refund appeal for returned Order #{$ordNum} ({$methodUpper}: {$accountDetails}).",
                "/admin/orders/" . (int) $order['id']
            );
        } catch (\Throwable $e) {
            // Non-blocking
        }

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Refund appeal submitted successfully. Admin will review and process your refund.',
                'appeal_number' => $appealNumber,
            ]);
        }

        Session::flash('success', "Your refund appeal for Order #{$ordNum} has been submitted successfully. Admin will process your refund.");
        return $this->redirect('/account/track-order?order=' . urlencode($ordNum));
    }

    // =========================================================================
    // WARRANTY & SERVICE (PRD Section 16)
    // =========================================================================

    /**
     * Customer Warranty & Service Portal (Removed per directive - redirect to /account).
     */
    public function warranty(Request $request): Response
    {
        return $this->redirect('/account');
    }

    /**
     * Submit a Warranty Service Request.
     */
    public function storeServiceRequest(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $orderId = (int) $request->post('order_id', 0);
        $productId = (int) $request->post('product_id', 0);
        $issueType = (string) $request->post('issue_type', 'hardware_defect');
        $contactPhone = trim((string) $request->post('contact_phone', ''));
        $description = trim((string) $request->post('description', ''));

        if ($orderId <= 0 || $productId <= 0 || empty($description) || empty($contactPhone)) {
            Session::flash('error', 'Please fill in all required fields (Product, Issue Description, Contact Phone).');
            return $this->redirect('/account/warranty');
        }

        // Verify product in order
        $db = \App\Core\Database::getConnection();
        $stmt = $db->prepare("SELECT oi.id FROM `order_items` oi JOIN `orders` o ON oi.order_id = o.id WHERE o.id = ? AND o.user_id = ? AND oi.product_id = ? LIMIT 1");
        $stmt->execute([$orderId, $userId, $productId]);
        if (!$stmt->fetch()) {
            Session::flash('error', 'Product warranty claim unauthorized or item not found in order.');
            return $this->redirect('/account/warranty');
        }

        // Handle attachment
        $attachmentUrl = null;
        $attachment = $request->file('attachment');
        if ($attachment && !empty($attachment['tmp_name']) && $attachment['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($attachment['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'service_' . $userId . '_' . time() . '.' . $ext;
            $uploadDir = ROOT_PATH . '/public/uploads/service';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            if (move_uploaded_file($attachment['tmp_name'], $uploadDir . '/' . $filename)) {
                $attachmentUrl = '/uploads/service/' . $filename;
            }
        }

        $requestNumber = $this->serviceRepo->createServiceRequest([
            'user_id' => $userId,
            'order_id' => $orderId,
            'product_id' => $productId,
            'issue_type' => $issueType,
            'description' => $description,
            'attachment_url' => $attachmentUrl,
            'contact_phone' => $contactPhone,
        ]);

        $this->notificationRepo->createNotification(
            $userId,
            'system',
            "Service Request #{$requestNumber} Submitted",
            "Your warranty service ticket #{$requestNumber} has been logged. Our technical team will reach out shortly.",
            "/account/warranty"
        );

        Session::flash('success', "Service Request #{$requestNumber} submitted successfully. We will contact you at {$contactPhone}.");
        return $this->redirect('/account/warranty');
    }

    // =========================================================================
    // SUPPORT CENTER (PRD Section 19)
    // =========================================================================

    /**
     * Customer Support Center.
     */
    public function support(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/support');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $tickets = $this->supportRepo->getByUserId($userId);
        $userOrders = $this->orderRepo->getRecentOrdersByUser($userId, 10);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $liveStores = $this->liveStoreRepo->getActiveStores();

        return $this->accountView('customer/account/support', [
            'pageTitle' => 'Support Center — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'tickets' => $tickets,
            'orders' => $userOrders,
            'wishlistCount' => $wishlistCount,
            'liveStores' => $liveStores,
            'activeTab' => 'support',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Support Center', 'url' => null],
            ],
        ]);
    }

    /**
     * Create Support Ticket.
     */
    public function createTicket(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $subject = trim((string) $request->post('subject', ''));
        $category = (string) $request->post('category', 'order_issue');
        $priority = (string) $request->post('priority', 'medium');
        $orderId = !empty($request->post('order_id')) ? (int) $request->post('order_id') : null;
        $description = trim((string) $request->post('description', ''));

        if (empty($subject) || empty($description)) {
            Session::flash('error', 'Please provide a ticket subject and description.');
            return $this->redirect('/account/support');
        }

        // Handle attachment
        $attachmentUrl = null;
        $attachment = $request->file('attachment');
        if ($attachment && !empty($attachment['tmp_name']) && $attachment['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($attachment['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'ticket_' . $userId . '_' . time() . '.' . $ext;
            $uploadDir = ROOT_PATH . '/public/uploads/support';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            if (move_uploaded_file($attachment['tmp_name'], $uploadDir . '/' . $filename)) {
                $attachmentUrl = '/uploads/support/' . $filename;
            }
        }

        $ticketId = $this->supportRepo->createTicket([
            'user_id' => $userId,
            'order_id' => $orderId,
            'subject' => $subject,
            'category' => $category,
            'priority' => $priority,
            'description' => $description,
            'attachment_url' => $attachmentUrl,
        ]);

        Session::flash('success', 'Support ticket submitted successfully. A specialist will reply shortly.');
        return $this->redirect('/account/support/ticket/' . $ticketId);
    }

    /**
     * View Support Ticket Discussion Thread.
     */
    public function ticketDetails(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $ticketId = (int) ($id ?? $request->param('id') ?? 0);
        $ticket = $this->supportRepo->findByIdAndUser($ticketId, $userId);

        if (!$ticket) {
            Session::flash('error', 'Support ticket not found or unauthorized.');
            return $this->redirect('/account/support');
        }

        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/ticket_detail', [
            'pageTitle' => 'Ticket #' . View::e($ticket['ticket_number']) . ' — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'ticket' => $ticket,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'support',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Support Center', 'url' => '/account/support'],
                ['name' => '#' . $ticket['ticket_number'], 'url' => null],
            ],
        ]);
    }

    /**
     * Add Reply to Support Ticket.
     */
    public function replyTicket(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $ticketId = (int) ($id ?? $request->param('id') ?? 0);
        $ticket = $this->supportRepo->findByIdAndUser($ticketId, $userId);

        if (!$ticket) {
            Session::flash('error', 'Support ticket not found.');
            return $this->redirect('/account/support');
        }

        $message = trim((string) $request->post('message', ''));
        if (empty($message)) {
            Session::flash('error', 'Please write a message before sending.');
            return $this->redirect('/account/support/ticket/' . $ticketId);
        }

        // Handle attachment
        $attachmentUrl = null;
        $attachment = $request->file('attachment');
        if ($attachment && !empty($attachment['tmp_name']) && $attachment['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($attachment['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'reply_' . $userId . '_' . time() . '.' . $ext;
            $uploadDir = ROOT_PATH . '/public/uploads/support';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            if (move_uploaded_file($attachment['tmp_name'], $uploadDir . '/' . $filename)) {
                $attachmentUrl = '/uploads/support/' . $filename;
            }
        }

        $this->supportRepo->addReply($ticketId, $userId, $message, $attachmentUrl, false);

        Session::flash('success', 'Your reply has been added.');
        return $this->redirect('/account/support/ticket/' . $ticketId);
    }

    // =========================================================================
    // UNIFIED ACCOUNT SETTINGS (PRD Section 20)
    // =========================================================================

    /**
     * Unified Customer Account Settings.
     */
    public function settings(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::set('intended_url', '/account/settings');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->accountView('customer/account/settings', [
            'pageTitle' => 'Account Settings — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'settings',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Settings', 'url' => null],
            ],
        ]);
    }

    /**
     * Delete Customer Account permanently.
     */
    public function deleteAccount(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $password = (string) $request->post('password', '');
        $confirmation = (string) $request->post('confirm_delete', '');

        if ($confirmation !== 'DELETE') {
            Session::flash('error', 'Please type DELETE to confirm account removal.');
            return $this->redirect('/account/settings#danger-zone');
        }

        if (!$this->userRepo->verifyPassword($userId, $password)) {
            Session::flash('error', 'Incorrect password. Account deletion aborted.');
            return $this->redirect('/account/settings#danger-zone');
        }

        $userEmail = (string) (is_array($user) ? ($user['email'] ?? '') : ($user->email ?? ''));
        $userName = (string) (is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer'));
        if (!empty($userEmail)) {
            try {
                $mailService = new \App\Services\Mail\MailService();
                $mailService->sendAccountDeleted($userEmail, $userName);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        $this->userRepo->deleteAccount($userId);

        // Clear user session completely
        Session::destroy();

        // Redirect to homepage with clear message
        Session::start();
        Session::flash('success', 'Your account has been permanently removed.');
        return $this->redirect('/');
    }

    /**
     * Request 6-digit email verification code.
     */
    public function sendVerificationCode(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Unauthorized. Please log in.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $userEmail = (string) (is_array($user) ? ($user['email'] ?? '') : ($user->email ?? ''));
        $userName = (string) (is_array($user) ? ($user['name'] ?? 'Customer') : ($user->name ?? 'Customer'));
        $isVerified = !empty(is_array($user) ? ($user['email_verified_at'] ?? null) : ($user->email_verified_at ?? null));

        if ($isVerified) {
            return $this->json([
                'success' => true,
                'already_verified' => true,
                'message' => 'Your account is already verified! All VIP features are active.',
            ]);
        }

        // Throttle: minimum 60 seconds between resend requests
        $lastSent = Session::get('last_verification_code_sent_at', 0);
        if (time() - $lastSent < 60) {
            $remaining = 60 - (time() - $lastSent);
            return $this->json([
                'success' => false,
                'message' => "Please wait {$remaining} seconds before requesting a new verification code.",
            ], 429);
        }

        // Generate cryptographic 6-digit code
        $code = (string) random_int(100000, 999999);
        $ttlMinutes = 15;

        $stored = $this->userRepo->setVerificationCode($userId, $code, $ttlMinutes);
        if (!$stored) {
            return $this->json(['success' => false, 'message' => 'Failed to initialize verification. Please try again.'], 500);
        }

        Session::set('last_verification_code_sent_at', time());

        // Dispatch 6-digit verification code email
        try {
            $mailService = new \App\Services\Mail\MailService();
            $mailService->sendVerificationCode($userEmail, $userName, $code, $ttlMinutes);
        } catch (\Throwable $e) {
            // Non-blocking
        }

        // Add real-time notification
        try {
            $this->notificationRepo->createNotification(
                $userId,
                'security',
                'Verification Code Dispatched',
                "A 6-digit verification code has been dispatched to {$userEmail}. Valid for {$ttlMinutes} minutes.",
                '/account?verify=1'
            );
        } catch (\Throwable $e) {}

        return $this->json([
            'success' => true,
            'message' => "A 6-digit verification code has been sent to {$userEmail}. Please check your inbox or spam folder.",
            'email' => $userEmail,
            'ttl_minutes' => $ttlMinutes,
        ]);
    }

    /**
     * Submit and validate 6-digit email verification code.
     */
    public function confirmVerificationCode(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Unauthorized. Please log in.'], 401);
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $code = trim((string) ($request->input('code') ?? $request->post('code', '')));

        if (empty($code) || strlen($code) !== 6 || !ctype_digit($code)) {
            return $this->json([
                'success' => false,
                'message' => 'Please enter a valid 6-digit verification code.',
            ], 422);
        }

        $result = $this->userRepo->verifyCode($userId, $code);

        if (!$result['success']) {
            return $this->json($result, 422);
        }

        // Update active session user data so UI immediately recognizes verification
        $sessionUser = Session::get('user');
        if (is_array($sessionUser)) {
            $sessionUser['email_verified_at'] = date('Y-m-d H:i:s');
            Session::set('user', $sessionUser);
        } elseif (is_object($sessionUser)) {
            $sessionUser->email_verified_at = date('Y-m-d H:i:s');
            Session::set('user', $sessionUser);
        }

        // Dispatch in-app notification
        try {
            $this->notificationRepo->createNotification(
                $userId,
                'account',
                'Account Verified Successfully',
                'Congratulations! Your account has been verified. VIP privileges and priority support are now active.',
                '/account'
            );
        } catch (\Throwable $e) {}

        return $this->json([
            'success' => true,
            'message' => $result['message'] ?? 'Account successfully verified! Full VIP member privileges unlocked.',
        ]);
    }
}

