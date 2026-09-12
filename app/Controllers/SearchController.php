<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

class SearchController extends Controller
{
    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;
    private BrandRepository $brandRepository;

    /**
     * Curated high-intent popular searches per PRD Section 12 & 41.
     */
    public const POPULAR_SEARCHES = [
        'Gaming Laptop',
        'Apple M3 Max',
        'RTX 5090',
        'Mechanical Keyboard',
        'Studio Headphones',
        '240Hz OLED',
        'Fast Charger',
    ];

    public function __construct(
        ?ProductRepository $productRepository = null,
        ?CategoryRepository $categoryRepository = null,
        ?BrandRepository $brandRepository = null
    ) {
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
        $this->brandRepository = $brandRepository ?? new BrandRepository();
    }

    /**
     * Display the dedicated Search Results page.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) ($request->query('q') ?? $request->query('search', '')));
        $page = max(1, (int) ($request->query('page', 1)));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        // Parse filters
        $categorySlug = $request->query('category');
        $brandSlug = $request->query('brand');
        $brands = $request->query('brands');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $rating = $request->query('rating');
        $availability = $request->query('availability');
        $discount = $request->query('discount');
        $specs = $request->query('specs');
        $sort = $request->query('sort', 'featured');
        $viewMode = $request->query('view', 'grid');

        // Normalize filter array
        $filters = [
            'status' => 'published',
            'search' => $search,
            'category_slug' => $categorySlug,
            'brand_slug' => $brandSlug,
            'brands' => is_array($brands) ? $brands : ($brands ? explode(',', $brands) : []),
            'min_price' => is_numeric($minPrice) ? (float) $minPrice : null,
            'max_price' => is_numeric($maxPrice) ? (float) $maxPrice : null,
            'rating' => is_numeric($rating) ? (float) $rating : null,
            'availability' => $availability,
            'discount' => !empty($discount),
            'specs' => is_array($specs) ? $specs : [],
            'sort' => $sort,
        ];

        // Execute query
        $totalProducts = $this->productRepository->countTotal($filters);
        $products = $this->productRepository->getAllWithRelations($filters, $perPage, $offset);
        $totalPages = (int) ceil($totalProducts / $perPage);

        // Sidebar and UI metadata
        $categoriesTree = $this->categoryRepository->getTree();
        $allBrands = $this->brandRepository->getAllWithProductCounts(['status' => 'active']);
        $priceRange = $this->productRepository->getPriceRange(null, $categorySlug);
        $filterableSpecs = $this->productRepository->getFilterableSpecs(null, $categorySlug);

        // Active filter chips
        $activeFilters = $this->buildActiveFilterChips($request, [
            'search' => $search,
            'categorySlug' => $categorySlug,
            'brandSlug' => $brandSlug,
            'brands' => $filters['brands'],
            'minPrice' => $filters['min_price'],
            'maxPrice' => $filters['max_price'],
            'rating' => $filters['rating'],
            'availability' => $filters['availability'],
            'discount' => $filters['discount'],
            'specs' => $filters['specs'],
        ]);

        // Popular categories for empty state or quick discovery
        $popularCategories = $this->categoryRepository->getAllWithParents(['status' => 'active', 'parent_id' => 'root']);

        // Breadcrumbs
        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Search', 'url' => '/search'],
        ];
        if ($search !== '') {
            $breadcrumbs[] = ['label' => '“' . $search . '”', 'url' => ''];
        }

        // Helper for filter URLs
        $buildFilterUrl = function (array $overrides = []) use ($request): string {
            $current = $request->query();
            foreach ($overrides as $k => $v) {
                if ($v === null) {
                    unset($current[$k]);
                } else {
                    $current[$k] = $v;
                }
            }
            if (!isset($overrides['page'])) {
                unset($current['page']);
            }
            $query = http_build_query($current);
            return '/search' . ($query !== '' ? '?' . $query : '');
        };

        $pageTitle = $search !== '' 
            ? "Search: “{$search}” — " . config('app.name', 'TechStore')
            : "Search Hardware Catalog — " . config('app.name', 'TechStore');

        return $this->view('customer/search/index', [
            'pageTitle' => $pageTitle,
            'search' => $search,
            'products' => $products,
            'totalProducts' => $totalProducts,
            'page' => $page,
            'totalPages' => $totalPages,
            'perPage' => $perPage,
            'categoriesTree' => $categoriesTree,
            'allBrands' => $allBrands,
            'priceRange' => $priceRange,
            'filterableSpecs' => $filterableSpecs,
            'activeFilters' => $activeFilters,
            'popularCategories' => $popularCategories,
            'popularSearches' => self::POPULAR_SEARCHES,
            'breadcrumbs' => $breadcrumbs,
            'buildFilterUrl' => $buildFilterUrl,
            'sort' => $sort,
            'viewMode' => $viewMode,
            'minPrice' => $filters['min_price'],
            'maxPrice' => $filters['max_price'],
            'rating' => $filters['rating'],
            'availability' => $filters['availability'],
            'discount' => $filters['discount'],
            'selectedBrands' => $filters['brands'],
            'brandSlug' => $brandSlug,
            'categorySlug' => $categorySlug,
            'specs' => $filters['specs'],
            'request' => $request,
        ], 'layouts/main');
    }

    /**
     * Live search autocomplete suggestion API.
     * Responds with JSON containing matched products, categories, brands, and suggestions.
     */
    public function suggest(Request $request): Response
    {
        $query = trim((string) ($request->query('q') ?? $request->query('query', '')));

        if ($query === '') {
            return Response::json([
                'success' => true,
                'query' => '',
                'total' => 0,
                'products' => [],
                'categories' => [],
                'brands' => [],
                'popular_searches' => self::POPULAR_SEARCHES,
            ]);
        }

        // Live product matches (up to 6)
        $rawProducts = $this->productRepository->searchLiveSuggestions($query, 6);
        $totalMatches = $this->productRepository->countTotal(['status' => 'published', 'search' => $query]);

        $products = array_map(function ($p) {
            $price = (float) $p['price'];
            $salePrice = !empty($p['sale_price']) && (float) $p['sale_price'] < $price 
                ? (float) $p['sale_price'] 
                : null;

            return [
                'id' => (int) $p['id'],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'sku' => $p['sku'],
                'url' => '/product/' . $p['slug'],
                'thumbnail' => $p['thumbnail'] ?: '/assets/images/product-placeholder.png',
                'brand_name' => $p['brand_name'] ?? null,
                'category_name' => $p['category_name'] ?? null,
                'price' => $price,
                'sale_price' => $salePrice,
                'formatted_price' => '৳' . number_format($price),
                'formatted_sale_price' => $salePrice !== null ? '৳' . number_format($salePrice) : null,
                'in_stock' => ((int) ($p['stock'] ?? 0)) > 0,
            ];
        }, $rawProducts);

        // Matching categories
        $rawCategories = $this->categoryRepository->searchMatching($query, 4);
        $categories = array_map(function ($c) {
            return [
                'id' => (int) $c['id'],
                'name' => $c['name'],
                'slug' => $c['slug'],
                'url' => '/category/' . $c['slug'],
                'product_count' => (int) ($c['product_count'] ?? 0),
            ];
        }, $rawCategories);

        // Matching brands
        $rawBrands = $this->brandRepository->searchMatching($query, 4);
        $brands = array_map(function ($b) {
            return [
                'id' => (int) $b['id'],
                'name' => $b['name'],
                'slug' => $b['slug'],
                'url' => '/products?brand=' . $b['slug'],
                'product_count' => (int) ($b['product_count'] ?? 0),
            ];
        }, $rawBrands);

        return Response::json([
            'success' => true,
            'query' => $query,
            'total' => $totalMatches,
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'popular_searches' => self::POPULAR_SEARCHES,
        ]);
    }

    /**
     * Build active filter chips with removal URLs.
     */
    private function buildActiveFilterChips(Request $request, array $state): array
    {
        $chips = [];
        $baseParams = $request->query();
        unset($baseParams['page']);

        $makeUrl = function (array $paramsToDrop = [], array $specsToDrop = []) use ($baseParams): string {
            $copy = $baseParams;
            foreach ($paramsToDrop as $k) {
                unset($copy[$k]);
            }
            if (!empty($specsToDrop) && isset($copy['specs']) && is_array($copy['specs'])) {
                foreach ($specsToDrop as $sk) {
                    unset($copy['specs'][$sk]);
                }
                if (empty($copy['specs'])) {
                    unset($copy['specs']);
                }
            }
            $query = http_build_query($copy);
            return '/search' . ($query !== '' ? '?' . $query : '');
        };

        // Search chip
        if (!empty($state['search'])) {
            $chips[] = [
                'type' => 'search',
                'label' => 'Search: “' . $state['search'] . '”',
                'remove_url' => $makeUrl(['q', 'search']),
            ];
        }

        // Category chip
        if (!empty($state['categorySlug'])) {
            $chips[] = [
                'type' => 'category',
                'label' => 'Category: ' . ucwords(str_replace('-', ' ', $state['categorySlug'])),
                'remove_url' => $makeUrl(['category']),
            ];
        }

        // Brand chips
        if (!empty($state['brandSlug'])) {
            $chips[] = [
                'type' => 'brand',
                'label' => 'Brand: ' . ucfirst($state['brandSlug']),
                'remove_url' => $makeUrl(['brand']),
            ];
        }
        if (!empty($state['brands'])) {
            foreach ($state['brands'] as $b) {
                $chips[] = [
                    'type' => 'brand_item',
                    'label' => 'Brand: ' . ucfirst($b),
                    'remove_url' => (function () use ($baseParams, $b): string {
                        $copy = $baseParams;
                        if (isset($copy['brands'])) {
                            if (is_array($copy['brands'])) {
                                $copy['brands'] = array_values(array_diff($copy['brands'], [$b]));
                                if (empty($copy['brands'])) {
                                    unset($copy['brands']);
                                }
                            }
                        }
                        $q = http_build_query($copy);
                        return '/search' . ($q !== '' ? '?' . $q : '');
                    })(),
                ];
            }
        }

        // Price chip
        if ($state['minPrice'] !== null && $state['maxPrice'] !== null) {
            $chips[] = [
                'type' => 'price',
                'label' => 'Price: ৳' . number_format($state['minPrice']) . ' — ৳' . number_format($state['maxPrice']),
                'remove_url' => $makeUrl(['min_price', 'max_price']),
            ];
        } elseif ($state['minPrice'] !== null) {
            $chips[] = [
                'type' => 'price',
                'label' => 'Price: Above ৳' . number_format($state['minPrice']),
                'remove_url' => $makeUrl(['min_price']),
            ];
        } elseif ($state['maxPrice'] !== null) {
            $chips[] = [
                'type' => 'price',
                'label' => 'Price: Under ৳' . number_format($state['maxPrice']),
                'remove_url' => $makeUrl(['max_price']),
            ];
        }

        // Rating chip
        if ($state['rating'] !== null) {
            $chips[] = [
                'type' => 'rating',
                'label' => 'Rating: ' . $state['rating'] . '★ & above',
                'remove_url' => $makeUrl(['rating']),
            ];
        }

        // Availability chip
        if (!empty($state['availability'])) {
            $chips[] = [
                'type' => 'availability',
                'label' => $state['availability'] === 'in_stock' ? 'In Stock Only' : 'Out of Stock',
                'remove_url' => $makeUrl(['availability']),
            ];
        }

        // Discount chip
        if (!empty($state['discount'])) {
            $chips[] = [
                'type' => 'discount',
                'label' => '⚡ On Sale Only',
                'remove_url' => $makeUrl(['discount']),
            ];
        }

        // Specifications chips
        if (!empty($state['specs']) && is_array($state['specs'])) {
            foreach ($state['specs'] as $specName => $specVal) {
                if ($specVal !== '' && $specVal !== null) {
                    $chips[] = [
                        'type' => 'spec',
                        'label' => $specName . ': ' . $specVal,
                        'remove_url' => $makeUrl([], [$specName]),
                    ];
                }
            }
        }

        return $chips;
    }
}
