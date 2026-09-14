<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;

class ProductController extends Controller
{
    private ProductRepository $productRepository;
    private ReviewRepository $reviewRepository;

    public function __construct(
        ?ProductRepository $productRepository = null,
        ?ReviewRepository $reviewRepository = null
    ) {
        $this->productRepository = $productRepository ?? new ProductRepository();
        $this->reviewRepository = $reviewRepository ?? new ReviewRepository();
    }

    /**
     * Display the comprehensive product details page.
     */
    public function show(Request $request, string $slug): Response
    {
        $details = $this->productRepository->findWithFullDetailsBySlug($slug);

        if (!$details) {
            return $this->view('customer/errors/404', [
                'pageTitle' => 'Hardware Not Found - ' . config('app.name', 'TechStore'),
                'message' => "The product '{$slug}' could not be located in our active catalog.",
            ], 'layouts/main')->setStatusCode(404);
        }

        $product = $details['product'];
        $productId = (int) $product->id;

        // Increment views count passively
        try {
            $this->productRepository->update($productId, [
                'views_count' => (int) ($product->views_count ?? 0) + 1,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking
        }

        // Fetch related products (same category or brand)
        $relatedProducts = $this->productRepository->getRelatedProducts(
            $productId,
            !empty($product->category_id) ? (int) $product->category_id : null,
            !empty($product->brand_id) ? (int) $product->brand_id : null,
            4
        );

        // Fetch recommended products
        $recommendedProducts = $this->productRepository->getRecommended(4, [$productId]);

        // Construct SEO & breadcrumbs
        $breadcrumbs = [
            ['name' => 'Home', 'url' => '/'],
        ];

        if (!empty($details['parent_category'])) {
            $breadcrumbs[] = [
                'name' => $details['parent_category']['name'],
                'url' => '/category/' . $details['parent_category']['slug'],
            ];
        }

        if (!empty($product->category_name) && !empty($product->category_slug)) {
            $catUrl = !empty($details['parent_category'])
                ? '/category/' . $details['parent_category']['slug'] . '/' . $product->category_slug
                : '/category/' . $product->category_slug;

            $breadcrumbs[] = [
                'name' => $product->category_name,
                'url' => $catUrl,
            ];
        }

        $breadcrumbs[] = [
            'name' => $product->name,
            'url' => null, // Current page
        ];

        // Delivery fee settings from configuration or defaults
        $shippingInsideDhaka = (float) config('shipping.delivery_inside_dhaka', 60);
        $shippingOutsideDhaka = (float) config('shipping.delivery_outside_dhaka', 120);

        // Check if item is in customer/guest wishlist
        $userId = Session::get('user_id');
        $sessionId = Session::get('guest_session_id') ?: session_id();
        $isInWishlist = (new \App\Repositories\WishlistRepository())->isInWishlist(
            $productId,
            $userId ? (int) $userId : null,
            $sessionId ?: null
        );

        // Record recently viewed product in database for logged-in user
        $recentlyViewed = [];
        if ($userId) {
            try {
                $recentRepo = new \App\Repositories\RecentlyViewedRepository();
                $recentRepo->recordView((int) $userId, $productId);
                $recentlyViewed = $recentRepo->getRecentProductsForUser((int) $userId, 8, $productId);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        // Prepare SEO & Structured Data (Phase 13 — Step 41)
        $canonicalUrl = seo()->buildAbsoluteUrl('/product/' . $product->slug);
        $ogImage = !empty($product->thumbnail) ? seo()->buildAbsoluteUrl($product->thumbnail) : seo()->getDefaultOgImage();

        $jsonLdSchemas = [
            seo()->generateWebSiteSchema(),
            seo()->generateOrganizationSchema(),
            seo()->generateProductSchema($product, $details['images'] ?? [], $canonicalUrl),
        ];
        $breadcrumbSchema = seo()->generateBreadcrumbsSchema($breadcrumbs);
        if ($breadcrumbSchema) {
            $jsonLdSchemas[] = $breadcrumbSchema;
        }

        return $this->view('customer/product/show', [
            'pageTitle' => $product->meta_title ?: ($product->name . ' - ' . config('app.name', 'TechStore')),
            'metaDescription' => $product->meta_description ?: ($product->short_description ?: substr(strip_tags((string) $product->description), 0, 160)),
            'canonicalUrl' => $canonicalUrl,
            'ogImage' => $ogImage,
            'ogType' => 'product',
            'jsonLdSchemas' => $jsonLdSchemas,
            'product' => $product,
            'images' => $details['images'],
            'variants' => $details['variants'],
            'specGroups' => $details['spec_groups'],
            'reviews' => $details['reviews'],
            'ratingBreakdown' => $details['rating_breakdown'],
            'inventory' => $details['inventory'],
            'relatedProducts' => $relatedProducts,
            'recommendedProducts' => $recommendedProducts,
            'recentlyViewed' => $recentlyViewed,
            'breadcrumbs' => $breadcrumbs,
            'shippingInsideDhaka' => $shippingInsideDhaka,
            'shippingOutsideDhaka' => $shippingOutsideDhaka,
            'isInWishlist' => $isInWishlist,
        ], 'layouts/main');
    }

    /**
     * Submit a customer product review.
     */
    public function submitReview(Request $request, string $slug): Response
    {
        $details = $this->productRepository->findWithFullDetailsBySlug($slug);

        if (!$details) {
            return $this->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        $product = $details['product'];
        $customerName = trim((string) $request->input('customer_name', ''));
        $rating = (int) $request->input('rating', 5);
        $title = trim((string) $request->input('title', ''));
        $comment = trim((string) $request->input('comment', ''));

        if ($customerName === '' || $comment === '') {
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => 'Name and review comments are required.'], 422);
            }
            Session::flash('error', 'Please provide both your name and review comments.');
            return $this->redirect('/product/' . $slug . '#reviews-tab');
        }

        $userId = Session::get('user_id');
        $isVerified = 0;

        if ($userId) {
            // Verify eligibility (PRD Section 72 & Worklog Page 19)
            if (!$this->reviewRepository->isCustomerEligible((int) $userId, (int) $product->id)) {
                $msg = 'Only customers who have purchased and received this product (delivered order) are eligible to leave a review.';
                if ($request->isAjax()) {
                    return $this->json(['success' => false, 'message' => $msg], 403);
                }
                Session::flash('error', $msg);
                return $this->redirect('/product/' . $slug . '#reviews-tab');
            }

            // Check duplicate review
            if ($this->reviewRepository->hasUserReviewed((int) $userId, (int) $product->id)) {
                $msg = 'You have already submitted a review for this product.';
                if ($request->isAjax()) {
                    return $this->json(['success' => false, 'message' => $msg], 422);
                }
                Session::flash('info', $msg);
                return $this->redirect('/product/' . $slug . '#reviews-tab');
            }

            $isVerified = 1;
        }

        $this->reviewRepository->submitReview([
            'product_id' => (int) $product->id,
            'user_id' => $userId ? (int) $userId : null,
            'customer_name' => $customerName,
            'rating' => max(1, min(5, $rating)),
            'title' => $title,
            'comment' => $comment,
            'is_verified_purchase' => $isVerified,
            'status' => 'approved',
        ]);

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Your review has been successfully published!',
            ]);
        }

        Session::flash('success', 'Thank you! Your review has been published.');
        return $this->redirect('/product/' . $slug . '#reviews-tab');
    }
}
