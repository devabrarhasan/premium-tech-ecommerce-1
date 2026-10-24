<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\NotificationRepository;
use App\Repositories\ReviewRepository;

class AdminReviewController extends Controller
{
    private ReviewRepository $reviewRepo;
    private NotificationRepository $notifRepo;

    public function __construct(
        ?ReviewRepository $reviewRepo = null,
        ?NotificationRepository $notifRepo = null
    ) {
        $this->reviewRepo = $reviewRepo ?? new ReviewRepository();
        $this->notifRepo = $notifRepo ?? new NotificationRepository();
    }

    /**
     * Admin Reviews Listing with Status Tabs, Star Filter, Search, and KPIs.
     * Conforms to PRD Section 93 (Review Admin) and Worklog Step 34.
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 15;

        $filters = [
            'status' => trim((string) $request->query('status', 'all')),
            'rating' => trim((string) $request->query('rating', 'all')),
            'search' => trim((string) $request->query('search', '')),
            'sort' => trim((string) $request->query('sort', 'newest')),
        ];

        $data = $this->reviewRepo->getReviewsForAdmin($filters, $page, $perPage);

        return $this->view('admin/reviews/index', [
            'pageTitle' => 'Reviews Moderation — ' . config('app.name', 'TechStore') . ' Admin',
            'reviews' => $data['reviews'],
            'total' => $data['total'],
            'currentPage' => $data['current_page'],
            'totalPages' => $data['last_page'],
            'perPage' => $data['per_page'],
            'tabCounts' => $data['tab_counts'],
            'kpis' => $data['kpis'],
            'filters' => $filters,
        ], 'layouts/admin');
    }

    /**
     * Update review status between pending and approved.
     */
    public function updateStatus(Request $request, int|string|null $id = null): Response
    {
        $reviewId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $status = strtolower(trim((string) $request->input('status', '')));

        if (!in_array($status, ['pending', 'approved'], true)) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Invalid status option.'], 400);
            }
            Session::flash('error', 'Invalid review status selected.');
            return $this->redirect('/admin/reviews');
        }

        $review = $this->reviewRepo->findReviewForAdmin($reviewId);
        if (!$review) {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Review not found.'], 404);
            }
            Session::flash('error', "Review #{$reviewId} could not be found.");
            return $this->redirect('/admin/reviews');
        }

        $success = $this->reviewRepo->updateStatus($reviewId, $status);

        if ($success) {
            if ($status === 'approved') {
                if (!empty($review['user_id'])) {
                    $this->notifRepo->createNotification(
                        (int) $review['user_id'],
                        'system',
                        'Review Published',
                        "Your review for '{$review['product_name']}' has been approved and is now live on our store.",
                        "/product/" . ($review['product_slug'] ?? '')
                    );
                }

                // Dispatch Activity Notification to Admin Notifications Center (Review tab)
                try {
                    $reviewerName = !empty($review['customer_name']) ? $review['customer_name'] : (!empty($review['user_name']) ? $review['user_name'] : 'Customer');
                    $productName = (string) ($review['product_name'] ?? 'Product');
                    $this->notifRepo->createNotification(
                        null,
                        'review',
                        'Review Approved',
                        "Review approved for {$reviewerName} on '{$productName}'.",
                        "/admin/reviews?status=approved"
                    );
                } catch (\Throwable $e) {
                    // Non-blocking
                }
            }

            if ($request->isAjax()) {
                return Response::json([
                    'success' => true,
                    'message' => "Review #{$reviewId} status updated to " . ucfirst($status) . ".",
                    'status' => $status
                ]);
            }

            Session::flash('success', "Review #{$reviewId} status updated to " . ucfirst($status) . ".");
        } else {
            if ($request->isAjax()) {
                return Response::json(['success' => false, 'message' => 'Failed to update review status.'], 500);
            }
            Session::flash('error', "Failed to update review #{$reviewId} status.");
        }

        return $this->redirect('/admin/reviews');
    }

    /**
     * Approve a customer review (PRD Section 93).
     */
    public function approve(Request $request, int|string|null $id = null): Response
    {
        $reviewId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $review = $this->reviewRepo->findReviewForAdmin($reviewId);

        if (!$review) {
            Session::flash('error', "Review #{$reviewId} could not be found.");
            return $this->redirect('/admin/reviews');
        }

        $success = $this->reviewRepo->approveReviewAdmin($reviewId);

        if ($success) {
            // Dispatch notification to reviewer if registered user
            if (!empty($review['user_id'])) {
                $this->notifRepo->createNotification(
                    (int) $review['user_id'],
                    'system',
                    'Review Published',
                    "Your review for '{$review['product_name']}' has been approved and is now live on our store.",
                    "/product/" . ($review['product_slug'] ?? '')
                );
            }

            // Dispatch Activity Notification to Admin Notifications Center (Review tab)
            try {
                $reviewerName = !empty($review['customer_name']) ? $review['customer_name'] : (!empty($review['user_name']) ? $review['user_name'] : 'Customer');
                $productName = (string) ($review['product_name'] ?? 'Product');
                $this->notifRepo->createNotification(
                    null,
                    'review',
                    'Review Approved',
                    "Review approved for {$reviewerName} on '{$productName}'.",
                    "/admin/reviews?status=approved"
                );
            } catch (\Throwable $e) {
                // Non-blocking
            }

            Session::flash('success', "Review #{$reviewId} for '{$review['product_name']}' has been approved.");
        } else {
            Session::flash('error', "Failed to approve review #{$reviewId}.");
        }

        return $this->redirect('/admin/reviews');
    }

    /**
     * Reject a customer review (PRD Section 93).
     */
    public function reject(Request $request, int|string|null $id = null): Response
    {
        $reviewId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $review = $this->reviewRepo->findReviewForAdmin($reviewId);

        if (!$review) {
            Session::flash('error', "Review #{$reviewId} could not be found.");
            return $this->redirect('/admin/reviews');
        }

        $success = $this->reviewRepo->rejectReviewAdmin($reviewId);

        if ($success) {
            if (!empty($review['user_id'])) {
                $this->notifRepo->createNotification(
                    (int) $review['user_id'],
                    'system',
                    'Review Moderation Update',
                    "Your review for '{$review['product_name']}' was rejected as it did not comply with our review policies.",
                    "/account/reviews"
                );
            }

            Session::flash('info', "Review #{$reviewId} for '{$review['product_name']}' has been rejected.");
        } else {
            Session::flash('error', "Failed to reject review #{$reviewId}.");
        }

        return $this->redirect('/admin/reviews');
    }

    /**
     * Permanently delete a customer review (PRD Section 93).
     */
    public function delete(Request $request, int|string|null $id = null): Response
    {
        $reviewId = (int) ($id !== null ? $id : ($request->param('id') ?? $request->input('id', 0)));
        $review = $this->reviewRepo->findReviewForAdmin($reviewId);

        if (!$review) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => "Review #{$reviewId} could not be found."], 404);
            }
            Session::flash('error', "Review #{$reviewId} could not be found.");
            return $this->redirect('/admin/reviews');
        }

        $success = $this->reviewRepo->deleteReviewAdmin($reviewId);

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $success,
                'message' => $success ? "Review #{$reviewId} has been permanently deleted." : "Failed to delete review #{$reviewId}."
            ], $success ? 200 : 500);
        }

        if ($success) {
            Session::flash('success', "Review #{$reviewId} has been permanently deleted.");
        } else {
            Session::flash('error', "Failed to delete review #{$reviewId}.");
        }

        return $this->redirect('/admin/reviews');
    }

    /**
     * Bulk moderate multiple reviews (approve, reject, delete).
     */
    public function bulk(Request $request): Response
    {
        $action = strtolower(trim((string) $request->input('action', '')));
        $ids = (array) $request->input('review_ids', []);

        if (empty($ids)) {
            Session::flash('error', 'Please select at least one review to perform bulk moderation.');
            return $this->redirect('/admin/reviews');
        }

        if (!in_array($action, ['approve', 'reject', 'delete'], true)) {
            Session::flash('error', 'Invalid bulk moderation action specified.');
            return $this->redirect('/admin/reviews');
        }

        $count = $this->reviewRepo->bulkModerate($ids, $action);

        Session::flash('success', "Successfully {$action}d {$count} selected review(s).");
        return $this->redirect('/admin/reviews');
    }
}
