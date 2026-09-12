<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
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

    public function __construct(
        ?OrderRepository $orderRepo = null,
        ?WishlistRepository $wishlistRepo = null,
        ?UserRepository $userRepo = null,
        ?AuthService $authService = null
    ) {
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->wishlistRepo = $wishlistRepo ?? new WishlistRepository();
        $this->userRepo = $userRepo ?? new UserRepository();
        $this->authService = $authService ?? new AuthService();
    }

    /**
     * Customer Account Dashboard (PRD Section 64 & 66 & Worklog Step 28).
     */
    public function dashboard(Request $request): Response
    {
        $user = $this->authService->user();
        if (!$user) {
            $userId = Session::get('user_id') ?? Session::get('customer_id');
            if ($userId) {
                $user = $this->userRepo->findById((int) $userId);
            }
        }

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
}
