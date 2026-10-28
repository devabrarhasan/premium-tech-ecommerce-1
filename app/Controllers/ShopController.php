<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

class ShopController extends Controller
{
    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;
    private BrandRepository $brandRepository;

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
     * Display the main catalog shop page with multi-faceted filtering.
     */
    public function index(Request $request): Response
    {
        return $this->renderCatalog($request);
    }

    /**
     * Display a specific category page with banner and subcategories.
     */
    public function category(Request $request, string $slug): Response
    {
        $currentCategory = $this->categoryRepository->findWithParentBySlug($slug);
        if (!$currentCategory) {
            return $this->renderNotFound("Category '{$slug}' not found.");
        }

        return $this->renderCatalog($request, $currentCategory);
    }

    /**
     * Display a subcategory page (redirects to main category in flat architecture).
     */
    public function subcategory(Request $request, string $parentSlug, string $subSlug): Response
    {
        return $this->redirect('/category/' . $subSlug, 301);
    }

    /**
     * Core catalog rendering engine with filters, sorting, and pagination.
     */
    private function renderCatalog(Request $request, ?Category $currentCategory = null): Response
    {
        $page = max(1, (int) ($request->query('page', 1)));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        // Extract query parameters
        $search = trim((string) ($request->query('q') ?? $request->query('search', '')));
        $categorySlug = $currentCategory ? $currentCategory->slug : ($request->query('category') ?: null);
        
        // Brand filter (support single 'brand' or array 'brands')
        $brandsParam = $request->query('brands');
        $singleBrand = $request->query('brand');
        $selectedBrands = [];
        if (is_array($brandsParam)) {
            $selectedBrands = array_filter(array_map('trim', $brandsParam));
        } elseif (!empty($brandsParam)) {
            $selectedBrands = [trim((string) $brandsParam)];
        } elseif (!empty($singleBrand)) {
            $selectedBrands = [trim((string) $singleBrand)];
        }

        $minPrice = $request->query('min_price') !== null && $request->query('min_price') !== '' ? (float) $request->query('min_price') : null;
        $maxPrice = $request->query('max_price') !== null && $request->query('max_price') !== '' ? (float) $request->query('max_price') : null;
        $rating = $request->query('rating') !== null && $request->query('rating') !== '' ? (float) $request->query('rating') : null;
        $availability = $request->query('availability') ?: null;
        $discount = !empty($request->query('discount')) || !empty($request->query('on_sale'));
        $sort = (string) ($request->query('sort') ?: 'featured');
        $viewMode = $request->query('view') === 'list' ? 'list' : 'grid';

        // Specs filters (specs[field_name]=value)
        $specs = is_array($request->query('specs')) ? array_filter($request->query('specs')) : [];

        // Build Repository filter payload
        $filters = [
            'status' => 'published',
            'published_only' => true,
            'sort' => $sort,
        ];

        if ($search !== '') $filters['search'] = $search;
        if ($categorySlug) $filters['category_slug'] = $categorySlug;
        if (!empty($selectedBrands)) $filters['brands'] = $selectedBrands;
        if ($minPrice !== null) $filters['min_price'] = $minPrice;
        if ($maxPrice !== null) $filters['max_price'] = $maxPrice;
        if ($rating !== null) $filters['rating'] = $rating;
        if ($availability) $filters['availability'] = $availability;
        if ($discount) $filters['discount'] = true;
        if (!empty($specs)) $filters['specs'] = $specs;

        // Query products and total counts
        $totalProducts = $this->productRepository->countTotal($filters);
        $totalPages = max(1, (int) ceil($totalProducts / $perPage));
        $products = $this->productRepository->getAllWithRelations($filters, $perPage, $offset);

        // Attach active promotional pricing & flash sale badges to products
        if (!empty($products)) {
            $pIds = array_map(fn($p) => (int) $p->id, $products);
            $pRepo = new \App\Repositories\PromotionRepository();
            $promoMap = $pRepo->getActivePromotionMapForProducts($pIds);
            if (!empty($promoMap)) {
                foreach ($products as $p) {
                    $pid = (int) $p->id;
                    if (isset($promoMap[$pid])) {
                        $pPromo = $promoMap[$pid];
                        $regP = (float) $p->price;
                        $calcPromo = $pRepo->calculatePromotionalPrice($regP, $pPromo);
                        $p->promo_price = $calcPromo;
                        $p->is_flash_sale = !empty($pPromo['is_flash_sale']);
                        $p->promotion_name = $pPromo['promotion_name'];
                    }
                }
            }
        }

        // Sidebar filter data (cached to accelerate catalog browsing and reduce DB pressure)
        $categoriesTree = \App\Core\Cache::remember('catalog_categories_tree_v1', 300, fn() => $this->categoryRepository->getTree());
        $allBrands = \App\Core\Cache::remember('catalog_brands_with_counts_v1', 300, fn() => $this->brandRepository->getAllWithProductCounts());
        $priceRange = $this->productRepository->getPriceRange($currentCategory ? (int) $currentCategory->id : null, $categorySlug);
        $filterableSpecs = $this->productRepository->getFilterableSpecs($currentCategory ? (int) $currentCategory->id : null, $categorySlug);

        // Subcategories empty in flat category system
        $subcategories = [];

        // Active Filter Chips Generation
        $activeFilters = $this->buildActiveFilterChips($request, [
            'search' => $search,
            'currentCategory' => $currentCategory,
            'categorySlug' => $categorySlug,
            'selectedBrands' => $selectedBrands,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'rating' => $rating,
            'availability' => $availability,
            'discount' => $discount,
            'specs' => $specs,
        ]);

        // Breadcrumbs setup
        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Shop', 'url' => '/products'],
        ];
        if ($currentCategory) {
            $breadcrumbs[] = [
                'label' => $currentCategory->name,
                'url' => '/category/' . $currentCategory->slug,
            ];
        }

        $pageTitle = $currentCategory 
            ? (!empty($currentCategory->meta_title) ? $currentCategory->meta_title : ($currentCategory->name . ' - ' . config('app.name', 'ubuyee'))) 
            : 'Shop All Flagship Tech - ' . config('app.name', 'ubuyee');
        $metaDescription = $currentCategory 
            ? (!empty($currentCategory->meta_description) ? $currentCategory->meta_description : ($currentCategory->description ?? "Explore {$currentCategory->name} at ubuyee.")) 
            : 'Discover flagship laptops, smartphones, acoustics, and accessories with official warranty and rapid delivery.';

        // SEO canonical URL & Structured Data (Phase 13 — Step 41)
        $canonicalUrl = $currentCategory 
            ? seo()->buildAbsoluteUrl('/category/' . $currentCategory->slug) 
            : seo()->buildAbsoluteUrl('/products');
        $ogImage = ($currentCategory && !empty($currentCategory->image)) 
            ? seo()->buildAbsoluteUrl($currentCategory->image) 
            : seo()->getDefaultOgImage();

        $jsonLdSchemas = [
            seo()->generateWebSiteSchema(),
            seo()->generateOrganizationSchema(),
        ];
        $breadcrumbSchema = seo()->generateBreadcrumbsSchema($breadcrumbs);
        if ($breadcrumbSchema) {
            $jsonLdSchemas[] = $breadcrumbSchema;
        }

        $totalCatalogCount = $this->productRepository->countTotal([]);
        $ratingCounts = [
            5 => $this->productRepository->countTotal(['rating' => 5]),
            4 => $this->productRepository->countTotal(['rating' => 4]),
            3 => $this->productRepository->countTotal(['rating' => 3]),
            2 => $this->productRepository->countTotal(['rating' => 2]),
            1 => $this->productRepository->countTotal(['rating' => 1]),
        ];

        return $this->view('customer/shop/index', [
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
            'ogImage' => $ogImage,
            'jsonLdSchemas' => $jsonLdSchemas,
            'products' => $products,
            'totalProducts' => $totalProducts,
            'totalCatalogCount' => $totalCatalogCount,
            'ratingCounts' => $ratingCounts,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'currentCategory' => $currentCategory,
            'subcategories' => $subcategories,
            'categoriesTree' => $categoriesTree,
            'allBrands' => $allBrands,
            'priceRange' => $priceRange,
            'filterableSpecs' => $filterableSpecs,
            'activeFilters' => $activeFilters,
            'breadcrumbs' => $breadcrumbs,
            'selectedBrands' => $selectedBrands,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'rating' => $rating,
            'availability' => $availability,
            'discount' => $discount,
            'sort' => $sort,
            'viewMode' => $viewMode,
            'search' => $search,
            'specs' => $specs,
            'request' => $request,
        ], 'layouts/main');
    }

    /**
     * Build active filter chips with removal URLs.
     */
    private function buildActiveFilterChips(Request $request, array $state): array
    {
        $chips = [];
        $baseParams = $request->query();
        unset($baseParams['page']); // Reset page on filter removal

        $makeUrl = function(array $paramsToDrop = [], array $specsToDrop = []) use ($baseParams): string {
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
            return '/products' . ($query !== '' ? '?' . $query : '');
        };

        // Search chip
        if (!empty($state['search'])) {
            $chips[] = [
                'key' => 'q',
                'label' => 'Search: "' . $state['search'] . '"',
                'remove_url' => $makeUrl(['q', 'search']),
            ];
        }

        // Category chip (only if not viewing category direct page)
        if (empty($state['currentCategory']) && !empty($state['categorySlug'])) {
            $chips[] = [
                'key' => 'category',
                'label' => 'Category: ' . ucwords(str_replace('-', ' ', $state['categorySlug'])),
                'remove_url' => $makeUrl(['category']),
            ];
        }

        // Price chip
        if ($state['minPrice'] !== null || $state['maxPrice'] !== null) {
            $lbl = 'Price: ';
            if ($state['minPrice'] !== null && $state['maxPrice'] !== null) {
                $lbl .= '৳' . number_format($state['minPrice']) . ' - ৳' . number_format($state['maxPrice']);
            } elseif ($state['minPrice'] !== null) {
                $lbl .= 'Above ৳' . number_format($state['minPrice']);
            } else {
                $lbl .= 'Under ৳' . number_format($state['maxPrice']);
            }
            $chips[] = [
                'key' => 'price',
                'label' => $lbl,
                'remove_url' => $makeUrl(['min_price', 'max_price']),
            ];
        }

        // Availability chip
        if (!empty($state['availability'])) {
            $chips[] = [
                'key' => 'availability',
                'label' => 'In Stock Only',
                'remove_url' => $makeUrl(['availability']),
            ];
        }

        return $chips;
    }

    /**
     * Render a clean 404 page if category or product is missing.
     */
    private function renderNotFound(string $message): Response
    {
        return $this->view('customer/errors/404', [
            'pageTitle' => 'Page Not Found - ' . config('app.name', 'ubuyee'),
            'message' => $message,
        ], 'layouts/main');
    }
}
