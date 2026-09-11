<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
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

    public function __construct(
        ?CategoryRepository $categoryRepository = null,
        ?ProductRepository $productRepository = null,
        ?BrandRepository $brandRepository = null,
        ?ReviewRepository $reviewRepository = null,
        ?NewsletterRepository $newsletterRepository = null
    ) {
        $this->categoryRepository = $categoryRepository ?? new CategoryRepository();
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->brandRepository = $brandRepository ?? new BrandRepository();
        $this->reviewRepository = $reviewRepository ?? new ReviewRepository();
        $this->newsletterRepository = $newsletterRepository ?? new NewsletterRepository();
    }

    /**
     * Display the flagship storefront homepage.
     */
    public function index(Request $request): Response
    {
        $categories = $this->categoryRepository->getFeatured(6);
        $featuredProducts = $this->productRepository->getFeatured(8);
        $bestSellers = $this->productRepository->getBestSellers(8);
        $brands = $this->brandRepository->getFeatured(8);
        $reviews = $this->reviewRepository->getApprovedReviews(4);

        // Fallback for featured products if catalog is fresh
        if (empty($featuredProducts)) {
            $featuredProducts = $this->productRepository->getLatest(8);
        }

        // Highlight hero flagship product (M3 Max MacBook or first featured product)
        $heroProduct = null;
        foreach ($featuredProducts as $p) {
            if (str_contains(strtolower($p->name ?? ''), 'macbook') || str_contains(strtolower($p->name ?? ''), 'rog')) {
                $heroProduct = $p;
                break;
            }
        }
        if (!$heroProduct && !empty($featuredProducts)) {
            $heroProduct = $featuredProducts[0];
        }

        return $this->view('customer/home', [
            'pageTitle' => config('app.name', 'TechStore') . ' - High Performance Tech Hardware & Audio',
            'metaDescription' => 'Engineered for extreme performance. Official Apple, ASUS ROG, Sony, and Razer flagship hardware with authentic warranty and same-day delivery in Bangladesh.',
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'bestSellers' => $bestSellers,
            'brands' => $brands,
            'reviews' => $reviews,
            'heroProduct' => $heroProduct,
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
