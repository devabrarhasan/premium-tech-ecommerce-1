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
use App\Repositories\NotificationRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\UserRepository;
use App\Repositories\RecentlyViewedRepository;
use App\Repositories\WishlistRepository;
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

    public function __construct(
        ?OrderRepository $orderRepo = null,
        ?WishlistRepository $wishlistRepo = null,
        ?UserRepository $userRepo = null,
        ?AuthService $authService = null,
        ?CartRepository $cartRepo = null,
        ?AddressRepository $addressRepo = null,
        ?ReviewRepository $reviewRepo = null,
        ?NotificationRepository $notificationRepo = null,
        ?RecentlyViewedRepository $recentRepo = null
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

        return $this->view('customer/account/profile', [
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

        if (empty($name) || mb_strlen($name) < 2) {
            Session::flash('error', 'Please provide a valid name (at least 2 characters).');
            return $this->redirect('/account/profile');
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

            if (in_array($fileType, $allowedTypes) && $avatarFile['size'] <= 3 * 1024 * 1024) {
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
            }
        } elseif (!empty($avatarUrl)) {
            $data['avatar'] = $avatarUrl;
        }

        $this->userRepo->updateProfile($userId, $data);

        // Synchronize active session user data
        Session::set('user_name', $name);

        Session::flash('success', 'Profile updated successfully.');
        return $this->redirect('/account/profile');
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

        return $this->view('customer/account/addresses', [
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
            Session::flash('error', 'Please log in to add an address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $name = trim((string) $request->post('name', ''));
        $phone = trim((string) $request->post('phone', ''));
        $address = trim((string) $request->post('address', ''));
        $district = trim((string) $request->post('district', 'Dhaka'));
        $division = trim((string) $request->post('division', ''));
        $area = trim((string) $request->post('area', ''));
        $type = in_array($request->post('type'), ['home', 'office', 'other']) ? $request->post('type') : 'home';
        $isDefault = !empty($request->post('is_default'));

        if (empty($name) || empty($phone) || empty($address) || empty($district)) {
            Session::flash('error', 'Please fill in all required address fields (Name, Phone, Address, District).');
            return $this->redirect('/account/addresses');
        }

        $this->addressRepo->createForUser($userId, [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'district' => $district,
            'division' => !empty($division) ? $division : null,
            'area' => !empty($area) ? $area : null,
            'type' => $type,
            'is_default' => $isDefault ? 1 : 0,
        ]);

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
            Session::flash('error', 'Please log in to update address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $name = trim((string) $request->post('name', ''));
        $phone = trim((string) $request->post('phone', ''));
        $address = trim((string) $request->post('address', ''));
        $district = trim((string) $request->post('district', 'Dhaka'));
        $division = trim((string) $request->post('division', ''));
        $area = trim((string) $request->post('area', ''));
        $type = in_array($request->post('type'), ['home', 'office', 'other']) ? $request->post('type') : 'home';
        $isDefault = !empty($request->post('is_default'));

        if (empty($name) || empty($phone) || empty($address) || empty($district)) {
            Session::flash('error', 'Please fill in all required address fields.');
            return $this->redirect('/account/addresses');
        }

        $success = $this->addressRepo->updateForUser($addrId, $userId, [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'district' => $district,
            'division' => !empty($division) ? $division : null,
            'area' => !empty($area) ? $area : null,
            'type' => $type,
            'is_default' => $isDefault ? 1 : 0,
        ]);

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
            Session::flash('error', 'Please log in to delete address.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $success = $this->addressRepo->deleteForUser($addrId, $userId);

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
            Session::flash('error', 'Please log in.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $addrId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('address_id', 0));

        $success = $this->addressRepo->setDefault($addrId, $userId);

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

        return $this->view('customer/account/security', [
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

        if (empty($currentPassword) || empty($newPassword)) {
            Session::flash('error', 'Please fill in all password fields.');
            return $this->redirect('/account/security');
        }

        // Verify current password against database hash
        if (!$this->userRepo->verifyPassword($userId, $currentPassword)) {
            Session::flash('error', 'The current password you entered is incorrect.');
            return $this->redirect('/account/security');
        }

        if (strlen($newPassword) < 8) {
            Session::flash('error', 'The new password must be at least 8 characters long.');
            return $this->redirect('/account/security');
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'New password confirmation does not match.');
            return $this->redirect('/account/security');
        }

        // Hash and update
        $hashed = Hash::make($newPassword);
        $this->userRepo->updatePassword($userId, $hashed);

        Session::flash('success', 'Your password has been changed successfully.');
        return $this->redirect('/account/security');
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
        $submittedReviews = $this->reviewRepo->getByUserId($userId);
        $pendingProducts = $this->reviewRepo->getEligiblePendingProducts($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);
        $unreadNotificationsCount = $this->notificationRepo->getUnreadCount($userId);

        return $this->view('customer/account/reviews', [
            'pageTitle' => 'My Reviews & Ratings — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'submittedReviews' => $submittedReviews,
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

        $productId = (int) $request->post('product_id', 0);
        $rating = max(1, min(5, (int) $request->post('rating', 5)));
        $title = trim((string) $request->post('title', ''));
        $comment = trim((string) $request->post('comment', ''));

        if ($productId <= 0 || empty($comment)) {
            Session::flash('error', 'Please select a valid rating and write your review comments.');
            return $this->redirect('/account/reviews');
        }

        // Strict Review Eligibility (PRD Section 72 & Worklog Page 19)
        if (!$this->reviewRepo->isCustomerEligible($userId, $productId)) {
            Session::flash('error', 'Only customers who have purchased and received this product (delivered order) are eligible to leave a review.');
            return $this->redirect('/account/reviews');
        }

        // Check for duplicate review
        if ($this->reviewRepo->hasUserReviewed($userId, $productId)) {
            Session::flash('info', 'You have already submitted a review for this product.');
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
            'status' => 'approved',
        ]);

        // Send a customer notification
        $this->notificationRepo->createNotification(
            $userId,
            'system',
            'Review Published Successfully',
            'Thank you for reviewing your purchased product! Your feedback is now live on the store.',
            '/account/reviews'
        );

        Session::flash('success', 'Thank you! Your verified customer review has been published.');
        return $this->redirect('/account/reviews');
    }

    /**
     * Delete a customer\'s own review.
     */
    public function deleteReview(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in to delete review.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $reviewId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('review_id', 0));

        $deleted = $this->reviewRepo->deleteForUser($reviewId, $userId);
        if ($deleted) {
            Session::flash('success', 'Your review has been removed.');
        } else {
            Session::flash('error', 'Review could not be found or unauthorized.');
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
        $type = $request->query('type');
        $notifications = $this->notificationRepo->getByUserId($userId, 50, !empty($type) ? (string) $type : null);
        $unreadCount = $this->notificationRepo->getUnreadCount($userId);
        $wishlistCount = $this->wishlistRepo->getWishlistCount($userId, session_id() ?: null);

        return $this->view('customer/account/notifications', [
            'pageTitle' => 'My Notifications — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'notifications' => $notifications,
            'currentType' => $type ?? 'all',
            'unreadCount' => $unreadCount,
            'unreadNotificationsCount' => $unreadCount,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'notifications',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Notifications', 'url' => null],
            ],
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markNotificationRead(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $request->isAjax() ? $this->json(['success' => false], 401) : $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $notifId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('notification_id', 0));

        $this->notificationRepo->markAsRead($notifId, $userId);

        if ($request->isAjax()) {
            $unreadCount = $this->notificationRepo->getUnreadCount($userId);
            return $this->json(['success' => true, 'unread_count' => $unreadCount]);
        }

        return $this->redirect('/account/notifications');
    }

    /**
     * Mark all notifications for user as read.
     */
    public function markAllNotificationsRead(Request $request): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $this->notificationRepo->markAllAsRead($userId);

        Session::flash('success', 'All notifications marked as read.');
        return $this->redirect('/account/notifications');
    }

    /**
     * Delete a single notification.
     */
    public function deleteNotification(Request $request, int|string|null $id = null): Response
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            Session::flash('error', 'Please log in.');
            return $this->redirect('/login');
        }

        $userId = (int) (is_array($user) ? ($user['id'] ?? 0) : ($user->id ?? 0));
        $notifId = $id !== null ? (int) $id : (int) ($request->param('id') ?? $request->post('notification_id', 0));

        $this->notificationRepo->deleteForUser($notifId, $userId);

        Session::flash('success', 'Notification removed.');
        return $this->redirect('/account/notifications');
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
            'is_cancelled' => in_array($currentStatus, ['cancelled', 'failed', 'returned', 'refunded']),
            'cancelled_status' => $currentStatus,
            'current_status_label' => ucfirst($currentStatus),
        ];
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

        return $this->view('customer/account/recently_viewed', [
            'pageTitle' => 'Recently Viewed — My Account — ' . config('app.name', 'TechStore'),
            'user' => $user,
            'products' => $products,
            'wishlistCount' => $wishlistCount,
            'activeTab' => 'recently-viewed',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'My Account', 'url' => '/account'],
                ['name' => 'Recently Viewed', 'url' => null],
            ],
        ], 'layouts/main');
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
}
