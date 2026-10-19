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

        // Fetch related products (strictly from the same category per requirement) - up to 8
        $relatedProducts = [];
        if (!empty($product->category_id)) {
            $catProducts = $this->productRepository->getByCategory((int) $product->category_id, 9, 0);
            $relatedProducts = array_values(array_filter($catProducts, fn($p) => (int) $p->id !== (int) $productId));
            if (count($relatedProducts) > 8) {
                $relatedProducts = array_slice($relatedProducts, 0, 8);
            }
        }
        if (empty($relatedProducts)) {
            $relatedProducts = $this->productRepository->getRelatedProducts(
                $productId,
                !empty($product->category_id) ? (int) $product->category_id : null,
                !empty($product->brand_id) ? (int) $product->brand_id : null,
                8
            );
        }
        if (empty($relatedProducts)) {
            $catFallbacks = $this->productRepository->getFeatured(8);
            $relatedProducts = array_values(array_filter($catFallbacks, fn($p) => (int) $p->id !== (int) $productId));
        }

        // Fetch recommended products
        $recommendedProducts = $this->productRepository->getRecommended(4, [$productId]);

        // Construct SEO & breadcrumbs
        $breadcrumbs = [
            ['name' => 'Home', 'url' => '/'],
        ];

        if (!empty($product->category_name) && !empty($product->category_slug)) {
            $breadcrumbs[] = [
                'name' => $product->category_name,
                'url' => '/category/' . $product->category_slug,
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
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        if (!$userId) {
            try {
                $authUser = (new \App\Services\AuthService())->user();
                if ($authUser) {
                    $userId = is_array($authUser) ? ($authUser['id'] ?? null) : ($authUser->id ?? null);
                }
            } catch (\Throwable $e) {}
        }
        $sessionId = Session::get('guest_session_id') ?: session_id();
        $isInWishlist = (new \App\Repositories\WishlistRepository())->isInWishlist(
            $productId,
            $userId ? (int) $userId : null,
            $sessionId ?: null
        );

        // Record recently viewed product in database for logged-in user and session
        $recentlyViewed = [];
        if ($userId) {
            try {
                $recentRepo = new \App\Repositories\RecentlyViewedRepository();
                $recentRepo->recordView((int) $userId, $productId);
                $recentlyViewed = $recentRepo->getRecentProductsForUser((int) $userId, 8, $productId);
            } catch (\Throwable $e) {
                // Non-blocking
            }
        } else {
            // Track guest recent views in session (last 24 hours timestamped)
            if (!isset($_SESSION['recently_viewed_session']) || !is_array($_SESSION['recently_viewed_session'])) {
                $_SESSION['recently_viewed_session'] = [];
            }
            $_SESSION['recently_viewed_session'][$productId] = time();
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

        // Active promotion check
        $promotionRepo = new \App\Repositories\PromotionRepository();
        $activePromotion = $promotionRepo->getActivePromotionForProduct($productId);

        // Review eligibility & customer review check
        $reviewEligibility = $this->reviewRepository->getReviewEligibility($userId ? (int) $userId : 0, (int) $productId);
        $userReview = $userId ? $this->reviewRepository->getUserReviewForProduct((int) $userId, (int) $productId) : null;

        // Fetch customer product questions & answers
        $questionRepo = new \App\Repositories\ProductQuestionRepository();
        $questions = $questionRepo->getByProduct($productId, $userId ? (int) $userId : null);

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
            'activePromotion' => $activePromotion,
            'reviewEligibility' => $reviewEligibility,
            'userReview' => $userReview,
            'questions' => $questions,
        ], 'layouts/main');
    }

    /**
     * Submit a customer product review with strict real-world eligibility checks:
     * - User must be logged in.
     * - User must have ordered the product.
     * - Order must be delivered.
     * - Product/order must NOT have been returned or refunded.
     * - User must not have already reviewed the product.
     */
    public function submitReview(Request $request, string $slug): Response
    {
        $details = $this->productRepository->findWithFullDetailsBySlug($slug);

        if (!$details) {
            return $this->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        $product = $details['product'];

        // 1. Customer MUST be logged in
        $userId = Session::get('user_id');
        if (!$userId) {
            $msg = 'Please log in to your account to review this product. Only customers with delivered orders can write a review.';
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => $msg, 'require_login' => true], 401);
            }
            Session::flash('error', $msg);
            return $this->redirect('/login?redirect=' . urlencode('/product/' . $slug . '#tab-reviews'));
        }

        // 2. Validate inputs
        $customerName = trim((string) $request->input('customer_name', ''));
        $rating = (int) $request->input('rating', 5);
        $title = trim((string) $request->input('title', ''));
        $comment = trim((string) $request->input('comment', ''));

        if ($comment === '') {
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => 'Please provide your review feedback comment.'], 422);
            }
            Session::flash('error', 'Please write your review feedback comments.');
            return $this->redirect('/product/' . $slug . '#tab-reviews');
        }

        if ($customerName === '') {
            $user = Session::get('user');
            $customerName = !empty($user['name']) ? $user['name'] : 'Verified Buyer';
        }

        // 3. Strict Real-World Review Eligibility Check
        $eligibility = $this->reviewRepository->getReviewEligibility((int) $userId, (int) $product->id);

        if (!$eligibility['can_review']) {
            $statusCode = match ($eligibility['status']) {
                'already_reviewed' => 422,
                'not_logged_in' => 401,
                default => 403,
            };

            if ($request->isAjax()) {
                return $this->json([
                    'success' => false,
                    'message' => $eligibility['message'],
                    'eligibility_status' => $eligibility['status'],
                ], $statusCode);
            }

            Session::flash($eligibility['status'] === 'already_reviewed' ? 'info' : 'error', $eligibility['message']);
            return $this->redirect('/product/' . $slug . '#tab-reviews');
        }

        // 4. Submit the verified review with default 'pending' status for moderation
        $this->reviewRepository->submitReview([
            'product_id' => (int) $product->id,
            'user_id' => (int) $userId,
            'customer_name' => $customerName,
            'rating' => max(1, min(5, $rating)),
            'title' => $title,
            'comment' => $comment,
            'is_verified_purchase' => 1,
            'status' => 'pending',
        ]);

        // Dispatch activity notification to Admin Notifications Center (Review tab)
        try {
            $notifRepo = new \App\Repositories\NotificationRepository();
            $notifRepo->createNotification(
                null,
                'review',
                'Review Pending',
                "Review pending from {$customerName} for product '{$product->name}'.",
                "/admin/reviews?status=pending"
            );
        } catch (\Throwable $e) {
            // Non-blocking
        }

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Thank you! Your verified review has been submitted for moderation and will appear once approved.',
            ]);
        }

        Session::flash('success', 'Thank you! Your verified review has been submitted for moderation.');
        return $this->redirect('/product/' . $slug . '#tab-reviews');
    }

    /**
     * Customer submits a product question.
     */
    public function askQuestion(Request $request, string $slug): Response
    {
        $details = $this->productRepository->findWithFullDetailsBySlug($slug);
        if (!$details) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Product not found.'], 404);
            }
            Session::flash('error', 'Product not found.');
            return $this->redirect('/');
        }

        $product = $details['product'];
        $productId = (int) $product->id;

        $userId = Session::get('user_id') ?? Session::get('customer_id');
        $authorName = trim((string) ($request->input('author_name') ?: $request->input('name') ?: ''));
        $authorEmail = trim((string) ($request->input('author_email') ?: $request->input('email') ?: ''));
        $questionText = trim((string) $request->input('question', ''));

        if ($userId) {
            try {
                $user = (new \App\Services\AuthService())->user();
                if ($user) {
                    $authorName = $authorName ?: ($user->name ?? 'Customer');
                    $authorEmail = $authorEmail ?: ($user->email ?? null);
                }
            } catch (\Throwable $e) {}
        }

        if (empty($authorName)) {
            $authorName = 'Guest Customer';
        }

        if (empty($questionText) || mb_strlen($questionText) < 5) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Please enter a valid question (at least 5 characters).'], 422);
            }
            Session::flash('error', 'Please enter a valid question (at least 5 characters).');
            return $this->redirect('/product/' . $slug . '#tab-questions');
        }

        $questionRepo = new \App\Repositories\ProductQuestionRepository();
        $qId = $questionRepo->createQuestion([
            'product_id' => $productId,
            'user_id' => $userId ? (int) $userId : null,
            'author_name' => $authorName,
            'author_email' => $authorEmail,
            'question' => $questionText,
        ]);

        // Create admin notification
        try {
            $notifRepo = new \App\Repositories\NotificationRepository();
            $notifRepo->createNotification(
                null,
                'question',
                'New Product Question',
                "{$authorName} asked a question on '{$product->name}': \"" . mb_substr($questionText, 0, 70) . "...\"",
                '/admin/questions'
            );
        } catch (\Throwable $e) {}

        if ($request->isAjax()) {
            return Response::json([
                'success' => true,
                'message' => 'Your question has been submitted successfully! Our team will review and answer it shortly.',
                'question_id' => $qId,
            ]);
        }

        Session::flash('success', 'Your question has been submitted successfully! Our team will review and answer it shortly.');
        return $this->redirect('/product/' . $slug . '#tab-questions');
    }
}
