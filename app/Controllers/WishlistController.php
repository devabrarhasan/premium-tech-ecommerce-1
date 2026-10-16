<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ProductRepository;
use App\Repositories\WishlistRepository;

class WishlistController extends Controller
{
    private WishlistRepository $wishlistRepository;
    private ProductRepository $productRepository;

    public function __construct(
        ?WishlistRepository $wishlistRepository = null,
        ?ProductRepository $productRepository = null
    ) {
        $this->wishlistRepository = $wishlistRepository ?? new WishlistRepository();
        $this->productRepository = $productRepository ?? new ProductRepository();
    }

    private function getUserId(): ?int
    {
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        return $userId ? (int) $userId : null;
    }

    private function getSessionId(): string
    {
        $customGuestId = Session::get('guest_session_id');
        if (!empty($customGuestId)) {
            return (string) $customGuestId;
        }

        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $sid = session_id();
        if (empty($sid)) {
            $sid = 'guest_' . bin2hex(random_bytes(16));
            Session::set('guest_session_id', $sid);
        }
        return $sid;
    }

    /**
     * Display the wishlist page.
     */
    public function index(Request $request): Response
    {
        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();

        // If customer is authenticated in User Panel, render customer account wishlist view
        if ($userId !== null && $userId > 0) {
            $accountCtrl = new AccountController();
            return $accountCtrl->wishlist($request);
        }

        $items = $this->wishlistRepository->getWishlistItems($userId, $sessionId);
        $count = count($items);

        // Sync session count
        Session::set('wishlist_count', $count);

        // Category-based dynamic recommendations (Requirement 3)
        // Show other products from the same categories that user has wishlisted
        $suggestedProducts = [];
        if ($count > 0) {
            $categoryIds = [];
            $excludeIds = [];
            foreach ($items as $item) {
                $excludeIds[] = (int) $item->product_id;
                if (!empty($item->category_id)) {
                    $categoryIds[] = (int) $item->category_id;
                }
            }
            $categoryIds = array_unique(array_filter($categoryIds));
            $excludeIds = array_unique(array_filter($excludeIds));

            if (!empty($categoryIds)) {
                $suggestedProducts = $this->productRepository->getProductsByCategories($categoryIds, 4, $excludeIds);
            }
        }

        return $this->view('customer/wishlist/index', [
            'pageTitle' => 'Your Wishlist - ' . config('app.name', 'TechStore'),
            'items' => $items,
            'count' => $count,
            'suggestedProducts' => $suggestedProducts,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Wishlist', 'url' => null],
            ],
        ], 'layouts/main');
    }

    /**
     * Toggle a product in the wishlist (Add if absent, Remove if present).
     */
    public function toggle(Request $request): Response
    {
        $productId = (int) ($request->input('product_id') ?? $request->input('id') ?? 0);
        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        // Requirement 4: User must be logged in to modify wishlist
        $userId = $this->getUserId();
        if (!$userId) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'require_login' => true,
                    'redirect' => url('/login'),
                    'message' => 'Please sign in to add products to your wishlist.',
                ], 401);
            }
            Session::flash('info', 'Please sign in to add products to your wishlist.');
            Session::set('intended_url', $request->header('Referer') ?: url('/wishlist'));
            return $this->redirect('/login');
        }

        if ($productId <= 0) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid product identifier.',
                ], 400);
            }
            Session::flash('error', 'Invalid product specified.');
            return $this->redirect('/wishlist');
        }

        $sessionId = $this->getSessionId();

        $result = $this->wishlistRepository->toggle($productId, $userId, $sessionId);
        Session::set('wishlist_count', $result['count']);

        if ($isJson) {
            return $this->json($result);
        }

        Session::flash('success', $result['message']);
        $referer = $request->header('Referer');
        return $this->redirect($referer ?: '/wishlist');
    }

    /**
     * Explicitly add a product to the wishlist.
     */
    public function add(Request $request): Response
    {
        $productId = (int) ($request->input('product_id') ?? $request->input('id') ?? 0);
        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        // Requirement 4: User must be logged in to add to wishlist
        $userId = $this->getUserId();
        if (!$userId) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'require_login' => true,
                    'redirect' => url('/login'),
                    'message' => 'Please sign in to add products to your wishlist.',
                ], 401);
            }
            Session::flash('info', 'Please sign in to add products to your wishlist.');
            Session::set('intended_url', $request->header('Referer') ?: url('/wishlist'));
            return $this->redirect('/login');
        }

        if ($productId <= 0) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid product identifier.',
                ], 400);
            }
            Session::flash('error', 'Invalid product specified.');
            return $this->redirect('/wishlist');
        }

        $sessionId = $this->getSessionId();

        $this->wishlistRepository->add($productId, $userId, $sessionId);
        $count = $this->wishlistRepository->getWishlistCount($userId, $sessionId);
        Session::set('wishlist_count', $count);

        if ($isJson) {
            return $this->json([
                'success' => true,
                'in_wishlist' => true,
                'count' => $count,
                'message' => 'Saved to Wishlist',
                'product_id' => $productId,
            ]);
        }

        Session::flash('success', 'Saved to Wishlist');
        $referer = $request->header('Referer');
        return $this->redirect($referer ?: '/wishlist');
    }

    /**
     * Remove a product from the wishlist.
     */
    public function remove(Request $request, ?string $id = null): Response
    {
        $productId = (int) ($id ?? $request->input('product_id') ?? $request->input('id') ?? 0);

        if ($productId <= 0) {
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid product identifier.',
                ], 400);
            }
            Session::flash('error', 'Invalid product specified.');
            return $this->redirect('/wishlist');
        }

        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();

        $this->wishlistRepository->remove($productId, $userId, $sessionId);
        $count = $this->wishlistRepository->getWishlistCount($userId, $sessionId);
        Session::set('wishlist_count', $count);

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'in_wishlist' => false,
                'count' => $count,
                'message' => 'Removed from Wishlist',
                'product_id' => $productId,
            ]);
        }

        Session::flash('info', 'Item removed from Wishlist');
        return $this->redirect('/wishlist');
    }

    /**
     * Clear all items in the wishlist.
     */
    public function clear(Request $request): Response
    {
        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();

        $this->wishlistRepository->clear($userId, $sessionId);
        Session::set('wishlist_count', 0);

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'count' => 0,
                'message' => 'Wishlist cleared successfully.',
            ]);
        }

        Session::flash('info', 'Your wishlist has been cleared.');
        return $this->redirect('/wishlist');
    }

    /**
     * Return live count of wishlist items.
     */
    public function count(Request $request): Response
    {
        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();

        $count = $this->wishlistRepository->getWishlistCount($userId, $sessionId);
        Session::set('wishlist_count', $count);

        return $this->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Return JSON list of items in the wishlist.
     */
    public function items(Request $request): Response
    {
        $userId = $this->getUserId();
        $sessionId = $this->getSessionId();

        $items = $this->wishlistRepository->getWishlistItems($userId, $sessionId);
        $itemsData = array_map(fn($item) => $item->toArray(), $items);

        return $this->json([
            'success' => true,
            'count' => count($itemsData),
            'items' => $itemsData,
        ]);
    }
}
