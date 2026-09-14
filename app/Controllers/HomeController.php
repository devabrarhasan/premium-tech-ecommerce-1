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
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;

class HomeController extends Controller
{
    private CategoryRepository $categoryRepository;
    private ProductRepository $productRepository;
    private BrandRepository $brandRepository;
    private ReviewRepository $reviewRepository;
    private NewsletterRepository $newsletterRepository;
    private HomepageSectionRepository $sectionRepository;
    private BannerRepository $bannerRepository;

    public function __construct(
        ?CategoryRepository $categoryRepository = null,
        ?ProductRepository $productRepository = null,
        ?BrandRepository $brandRepository = null,
        ?ReviewRepository $reviewRepository = null,
        ?NewsletterRepository $newsletterRepository = null,
        ?HomepageSectionRepository $sectionRepository = null,
        ?BannerRepository $bannerRepository = null
    ) {
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->brandRepository = $brandRepository ?? new BrandRepository();
        $this->reviewRepository = $reviewRepository ?? new ReviewRepository();
        $this->newsletterRepository = $newsletterRepository ?? new NewsletterRepository();
        $this->sectionRepository = $sectionRepository ?? new HomepageSectionRepository();
        $this->bannerRepository = $bannerRepository ?? new BannerRepository();
    }

    /**
     * Display the flagship storefront homepage with dynamic CMS sections.
     */
    public function index(Request $request): Response
    {
        $activeSections = $this->sectionRepository->getActiveSections();

        // 1. Categories
        $categoriesLimit = !empty($activeSections['categories']['content_data']['max_display']) 
            ? (int) $activeSections['categories']['content_data']['max_display'] 
            : 6;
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

        // 2. Featured Products
        $featuredLimit = !empty($activeSections['featured']['content_data']['max_display']) 
            ? (int) $activeSections['featured']['content_data']['max_display'] 
            : 8;
        $selectedProdIds = $activeSections['featured']['content_data']['selected_product_ids'] ?? [];
        if (!empty($selectedProdIds)) {
            $featuredProducts = [];
            foreach ($selectedProdIds as $pId) {
                $p = $this->productRepository->find((int) $pId);
                if ($p && $p->status === 'published') {
                    $featuredProducts[] = $p;
                }
            }
        } else {
            $featuredProducts = $this->productRepository->getFeatured($featuredLimit);
            if (empty($featuredProducts)) {
                $featuredProducts = $this->productRepository->getLatest($featuredLimit);
            }
        }

        // 3. Best Sellers
        $bestSellersLimit = !empty($activeSections['bestsellers']['content_data']['max_display']) 
            ? (int) $activeSections['bestsellers']['content_data']['max_display'] 
            : 8;
        $bestSellers = $this->productRepository->getBestSellers($bestSellersLimit);

        // 4. Brands
        $brands = $this->brandRepository->getFeatured(8);

        // 5. Reviews
        $reviewsLimit = !empty($activeSections['reviews']['content_data']['max_display']) 
            ? (int) $activeSections['reviews']['content_data']['max_display'] 
            : 4;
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

        return $this->view('customer/home', [
            'pageTitle' => config('app.name', 'TechStore') . ' - High Performance Tech Hardware & Audio',
            'metaDescription' => 'Engineered for extreme performance. Official Apple, ASUS ROG, Sony, and Razer flagship hardware with authentic warranty and same-day delivery in Bangladesh.',
            'canonicalUrl' => seo()->buildAbsoluteUrl('/'),
            'jsonLdSchemas' => [
                seo()->generateWebSiteSchema(),
                seo()->generateOrganizationSchema(),
            ],
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'bestSellers' => $bestSellers,
            'brands' => $brands,
            'reviews' => $reviews,
            'heroProduct' => $heroProduct,
            'sections' => $activeSections,
            'banners' => $this->bannerRepository->getActiveBanners(),
        ], 'layouts/main');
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

        if ($request->isJson() || $request->header('Accept') === 'application/json') {
            return $this->json($result);
        }

        Session::flash('toast_type', $result['success'] ? 'success' : 'error');
        Session::flash('toast_message', $result['message']);
        return $this->redirect('/#newsletter');
    }
}
