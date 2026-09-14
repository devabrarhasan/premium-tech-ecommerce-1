<?php

declare(strict_types=1);

/**
 * Test Suite: Phase 10 — Step 34: Admin Reviews Moderation
 * Verification of PRD Section 93 (Review Admin) and Worklog Page 21 (Step 34 — Admin Reviews).
 */

require_once __DIR__ . '/../app/Helpers/Env.php';
require_once __DIR__ . '/../app/Helpers/Config.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

\App\Helpers\Env::load(ROOT_PATH . '/.env');
\App\Core\Session::start();

$router = \App\Core\Router::getInstance();
require ROOT_PATH . '/routes/web.php';

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use App\Core\Security\Hash;
use App\Core\Session;
use App\Repositories\NotificationRepository;
use App\Repositories\ProductRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\UserRepository;

$db = Database::getConnection();

$testsPassed = 0;
$testsFailed = 0;

function assertCondition(bool $condition, string $description): void
{
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "  [PASS] {$description}\n";
        $testsPassed++;
    } else {
        echo "  [FAIL] {$description}\n";
        $testsFailed++;
    }
}

function makeTestRequest(string $method, string $uri, array $params = [], array $headers = []): Request
{
    $parsed = parse_url($uri);
    $path = $parsed['path'] ?? '/';
    $urlQuery = [];
    if (!empty($parsed['query'])) {
        parse_str($parsed['query'], $urlQuery);
    }

    $get = $method === 'GET' ? array_merge($urlQuery, $params) : $urlQuery;
    $post = $method === 'POST' ? $params : [];

    $serverVars = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_HOST' => 'localhost',
        'REMOTE_ADDR' => '127.0.0.1',
    ];

    foreach ($headers as $k => $v) {
        $serverVars['HTTP_' . strtoupper(str_replace('-', '_', $k))] = $v;
    }

    return new Request($get, $post, [], $serverVars, []);
}

echo "======================================================\n";
echo " STEP 34 VERIFICATION: ADMIN REVIEWS MODERATION        \n";
echo "======================================================\n\n";

$reviewRepo = new ReviewRepository($db);
$userRepo = new UserRepository($db);
$notifRepo = new NotificationRepository($db);

// --------------------------------------------------------------------------
// TEST 1: Authentication & Access Protection (PRD Section 93)
// --------------------------------------------------------------------------
echo "--- Group 1: Authentication & Protection (PRD Section 93) ---\n";
Session::destroy();
Session::start();

$unauthReq = makeTestRequest('GET', '/admin/reviews');
$unauthRes = $router->dispatch($unauthReq);
assertCondition(
    $unauthRes->getStatusCode() === 302 && $unauthRes->getHeader('Location') === '/admin/login',
    'Unauthenticated GET /admin/reviews redirects to /admin/login'
);
assertCondition(
    Session::get('admin_intended_url') === '/admin/reviews',
    'Admin intended URL saved in session'
);

// Customer session cannot access admin reviews
Session::destroy();
Session::start();
Session::set('user_id', 9999);
Session::set('user_role', 'customer');

$custReq = makeTestRequest('GET', '/admin/reviews');
$custRes = $router->dispatch($custReq);
assertCondition(
    $custRes->getStatusCode() === 302 && $custRes->getHeader('Location') === '/admin/login',
    'Customer session denied access to /admin/reviews (redirects to /admin/login)'
);

// --------------------------------------------------------------------------
// SETUP ADMIN SESSION & FIXTURES
// --------------------------------------------------------------------------
$adminUser = $db->query("SELECT * FROM `admins` LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$adminUser) {
    $db->exec("
        INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`, `created_at`)
        VALUES ('Super Admin', 'admin@techstore.test', '" . Hash::make('AdminSecret123!') . "', 'superadmin', 'active', NOW())
    ");
    $adminUser = $db->query("SELECT * FROM `admins` LIMIT 1")->fetch(PDO::FETCH_ASSOC);
}
$adminId = (int) $adminUser['id'];
$adminName = (string) $adminUser['name'];

$loginAsAdmin = function () use ($adminId, $adminName, $adminUser) {
    Session::destroy();
    Session::start();
    Session::set('admin_id', $adminId);
    Session::set('admin_name', $adminName);
    Session::set('admin_role', $adminUser['role'] ?? 'superadmin');
    Session::set('csrf_token', Csrf::token());
};

// Create Test Customer for Reviews
$custEmail = 'reviewer_' . uniqid() . '@example.com';
$custName = 'Nafis Chowdhury ' . mt_rand(100, 999);

$custId = (int) $userRepo->create([
    'name' => $custName,
    'email' => $custEmail,
    'password' => Hash::make('Pass12345!'),
    'phone' => '01911998877',
    'status' => 'active',
]);

// Fetch test product
$prod = $db->query("SELECT id, name, sku, price, rating, reviews_count FROM `products` WHERE `status` = 'published' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$prodId = (int) $prod['id'];
$prodName = (string) $prod['name'];

// Seed Review 1: Status = pending, 5-Star
$titlePending = 'Pending Review ' . uniqid();
$commentPending = 'This is a pending review waiting for admin moderation.';
$db->prepare("
    INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`, `created_at`)
    VALUES (:pid, :uid, :name, 5, :title, :comment, 1, 'pending', NOW())
")->execute([
    'pid' => $prodId,
    'uid' => $custId,
    'name' => $custName,
    'title' => $titlePending,
    'comment' => $commentPending,
]);
$revPendingId = (int) $db->lastInsertId();

// Seed Review 2: Status = approved, 4-Star
$titleApproved = 'Approved Review ' . uniqid();
$commentApproved = 'This is an approved review already active on the store.';
$db->prepare("
    INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`, `created_at`)
    VALUES (:pid, :uid, :name, 4, :title, :comment, 1, 'approved', NOW())
")->execute([
    'pid' => $prodId,
    'uid' => $custId,
    'name' => $custName,
    'title' => $titleApproved,
    'comment' => $commentApproved,
]);
$revApprovedId = (int) $db->lastInsertId();

// Seed Review 3: Status = rejected, 1-Star
$titleRejected = 'Rejected Review ' . uniqid();
$commentRejected = 'Spam or irrelevant comment rejected by moderation policy.';
$db->prepare("
    INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`, `created_at`)
    VALUES (:pid, :uid, :name, 1, :title, :comment, 0, 'rejected', NOW())
")->execute([
    'pid' => $prodId,
    'uid' => $custId,
    'name' => $custName,
    'title' => $titleRejected,
    'comment' => $commentRejected,
]);
$revRejectedId = (int) $db->lastInsertId();

// Recalculate product rating to align with fixture state
$reviewRepo->recalculateProductRating($prodId);

// --------------------------------------------------------------------------
// TEST 2: Admin Reviews Listing View & KPIs (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 2: Admin Reviews Listing & KPIs (PRD Section 93) ---\n";
$loginAsAdmin();

$indexReq = makeTestRequest('GET', '/admin/reviews');
$indexRes = $router->dispatch($indexReq);

assertCondition($indexRes->getStatusCode() === 200, 'Authenticated GET /admin/reviews returns HTTP 200');
assertCondition(
    str_contains($indexRes->getContent(), 'Reviews Moderation'),
    'Reviews listing contains main page heading "Reviews Moderation"'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Total Reviews'),
    'Reviews listing renders Total Reviews KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Pending Moderation'),
    'Reviews listing renders Pending Moderation KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Approved Reviews'),
    'Reviews listing renders Approved Reviews KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), 'Average Store Rating'),
    'Reviews listing renders Average Store Rating KPI card'
);
assertCondition(
    str_contains($indexRes->getContent(), $custName),
    'Customer reviewer name rendered in reviews table'
);
assertCondition(
    str_contains($indexRes->getContent(), $titlePending),
    'Pending review title rendered in reviews table'
);

// --------------------------------------------------------------------------
// TEST 3: Status Tabs & Rating Filters (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 3: Status Tabs & Rating Filters (PRD Section 93) ---\n";

// Filter: status=pending
$filterPendingReq = makeTestRequest('GET', '/admin/reviews', ['status' => 'pending']);
$filterPendingRes = $router->dispatch($filterPendingReq);
assertCondition(
    str_contains($filterPendingRes->getContent(), $titlePending) && !str_contains($filterPendingRes->getContent(), $titleApproved),
    'Tab status=pending includes Pending Review and excludes Approved Review'
);

// Filter: status=approved
$filterApprovedReq = makeTestRequest('GET', '/admin/reviews', ['status' => 'approved']);
$filterApprovedRes = $router->dispatch($filterApprovedReq);
assertCondition(
    str_contains($filterApprovedRes->getContent(), $titleApproved) && !str_contains($filterApprovedRes->getContent(), $titlePending),
    'Tab status=approved includes Approved Review and excludes Pending Review'
);

// Filter: status=rejected
$filterRejectedReq = makeTestRequest('GET', '/admin/reviews', ['status' => 'rejected']);
$filterRejectedRes = $router->dispatch($filterRejectedReq);
assertCondition(
    str_contains($filterRejectedRes->getContent(), $titleRejected) && !str_contains($filterRejectedRes->getContent(), $titleApproved),
    'Tab status=rejected includes Rejected Review and excludes Approved Review'
);

// Filter: rating=5
$filterRatingReq = makeTestRequest('GET', '/admin/reviews', ['rating' => '5']);
$filterRatingRes = $router->dispatch($filterRatingReq);
assertCondition(
    str_contains($filterRatingRes->getContent(), $titlePending) && !str_contains($filterRatingRes->getContent(), $titleRejected),
    'Filter rating=5 includes 5-star review and excludes 1-star review'
);

// Search by review text
$searchReq = makeTestRequest('GET', '/admin/reviews', ['search' => $titlePending]);
$searchRes = $router->dispatch($searchReq);
assertCondition(
    str_contains($searchRes->getContent(), $titlePending) && !str_contains($searchRes->getContent(), $titleApproved),
    'Search by review headline isolates matching review'
);

// --------------------------------------------------------------------------
// TEST 4: Review Approval Moderation Flow (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 4: Review Approval Flow (PRD Section 93) ---\n";
$loginAsAdmin();

// Initial product metrics before approving $revPendingId (which is 5-star)
$prodStmt = $db->prepare("SELECT rating, reviews_count FROM `products` WHERE `id` = :id");
$prodStmt->execute(['id' => $prodId]);
$prodMetricsBefore = $prodStmt->fetch(PDO::FETCH_ASSOC);
$reviewsCountBefore = (int) $prodMetricsBefore['reviews_count'];

// Admin approves the pending review
$approveReq = makeTestRequest('POST', "/admin/reviews/{$revPendingId}/approve", [
    'csrf_token' => Csrf::token(),
]);
$approveRes = $router->dispatch($approveReq);
assertCondition($approveRes->getStatusCode() === 302, 'POST approve review redirects with 302');

// Verify review status in database
$revCheck = $db->prepare("SELECT status FROM `reviews` WHERE `id` = :id");
$revCheck->execute(['id' => $revPendingId]);
assertCondition($revCheck->fetchColumn() === 'approved', 'Review status updated to "approved" in database');

// Verify product reviews_count incremented
$prodStmt->execute(['id' => $prodId]);
$prodMetricsAfter = $prodStmt->fetch(PDO::FETCH_ASSOC);
$reviewsCountAfter = (int) $prodMetricsAfter['reviews_count'];
assertCondition(
    $reviewsCountAfter === $reviewsCountBefore + 1,
    "Product reviews_count incremented from {$reviewsCountBefore} to {$reviewsCountAfter}"
);

// Verify customer received notification of review approval
$notifStmt = $db->prepare("
    SELECT * FROM `notifications`
    WHERE `user_id` = :uid AND `title` = 'Review Published'
    ORDER BY id DESC LIMIT 1
");
$notifStmt->execute(['uid' => $custId]);
$notifRow = $notifStmt->fetch(PDO::FETCH_ASSOC);
assertCondition(!empty($notifRow), 'Customer received automated "Review Published" notification');

// --------------------------------------------------------------------------
// TEST 5: Review Rejection Moderation Flow (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 5: Review Rejection Flow (PRD Section 93) ---\n";
$loginAsAdmin();

// Admin rejects the previously approved review
$rejectReq = makeTestRequest('POST', "/admin/reviews/{$revPendingId}/reject", [
    'csrf_token' => Csrf::token(),
]);
$rejectRes = $router->dispatch($rejectReq);
assertCondition($rejectRes->getStatusCode() === 302, 'POST reject review redirects with 302');

// Verify review status in database
$revCheck->execute(['id' => $revPendingId]);
assertCondition($revCheck->fetchColumn() === 'rejected', 'Review status updated to "rejected" in database');

// Verify product reviews_count decreased back
$prodStmt->execute(['id' => $prodId]);
$prodMetricsAfterReject = $prodStmt->fetch(PDO::FETCH_ASSOC);
$reviewsCountAfterReject = (int) $prodMetricsAfterReject['reviews_count'];
assertCondition(
    $reviewsCountAfterReject === $reviewsCountBefore,
    "Product reviews_count adjusted down to {$reviewsCountAfterReject} after rejection"
);

// Verify customer received notification of review rejection
$notifStmt2 = $db->prepare("
    SELECT * FROM `notifications`
    WHERE `user_id` = :uid AND `title` = 'Review Moderation Update'
    ORDER BY id DESC LIMIT 1
");
$notifStmt2->execute(['uid' => $custId]);
$notifRow2 = $notifStmt2->fetch(PDO::FETCH_ASSOC);
assertCondition(!empty($notifRow2), 'Customer received automated "Review Moderation Update" notification');

// --------------------------------------------------------------------------
// TEST 6: Review Deletion Moderation Flow (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 6: Review Deletion Flow (PRD Section 93) ---\n";
$loginAsAdmin();

// First re-approve so we can test that deleting an approved review recalculates ratings
$reviewRepo->approveReviewAdmin($revPendingId);
$prodStmt->execute(['id' => $prodId]);
$cntBeforeDelete = (int) ($prodStmt->fetch(PDO::FETCH_ASSOC)['reviews_count'] ?? 0);

// Admin deletes the review
$deleteReq = makeTestRequest('POST', "/admin/reviews/{$revPendingId}/delete", [
    'csrf_token' => Csrf::token(),
]);
$deleteRes = $router->dispatch($deleteReq);
assertCondition($deleteRes->getStatusCode() === 302, 'POST delete review redirects with 302');

// Verify review deleted from DB
$revCheck->execute(['id' => $revPendingId]);
assertCondition($revCheck->fetchColumn() === false, 'Review record successfully deleted from database');

// Verify product reviews_count adjusted after deletion
$prodStmt->execute(['id' => $prodId]);
$cntAfterDelete = (int) ($prodStmt->fetch(PDO::FETCH_ASSOC)['reviews_count'] ?? 0);
assertCondition(
    $cntAfterDelete === $cntBeforeDelete - 1,
    "Product reviews_count decremented from {$cntBeforeDelete} to {$cntAfterDelete} after deletion"
);

// --------------------------------------------------------------------------
// TEST 7: Bulk Moderation Actions (PRD Section 93)
// --------------------------------------------------------------------------
echo "\n--- Group 7: Bulk Moderation Actions ---\n";
$loginAsAdmin();

// Create 2 new pending reviews for bulk test
$db->prepare("
    INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `status`, `created_at`)
    VALUES (:pid, :uid, :name, 5, 'Bulk Item 1', 'Testing bulk approve', 'pending', NOW())
")->execute(['pid' => $prodId, 'uid' => $custId, 'name' => $custName]);
$bulkId1 = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO `reviews` (`product_id`, `user_id`, `customer_name`, `rating`, `title`, `comment`, `status`, `created_at`)
    VALUES (:pid, :uid, :name, 4, 'Bulk Item 2', 'Testing bulk approve', 'pending', NOW())
")->execute(['pid' => $prodId, 'uid' => $custId, 'name' => $custName]);
$bulkId2 = (int) $db->lastInsertId();

// 1. Bulk Approve
$bulkApproveReq = makeTestRequest('POST', '/admin/reviews/bulk', [
    'csrf_token' => Csrf::token(),
    'action' => 'approve',
    'review_ids' => [$bulkId1, $bulkId2],
]);
$bulkApproveRes = $router->dispatch($bulkApproveReq);
assertCondition($bulkApproveRes->getStatusCode() === 302, 'Bulk approve request redirects with 302');

$revCheck->execute(['id' => $bulkId1]);
$st1 = $revCheck->fetchColumn();
$revCheck->execute(['id' => $bulkId2]);
$st2 = $revCheck->fetchColumn();
assertCondition(
    $st1 === 'approved' && $st2 === 'approved',
    'Both reviews updated to "approved" via bulk action'
);

// 2. Bulk Reject
$bulkRejectReq = makeTestRequest('POST', '/admin/reviews/bulk', [
    'csrf_token' => Csrf::token(),
    'action' => 'reject',
    'review_ids' => [$bulkId1, $bulkId2],
]);
$bulkRejectRes = $router->dispatch($bulkRejectReq);
assertCondition($bulkRejectRes->getStatusCode() === 302, 'Bulk reject request redirects with 302');

$revCheck->execute(['id' => $bulkId1]);
$st1 = $revCheck->fetchColumn();
$revCheck->execute(['id' => $bulkId2]);
$st2 = $revCheck->fetchColumn();
assertCondition(
    $st1 === 'rejected' && $st2 === 'rejected',
    'Both reviews updated to "rejected" via bulk action'
);

// 3. Bulk Delete
$bulkDeleteReq = makeTestRequest('POST', '/admin/reviews/bulk', [
    'csrf_token' => Csrf::token(),
    'action' => 'delete',
    'review_ids' => [$bulkId1, $bulkId2],
]);
$bulkDeleteRes = $router->dispatch($bulkDeleteReq);
assertCondition($bulkDeleteRes->getStatusCode() === 302, 'Bulk delete request redirects with 302');

$revCheck->execute(['id' => $bulkId1]);
$del1 = $revCheck->fetchColumn();
$revCheck->execute(['id' => $bulkId2]);
$del2 = $revCheck->fetchColumn();
assertCondition(
    $del1 === false && $del2 === false,
    'Both reviews permanently removed from database via bulk delete'
);

// --------------------------------------------------------------------------
// TEST 8: Commercial Scope Constraint Check
// --------------------------------------------------------------------------
echo "\n--- Group 8: Commercial Scope Constraint ---\n";
$stmt = $db->query("SELECT COUNT(*) as active_cnt FROM `products` WHERE `status` = 'published'");
$activeCount = (int) $stmt->fetch(PDO::FETCH_ASSOC)['active_cnt'];
assertCondition(
    $activeCount <= 50,
    "Strict 50 active products cap verified: currently {$activeCount} published products in database"
);

// --------------------------------------------------------------------------
// CLEANUP TEST FIXTURES
// --------------------------------------------------------------------------
$db->prepare("DELETE FROM `notifications` WHERE `user_id` = :uid")->execute(['uid' => $custId]);
$db->prepare("DELETE FROM `reviews` WHERE `id` IN (?, ?, ?)")->execute([$revPendingId, $revApprovedId, $revRejectedId]);
$db->prepare("DELETE FROM `users` WHERE `id` = :uid")->execute(['uid' => $custId]);
$reviewRepo->recalculateProductRating($prodId);

echo "\n======================================================\n";
echo " STEP 34 TEST RESULTS: {$testsPassed} PASSED, {$testsFailed} FAILED\n";
echo "======================================================\n";

if ($testsFailed > 0) {
    exit(1);
}
exit(0);
