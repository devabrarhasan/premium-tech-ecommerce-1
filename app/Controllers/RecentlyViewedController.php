<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ProductRepository;
use App\Repositories\RecentlyViewedRepository;

class RecentlyViewedController extends Controller
{
    private RecentlyViewedRepository $recentRepo;
    private ProductRepository $productRepo;

    public function __construct(
        ?RecentlyViewedRepository $recentRepo = null,
        ?ProductRepository $productRepo = null
    ) {
        $this->recentRepo = $recentRepo ?? new RecentlyViewedRepository();
        $this->productRepo = $productRepo ?? new ProductRepository();
    }

    private function getUserId(): ?int
    {
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        if (!$userId) {
            try {
                $authUser = (new \App\Services\AuthService())->user();
                if ($authUser) {
                    $userId = is_array($authUser) ? ($authUser['id'] ?? null) : ($authUser->id ?? null);
                }
            } catch (\Throwable $e) {}
        }
        return $userId ? (int) $userId : null;
    }

    /**
     * Display the recently viewed products page.
     */
    public function index(Request $request): Response
    {
        $userId = $this->getUserId();
        if ($userId) {
            $accountCtrl = new AccountController();
            return $accountCtrl->recentlyViewed($request);
        }

        $products = [];
        $recommended = $this->productRepo->getRecommended(4);

        return $this->view('customer/recently_viewed/index', [
            'pageTitle' => 'Recently Viewed Products - ' . config('app.name', 'TechStore'),
            'products' => $products,
            'isLoggedIn' => false,
            'recommended' => $recommended,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Recently Viewed', 'url' => null],
            ],
        ], 'layouts/main');
    }

    /**
     * Record a product view (invoked via AJAX from product page).
     */
    public function record(Request $request): Response
    {
        $productId = (int) ($request->input('product_id') ?? $request->input('id') ?? 0);

        if ($productId <= 0) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid product identifier.',
            ], 400);
        }

        $userId = $this->getUserId();
        $recorded = false;

        if ($userId) {
            $recorded = $this->recentRepo->recordView($userId, $productId);
        }

        return $this->json([
            'success' => true,
            'recorded_in_db' => $recorded,
            'product_id' => $productId,
        ]);
    }

    /**
     * Return JSON list of recently viewed products.
     * Supports logged-in DB fetch and guest array hydration.
     */
    public function items(Request $request): Response
    {
        $userId = $this->getUserId();
        $limit = (int) ($request->input('limit') ?? 8);
        $limit = max(1, min(20, $limit));
        $excludeId = (int) ($request->input('exclude_id') ?? 0);

        $products = [];

        if ($userId) {
            $products = $this->recentRepo->getRecentProductsForUser($userId, $limit, $excludeId ?: null);
        } else {
            // Guest mode: accept comma separated IDs or array in query/body
            $rawIds = $request->input('ids') ?? $request->query('ids') ?? '';
            $ids = [];
            if (is_array($rawIds)) {
                $ids = array_map('intval', $rawIds);
            } elseif (is_string($rawIds) && !empty($rawIds)) {
                $ids = array_map('intval', explode(',', $rawIds));
            }

            if (!empty($ids)) {
                $ids = array_unique(array_filter($ids));
                if ($excludeId > 0) {
                    $ids = array_diff($ids, [$excludeId]);
                }
                $ids = array_slice($ids, 0, $limit);

                if (!empty($ids)) {
                    $placeholders = implode(',', array_fill(0, count($ids), '?'));
                    $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
                            FROM `products` p
                            LEFT JOIN `categories` c ON p.category_id = c.id
                            LEFT JOIN `brands` b ON p.brand_id = b.id
                            WHERE p.id IN ({$placeholders}) AND p.status = 'published'
                            ORDER BY FIELD(p.id, {$placeholders})";
                    
                    $db = \App\Core\Database::getConnection();
                    $stmt = $db->prepare($sql);
                    $params = array_merge($ids, $ids);
                    $stmt->execute($params);
                    $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                    $products = array_map(fn($row) => new \App\Models\Product($row), $rows);
                }
            }
        }

        $itemsData = array_map(function ($p) {
            return [
                'id' => (int) $p->id,
                'name' => (string) $p->name,
                'slug' => (string) $p->slug,
                'sku' => (string) $p->sku,
                'price' => (float) $p->price,
                'sale_price' => !empty($p->sale_price) ? (float) $p->sale_price : null,
                'thumbnail' => (string) ($p->thumbnail ?? ''),
                'rating' => (float) ($p->rating ?? 0),
                'reviews_count' => (int) ($p->reviews_count ?? 0),
                'stock' => (int) ($p->stock ?? 0),
                'category_name' => (string) ($p->category_name ?? ''),
                'brand_name' => (string) ($p->brand_name ?? ''),
            ];
        }, $products);

        return $this->json([
            'success' => true,
            'count' => count($itemsData),
            'items' => $itemsData,
        ]);
    }

    /**
     * Synchronize guest localStorage viewed products into customer database history on login.
     */
    public function sync(Request $request): Response
    {
        $userId = $this->getUserId();
        if (!$userId) {
            return $this->json([
                'success' => false,
                'message' => 'Authentication required to sync history.',
            ], 401);
        }

        $rawIds = $request->input('product_ids') ?? $request->input('ids') ?? [];
        if (!is_array($rawIds)) {
            $rawIds = is_string($rawIds) ? explode(',', $rawIds) : [];
        }

        $productIds = array_map('intval', $rawIds);
        $this->recentRepo->syncFromGuest($userId, $productIds);

        return $this->json([
            'success' => true,
            'message' => 'Recently viewed items synced successfully.',
        ]);
    }

    /**
     * Clear customer viewed history.
     */
    public function clear(Request $request): Response
    {
        $userId = $this->getUserId();
        if ($userId) {
            $this->recentRepo->clearForUser($userId);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Recently viewed history cleared.',
            ]);
        }

        Session::flash('info', 'Your recently viewed history has been cleared.');
        return $this->redirect('/recently-viewed');
    }

    /**
     * Remove a single product from customer viewed history.
     */
    public function remove(Request $request, int|string|null $id = null): Response
    {
        $productId = (int) ($id ?? $request->input('product_id') ?? 0);
        $userId = $this->getUserId();
        if ($userId && $productId > 0) {
            $this->recentRepo->removeProductForUser($userId, $productId);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Product removed from recently viewed history.',
            ]);
        }

        Session::flash('info', 'Product removed from recently viewed history.');
        return $this->redirect('/recently-viewed');
    }
}
