<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\BannerRepository;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\HomepageSectionRepository;
use App\Repositories\NewsletterRepository;
use App\Repositories\FeaturedProductHighlightRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\TopCategoryRepository;
use App\Services\Mail\MailService;

class HomeController extends Controller
{
    private CategoryRepository $categoryRepository;
    private ProductRepository $productRepository;
    private BrandRepository $brandRepository;
    private ReviewRepository $reviewRepository;
    private NewsletterRepository $newsletterRepository;
    private HomepageSectionRepository $sectionRepository;
    private BannerRepository $bannerRepository;
    private TopCategoryRepository $topCategoryRepository;
    private FeaturedProductHighlightRepository $featuredHighlightRepository;
    private MailService $mailService;

    public function __construct(
        ?CategoryRepository $categoryRepository = null,
        ?ProductRepository $productRepository = null,
        ?BrandRepository $brandRepository = null,
        ?ReviewRepository $reviewRepository = null,
        ?NewsletterRepository $newsletterRepository = null,
        ?HomepageSectionRepository $sectionRepository = null,
        ?BannerRepository $bannerRepository = null,
        ?TopCategoryRepository $topCategoryRepository = null,
        ?FeaturedProductHighlightRepository $featuredHighlightRepository = null,
        ?MailService $mailService = null
    ) {
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->brandRepository = $brandRepository ?? new BrandRepository();
        $this->reviewRepository = $reviewRepository ?? new ReviewRepository();
        $this->newsletterRepository = $newsletterRepository ?? new NewsletterRepository();
        $this->sectionRepository = $sectionRepository ?? new HomepageSectionRepository();
        $this->bannerRepository = $bannerRepository ?? new BannerRepository();
        $this->topCategoryRepository = $topCategoryRepository ?? new TopCategoryRepository();
        $this->featuredHighlightRepository = $featuredHighlightRepository ?? new FeaturedProductHighlightRepository();
        $this->mailService = $mailService ?? new MailService();
    }

    /**
     * Display the flagship storefront homepage with dynamic CMS sections.
     */
    public function index(Request $request): Response
    {
        // Cache homepage marketing & catalog dataset for 120 seconds to maximize throughput and achieve sub-5ms TTFB
        $pageData = \App\Core\Cache::remember('storefront_homepage_view_data_v1', 120, function () {
            $activeSections = $this->sectionRepository->getActiveSections();

            // 1. Categories
            $categoriesLimit = !empty($activeSections['categories']['content_data']['max_display']) 
                ? (int) $activeSections['categories']['content_data']['max_display'] 
                : 12;
            $selectedCatIds = $activeSections['categories']['content_data']['selected_category_ids'] ?? [];
            if (!empty($selectedCatIds)) {
                $categories = [];
                foreach ($selectedCatIds as $cId) {
                    $c = $this->categoryRepository->find((int) $cId);
                    if ($c) {
                        $categories[] = $c;
                    }
                }
            } else {
                $categories = $this->categoryRepository->getFeatured($categoriesLimit);
            }

            // 2. Featured Showcase Products (Curated by admin with custom 3-features and verified customer ratings)
            $featuredProducts = $this->featuredHighlightRepository->getFeaturedProductsAsModels(true);

            // 3. Best Sellers
            $bestSellersLimit = !empty($activeSections['bestsellers']['content_data']['max_display']) 
                ? (int) $activeSections['bestsellers']['content_data']['max_display'] 
                : 8;
            $bestSellers = $this->productRepository->getBestSellers($bestSellersLimit);

            // 4. Brands (Storefront Trusted Brands Showcase)
            $brands = $this->brandRepository->getAllActive();

            // 5. Reviews
            $reviewsLimit = !empty($activeSections['reviews']['content_data']['max_display']) 
                ? max(20, (int) $activeSections['reviews']['content_data']['max_display']) 
                : 20;
            $selectedReviewIds = $activeSections['reviews']['content_data']['selected_review_ids'] ?? [];
            if (!empty($selectedReviewIds)) {
                $reviews = [];
                foreach ($selectedReviewIds as $rId) {
                    $r = $this->reviewRepository->find((int) $rId);
                    if ($r && $r->status === 'approved') {
                        $reviews[] = $r;
                    }
                }
            } else {
                $reviews = $this->reviewRepository->getApprovedReviews($reviewsLimit);
            }

            // 6. Hero Flagship Product
            $heroProduct = null;
            $heroFlagshipId = $activeSections['hero']['content_data']['flagship_product_id'] ?? null;
            if (!empty($heroFlagshipId)) {
                $heroProduct = $this->productRepository->find((int) $heroFlagshipId);
            }
            if (!$heroProduct) {
                foreach ($featuredProducts as $p) {
                    if (str_contains(strtolower($p->name ?? ''), 'macbook') || str_contains(strtolower($p->name ?? ''), 'rog')) {
                        $heroProduct = $p;
                        break;
                    }
                }
            }
            if (!$heroProduct && !empty($featuredProducts)) {
                $heroProduct = $featuredProducts[0];
            }

            // 7. Attach Active Promotional Pricing & Flash Sale Badges to Homepage Products
            $promoRepo = new \App\Repositories\PromotionRepository();
            $allHomeProducts = array_merge($featuredProducts, $bestSellers);
            if (!empty($allHomeProducts)) {
                $pIds = array_unique(array_map(fn($p) => (int) $p->id, $allHomeProducts));
                $promoMap = $promoRepo->getActivePromotionMapForProducts($pIds);
                if (!empty($promoMap)) {
                    foreach ($allHomeProducts as $p) {
                        $pid = (int) $p->id;
                        if (isset($promoMap[$pid])) {
                            $pPromo = $promoMap[$pid];
                            $regP = (float) $p->price;
                            $calcPromo = $promoRepo->calculatePromotionalPrice($regP, $pPromo);
                            $p->promo_price = $calcPromo;
                            $p->is_flash_sale = !empty($pPromo['is_flash_sale']);
                            $p->promotion_name = $pPromo['promotion_name'];
                        }
                    }
                }
            }

            // 8. Retrieve Active Flash Sale Campaign with Products for Homepage Showcase
            $activeFlashSale = null;
            $activePromosWithProducts = $promoRepo->getActivePromotionsWithProducts(6);
            foreach ($activePromosWithProducts as $promoCandidate) {
                if (!empty($promoCandidate['is_flash_sale']) && !empty($promoCandidate['products'])) {
                    $activeFlashSale = $promoCandidate;
                    break;
                }
            }

            // 9. Retrieve All Active Flash Sales, Promotions & Coupons for Running Marquee Ticker
            $marqueeOffers = $promoRepo->getActiveOffersForTicker();

            // 10. Retrieve Top Categories (Bestselling Categories Showcase - Max 4)
            $topCategories = $this->topCategoryRepository->getActive(4);

            return [
                'categories' => $categories,
                'topCategories' => $topCategories,
                'featuredProducts' => $featuredProducts,
                'bestSellers' => $bestSellers,
                'brands' => $brands,
                'reviews' => $reviews,
                'heroProduct' => $heroProduct,
                'sections' => $activeSections,
                'banners' => $this->bannerRepository->getActiveBanners(),
                'activeFlashSale' => $activeFlashSale,
                'marqueeOffers' => $marqueeOffers,
            ];
        });

        return $this->view('customer/home', array_merge([
            'pageTitle' => config('app.name', 'TechStore') . ' - High Performance Tech Hardware & Audio',
            'metaDescription' => 'Engineered for extreme performance. Official Apple, ASUS ROG, Sony, and Razer flagship hardware with authentic warranty and same-day delivery in Bangladesh.',
            'canonicalUrl' => seo()->buildAbsoluteUrl('/'),
            'jsonLdSchemas' => [
                seo()->generateWebSiteSchema(),
                seo()->generateOrganizationSchema(),
            ],
        ], $pageData), 'layouts/main');
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribeNewsletter(Request $request): Response
    {
        $email = trim((string) ($request->post('email') ?? $request->input('email', '')));

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if ($request->isJson() || $request->header('Accept') === 'application/json') {
                return $this->json([
                    'success' => false,
                    'message' => 'Please enter a valid email address.',
                ], 422);
            }

            Session::flash('toast_type', 'error');
            Session::flash('toast_message', 'Please enter a valid email address.');
            return $this->redirect('/#newsletter');
        }

        $result = $this->newsletterRepository->subscribe($email);

        if (!empty($result['is_new'])) {
            try {
                $this->mailService->sendVipWelcome($email);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        if ($request->isJson() || $request->header('Accept') === 'application/json') {
            return $this->json($result);
        }

        Session::flash('toast_type', $result['success'] ? 'success' : 'error');
        Session::flash('toast_message', $result['message']);
        return $this->redirect('/#newsletter');
    }
}
