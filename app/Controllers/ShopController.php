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
     * Display a subcategory page.
     */
    public function subcategory(Request $request, string $parentSlug, string $subSlug): Response
    {
        $subCategory = $this->categoryRepository->findWithParentBySlug($subSlug);
        if (!$subCategory) {
            return $this->renderNotFound("Subcategory '{$subSlug}' not found.");
        }

        return $this->renderCatalog($request, $subCategory);
    }

    /**
     * Display flash deals and discounted hardware.
     */
    public function deals(Request $request): Response
    {
        // Force discount query parameter
        $_GET['discount'] = '1';
        return $this->renderCatalog($request);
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

        // Sidebar filter data
        $categoriesTree = $this->categoryRepository->getTree();
        $allBrands = $this->brandRepository->getAllWithProductCounts();
        $priceRange = $this->productRepository->getPriceRange($currentCategory ? (int) $currentCategory->id : null, $categorySlug);
        $filterableSpecs = $this->productRepository->getFilterableSpecs($currentCategory ? (int) $currentCategory->id : null, $categorySlug);

        // Subcategories if inside a category
        $subcategories = [];
        if ($currentCategory) {
            $subcategories = $this->categoryRepository->getChildren((int) $currentCategory->id);
        }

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
            if (!empty($currentCategory->parent_name)) {
                $breadcrumbs[] = [
                    'label' => $currentCategory->parent_name,
                    'url' => '/category/' . $currentCategory->parent_slug,
                ];
            }
            $breadcrumbs[] = [
                'label' => $currentCategory->name,
                'url' => '/category/' . $currentCategory->slug,
            ];
        }

        $pageTitle = $currentCategory 
            ? (!empty($currentCategory->meta_title) ? $currentCategory->meta_title : ($currentCategory->name . ' - ' . config('app.name', 'TechStore'))) 
            : 'Shop All Flagship Tech - ' . config('app.name', 'TechStore');
        $metaDescription = $currentCategory 
            ? (!empty($currentCategory->meta_description) ? $currentCategory->meta_description : ($currentCategory->description ?? "Explore {$currentCategory->name} at TechStore.")) 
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

        return $this->view('customer/shop/index', [
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
            'ogImage' => $ogImage,
            'jsonLdSchemas' => $jsonLdSchemas,
            'products' => $products,
            'totalProducts' => $totalProducts,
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

        // Brands chips
        if (!empty($state['selectedBrands'])) {
            foreach ($state['selectedBrands'] as $brandSlug) {
                $copy = $baseParams;
                if (isset($copy['brands']) && is_array($copy['brands'])) {
                    $copy['brands'] = array_values(array_filter($copy['brands'], fn($b) => $b !== $brandSlug));
                    if (empty($copy['brands'])) unset($copy['brands']);
                } elseif (isset($copy['brand'])) {
                    unset($copy['brand']);
                }
                $q = http_build_query($copy);
                $chips[] = [
                    'key' => 'brand_' . $brandSlug,
                    'label' => 'Brand: ' . ucwords(str_replace('-', ' ', $brandSlug)),
                    'remove_url' => '/products' . ($q !== '' ? '?' . $q : ''),
                ];
            }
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

        // Rating chip
        if ($state['rating'] !== null) {
            $chips[] = [
                'key' => 'rating',
                'label' => $state['rating'] . '★ & Above',
                'remove_url' => $makeUrl(['rating']),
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

        // Discount chip
        if (!empty($state['discount'])) {
            $chips[] = [
                'key' => 'discount',
                'label' => 'On Sale Only',
                'remove_url' => $makeUrl(['discount', 'on_sale']),
            ];
        }

        // Specs chips
        if (!empty($state['specs']) && is_array($state['specs'])) {
            foreach ($state['specs'] as $sKey => $sVal) {
                $chips[] = [
                    'key' => 'spec_' . $sKey,
                    'label' => ucwords(str_replace('_', ' ', (string) $sKey)) . ': ' . $sVal,
                    'remove_url' => $makeUrl([], [$sKey]),
                ];
            }
        }

        return $chips;
    }

    /**
     * Render a clean 404 page if category or product is missing.
     */
    private function renderNotFound(string $message): Response
    {
        return $this->view('customer/errors/404', [
            'pageTitle' => 'Page Not Found - ' . config('app.name', 'TechStore'),
            'message' => $message,
        ], 'layouts/main');
    }
}
