<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ComparisonRepository;
use App\Repositories\ProductRepository;

class CompareController extends Controller
{
    private ComparisonRepository $compareRepo;
    private ProductRepository $productRepo;

    public function __construct(
        ?ComparisonRepository $compareRepo = null,
        ?ProductRepository $productRepo = null
    ) {
        $this->compareRepo = $compareRepo ?? new ComparisonRepository();
        $this->productRepo = $productRepo ?? new ProductRepository();
    }

    /**
     * Display the comparison matrix page.
     */
    public function index(Request $request): Response
    {
        // Check query/body ids or session
        $idsParam = $request->input('ids') ?? $request->query('ids');
        $productIds = [];

        if (is_array($idsParam)) {
            $productIds = array_map('intval', $idsParam);
        } elseif (is_string($idsParam) && trim($idsParam) !== '') {
            $productIds = array_map('intval', explode(',', $idsParam));
        }

        if (empty($productIds)) {
            $productIds = Session::get('compare_ids', []);
            if (!is_array($productIds)) {
                $productIds = [];
            }
        }

        $comparison = $this->compareRepo->getComparisonData($productIds);

        // Sync valid IDs to session
        Session::set('compare_ids', $comparison['product_ids'] ?? []);

        $recommended = $this->productRepo->getRecommended(4, $comparison['product_ids'] ?? []);

        return $this->view('customer/compare/index', [
            'pageTitle' => 'Compare Flagship Hardware - ' . config('app.name', 'TechStore'),
            'products' => $comparison['products'] ?? [],
            'count' => $comparison['count'] ?? 0,
            'coreAttributes' => $comparison['core_attributes'] ?? [],
            'specGroups' => $comparison['spec_groups'] ?? [],
            'recommended' => $recommended,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Compare', 'url' => null],
            ],
        ], 'layouts/main');
    }

    /**
     * Add a product to the comparison list.
     */
    public function add(Request $request): Response
    {
        $productId = (int) ($request->input('product_id') ?? $request->input('id') ?? 0);

        if ($productId <= 0) {
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json([
                    'success' => false,
                    'message' => 'Invalid product identifier.',
                ], 400);
            }
            Session::flash('error', 'Invalid product specified.');
            return $this->redirect('/compare');
        }

        $currentIds = Session::get('compare_ids', []);
        if (!is_array($currentIds)) {
            $currentIds = [];
        }

        if (in_array($productId, $currentIds, true)) {
            $message = 'Product is already in comparison.';
        } elseif (count($currentIds) >= 4) {
            $message = 'You can compare up to 4 products at a time. Remove one to add this.';
            if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
                return $this->json([
                    'success' => false,
                    'message' => $message,
                    'count' => count($currentIds),
                    'ids' => $currentIds,
                ], 422);
            }
            Session::flash('warning', $message);
            return $this->redirect('/compare');
        } else {
            $currentIds[] = $productId;
            Session::set('compare_ids', $currentIds);
            $message = 'Added to comparison.';
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => $message,
                'count' => count($currentIds),
                'ids' => $currentIds,
                'product_id' => $productId,
            ]);
        }

        Session::flash('success', $message);
        $referer = $request->header('Referer');
        return $this->redirect($referer ?: '/compare');
    }

    /**
     * Remove a product from comparison list.
     */
    public function remove(Request $request, ?string $id = null): Response
    {
        $productId = (int) ($id ?? $request->input('product_id') ?? $request->input('id') ?? 0);

        $currentIds = Session::get('compare_ids', []);
        if (is_array($currentIds)) {
            $currentIds = array_values(array_filter($currentIds, fn($item) => (int) $item !== $productId));
            Session::set('compare_ids', $currentIds);
        } else {
            $currentIds = [];
            Session::set('compare_ids', []);
        }

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Product removed from comparison.',
                'count' => count($currentIds),
                'ids' => $currentIds,
                'removed_id' => $productId,
            ]);
        }

        Session::flash('info', 'Product removed from comparison.');
        return $this->redirect('/compare');
    }

    /**
     * Clear all products from comparison.
     */
    public function clear(Request $request): Response
    {
        Session::set('compare_ids', []);

        if ($request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json')) {
            return $this->json([
                'success' => true,
                'message' => 'Comparison list cleared.',
                'count' => 0,
                'ids' => [],
            ]);
        }

        Session::flash('info', 'Comparison list has been cleared.');
        return $this->redirect('/compare');
    }

    /**
     * Return JSON data of comparison for client apps or dynamic views.
     */
    public function data(Request $request): Response
    {
        $idsParam = $request->input('ids') ?? $request->query('ids');
        $productIds = [];

        if (is_array($idsParam)) {
            $productIds = array_map('intval', $idsParam);
        } elseif (is_string($idsParam) && trim($idsParam) !== '') {
            $productIds = array_map('intval', explode(',', $idsParam));
        }

        if (empty($productIds)) {
            $productIds = Session::get('compare_ids', []);
        }

        $comparison = $this->compareRepo->getComparisonData($productIds);

        return $this->json([
            'success' => true,
            'count' => $comparison['count'],
            'products' => array_map(fn($p) => $p->toArray(), $comparison['products']),
            'core_attributes' => $comparison['core_attributes'],
            'spec_groups' => $comparison['spec_groups'],
        ]);
    }
}
