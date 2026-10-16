<?php

declare(strict_types=1);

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

use App\Core\Database;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Repositories\OrderRepository;
use App\Repositories\ReviewRepository;
use App\Repositories\ProductRepository;

echo "======================================================\n";
echo " END-TO-END VERIFICATION: ORDERS, RETURNS, REFUNDS & REVIEWS\n";
echo "======================================================\n\n";

$db = Database::getConnection();
$orderRepo = new OrderRepository();
$reviewRepo = new ReviewRepository();
$productRepo = new ProductRepository();

function assertCheck(bool $condition, string $label): void {
    if ($condition) {
        echo "  [PASS] {$label}\n";
    } else {
        echo "  [FAIL] {$label}\n";
        throw new \RuntimeException("Assertion failed: {$label}");
    }
}

// 1. SETUP TEST USER & PRODUCT
echo "--- 1. Setting up Test Fixtures ---\n";
$userStmt = $db->query("SELECT id, name, email FROM users WHERE status = 'active' LIMIT 1");
$testUser = $userStmt->fetch(PDO::FETCH_ASSOC);
if (!$testUser) {
    $db->prepare("INSERT INTO users (name, email, password, phone, status, created_at) VALUES ('Test Customer', :email, 'password', '01700000000', 'active', NOW())")
       ->execute(['email' => 'testcust_' . uniqid() . '@example.com']);
    $userId = (int) $db->lastInsertId();
    $testUser = ['id' => $userId, 'name' => 'Test Customer', 'email' => 'testcustomer@example.com'];
} else {
    $userId = (int) $testUser['id'];
}
assertCheck($userId > 0, "Test customer found/created (ID: {$userId})");

$prodStmt = $db->query("SELECT id, name, price, stock FROM products WHERE status = 'published' LIMIT 1");
$testProd = $prodStmt->fetch(PDO::FETCH_ASSOC);
if (!$testProd) {
    $prodStmt = $db->query("SELECT id, name, price, stock FROM products LIMIT 1");
    $testProd = $prodStmt->fetch(PDO::FETCH_ASSOC);
}
$prodId = (int) $testProd['id'];
$prodPrice = (float) $testProd['price'];
assertCheck($prodId > 0, "Test product found (ID: {$prodId}, Name: {$testProd['name']})");

// =========================================================================
// 2. COD RETURNED BEFORE DELIVERY (delivered_at IS NULL)
// =========================================================================
echo "\n--- 2. COD Return Before Delivery (delivered_at IS NULL) ---\n";
$orderNum1 = 'ORD-COD-EARLY-' . time();
$db->prepare("
    INSERT INTO orders (order_number, user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at, updated_at)
    VALUES (:num, :uid, :total, 'cod', 'pending', 'shipped', '123 Test Street, Dhaka', NOW(), NOW())
")->execute([
    'num' => $orderNum1,
    'uid' => $userId,
    'total' => $prodPrice,
]);
$order1Id = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO order_items (order_id, product_id, product_name, sku, price, quantity, subtotal)
    VALUES (:oid, :pid, :pname, 'TEST-SKU', :price, 1, :subtotal)
")->execute([
    'oid' => $order1Id,
    'pid' => $prodId,
    'pname' => $testProd['name'],
    'price' => $prodPrice,
    'subtotal' => $prodPrice,
]);

// Admin updates shipped order to returned because customer returned on arrival before accepting/paying
$orderRepo->updateOrderAdmin($order1Id, [
    'order_status' => 'returned',
]);

$ord1 = $orderRepo->find($order1Id);
assertCheck($ord1->order_status === 'returned', "Order 1 updated to returned");
assertCheck($ord1->delivered_at === null, "Order 1 delivered_at is NULL (returned on arrival)");
$eligibleForRefund1 = $orderRepo->isEligibleForRefund($ord1);
assertCheck($eligibleForRefund1 === false, "Order 1 (COD returned before delivery) is NOT eligible for refund");

// Customer returns portal check
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInRefundable = false;
foreach ($portalData['refundableItems'] as $item) {
    if ((int)$item['id'] === $order1Id) {
        $foundInRefundable = true;
    }
}
assertCheck(!$foundInRefundable, "Order 1 does NOT appear in Refundable products tab");

// =========================================================================
// 3. COD DELIVERED & RETURNED WITHIN 7 DAYS (delivered_at IS NOT NULL)
// =========================================================================
echo "\n--- 3. COD Delivered & Returned Within 7 Days ---\n";
$orderNum2 = 'ORD-COD-DELIV-' . time();
$db->prepare("
    INSERT INTO orders (order_number, user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at, updated_at)
    VALUES (:num, :uid, :total, 'cod', 'pending', 'shipped', '456 Test Avenue, Chittagong', NOW(), NOW())
")->execute([
    'num' => $orderNum2,
    'uid' => $userId,
    'total' => $prodPrice,
]);
$order2Id = (int) $db->lastInsertId();

$db->prepare("
    INSERT INTO order_items (order_id, product_id, product_name, sku, price, quantity, subtotal)
    VALUES (:oid, :pid, :pname, 'TEST-SKU-2', :price, 1, :subtotal)
")->execute([
    'oid' => $order2Id,
    'pid' => $prodId,
    'pname' => $testProd['name'],
    'price' => $prodPrice,
    'subtotal' => $prodPrice,
]);

// Admin delivers the order: payment is received, delivered_at is recorded
$orderRepo->updateOrderAdmin($order2Id, [
    'order_status' => 'delivered',
]);

$ord2 = $orderRepo->find($order2Id);
assertCheck($ord2->order_status === 'delivered', "Order 2 updated to delivered");
assertCheck($ord2->delivered_at !== null, "Order 2 delivered_at is populated");
assertCheck($ord2->payment_status === 'completed', "Order 2 COD payment auto-completed upon delivery");

// Check if in Returnable items tab
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInReturnable = false;
foreach ($portalData['returnableItems'] as $item) {
    if ((int)$item['id'] === $order2Id) {
        $foundInReturnable = true;
    }
}
assertCheck($foundInReturnable, "Order 2 appears in Returnable Products tab (7-day window)");

// Customer requests return with reason
$reqReturnRes = $orderRepo->requestCustomerReturn($order2Id, $userId, "Defective display screen on arrival");
assertCheck($reqReturnRes['success'] === true, "Customer submitted return request successfully");

$ord2AfterReturnReq = $orderRepo->find($order2Id);
assertCheck((int)$ord2AfterReturnReq->return_requested === 1, "Order 2 has return_requested = 1");
assertCheck($ord2AfterReturnReq->return_reason === "Defective display screen on arrival", "Order 2 stores return reason");

// Check moves to Active Return Requests tab
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInActiveReturns = false;
foreach ($portalData['activeReturnRequests'] as $item) {
    if ((int)$item['id'] === $order2Id) {
        $foundInActiveReturns = true;
    }
}
assertCheck($foundInActiveReturns, "Order 2 moved to Active Return Requests tab");

// Admin receives returned package and sets status to 'returned'
$orderRepo->updateOrderAdmin($order2Id, [
    'order_status' => 'returned',
]);

$ord2Returned = $orderRepo->find($order2Id);
assertCheck($ord2Returned->order_status === 'returned', "Order 2 status updated to returned by Admin");
$eligibleForRefund2 = $orderRepo->isEligibleForRefund($ord2Returned);
assertCheck($eligibleForRefund2 === true, "Order 2 (COD delivered then returned) is ELIGIBLE for refund");

// Check order appears in Refundable products tab
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInRefundable2 = false;
foreach ($portalData['refundableItems'] as $item) {
    if ((int)$item['id'] === $order2Id) {
        $foundInRefundable2 = true;
    }
}
assertCheck($foundInRefundable2, "Order 2 appears in Refundable products tab");

// Customer applies for refund
$reqRefundRes = $orderRepo->requestCustomerRefund($order2Id, $userId);
assertCheck($reqRefundRes['success'] === true, "Customer requested refund successfully");

$ord2AfterRefundReq = $orderRepo->find($order2Id);
assertCheck((int)$ord2AfterRefundReq->refund_requested === 1, "Order 2 has refund_requested = 1");

// Check order moves to Active refund requests tab
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInActiveRefunds = false;
foreach ($portalData['activeRefundRequests'] as $item) {
    if ((int)$item['id'] === $order2Id) {
        $foundInActiveRefunds = true;
    }
}
assertCheck($foundInActiveRefunds, "Order 2 moved to Active refund requests tab");

// Admin saves refund proof and sets status to refunded
$saveProofRes = $orderRepo->saveRefundProof($order2Id, 'TXN-BKASH-998877', $prodPrice, date('Y-m-d'), null);
assertCheck($saveProofRes === true, "Admin saved refund proof record");

$orderRepo->updateOrderAdmin($order2Id, [
    'order_status' => 'refunded',
]);

$ord2Refunded = $orderRepo->find($order2Id);
assertCheck($ord2Refunded->order_status === 'refunded', "Order 2 updated to refunded status");
assertCheck($ord2Refunded->payment_status === 'refunded', "Order 2 payment status updated to refunded");

// Check order moves to Refunded products tab
$portalData = $orderRepo->getReturnsAndRefundsData($userId);
$foundInRefundedTab = false;
foreach ($portalData['refundedItems'] as $item) {
    if ((int)$item['id'] === $order2Id) {
        $foundInRefundedTab = true;
    }
}
assertCheck($foundInRefundedTab, "Order 2 moved to Refunded Products tab");

// Verify refund proof data retrieval
$proofData = $orderRepo->getRefundProof($order2Id);
assertCheck(!empty($proofData), "Refund proof found in database");
assertCheck($proofData['transaction_id'] === 'TXN-BKASH-998877', "Proof transaction ID matches TXN-BKASH-998877");
assertCheck((float)$proofData['amount'] === (float)$prodPrice, "Proof refund amount matches");

// =========================================================================
// 4. ONLINE PAYMENT (Zinipay) RETURN & REFUND
// =========================================================================
echo "\n--- 4. Online Payment (Zinipay) Return & Refund ---\n";
$orderNum3 = 'ORD-ZINI-' . time();
$db->prepare("
    INSERT INTO orders (order_number, user_id, total_amount, payment_method, payment_status, order_status, shipping_address, created_at, updated_at)
    VALUES (:num, :uid, :total, 'zinipay', 'completed', 'cancelled', '789 Online St, Dhaka', NOW(), NOW())
")->execute([
    'num' => $orderNum3,
    'uid' => $userId,
    'total' => $prodPrice,
]);
$order3Id = (int) $db->lastInsertId();

$ord3 = $orderRepo->find($order3Id);
$eligibleForRefund3 = $orderRepo->isEligibleForRefund($ord3);
assertCheck($eligibleForRefund3 === true, "Cancelled Zinipay paid order is immediately eligible for refund");

// =========================================================================
// 5. REVIEWS SYSTEM: 2 TABS & MULTIPLE REVIEWS
// =========================================================================
echo "\n--- 5. Reviews System (Pending Review, Approved Review, Multiple Submissions) ---\n";

// Order 2 was delivered, so product is eligible for review
$eligibility = $reviewRepo->getReviewEligibility($userId, $prodId);
assertCheck($eligibility['can_review'] === true, "Delivered product is eligible for customer review");

// Submit Review 1 (Pending)
$rev1Id = $reviewRepo->submitReview([
    'product_id' => $prodId,
    'user_id' => $userId,
    'customer_name' => $testUser['name'],
    'rating' => 5,
    'title' => 'First Excellent Review',
    'comment' => 'Product was delivered fast and works great!',
    'is_verified_purchase' => 1,
    'status' => 'pending',
]);
assertCheck($rev1Id > 0, "Review 1 submitted with pending status (ID: {$rev1Id})");

// Customer can submit Review 2 for the same product ("jotobar issa dewa jabe")
$rev2Id = $reviewRepo->submitReview([
    'product_id' => $prodId,
    'user_id' => $userId,
    'customer_name' => $testUser['name'],
    'rating' => 4,
    'title' => 'Follow-up Second Review',
    'comment' => 'Using it for a week now, still great!',
    'is_verified_purchase' => 1,
    'status' => 'pending',
]);
assertCheck($rev2Id > 0, "Review 2 submitted for same product (no duplicate blockage, ID: {$rev2Id})");

// Verify both appear in user's reviews
$userReviews = $reviewRepo->getByUserId($userId);
$userPendingCount = 0;
$userApprovedCount = 0;
foreach ($userReviews as $r) {
    if ($r->status === 'approved') {
        $userApprovedCount++;
    } else {
        $userPendingCount++;
    }
}
assertCheck($userPendingCount >= 2, "Pending Reviews count contains both submitted reviews ({$userPendingCount})");

// Admin approves Review 1
$db->prepare("UPDATE reviews SET status = 'approved' WHERE id = :id")->execute(['id' => $rev1Id]);
$reviewRepo->recalculateProductRating($prodId);

$userReviewsAfterApproval = $reviewRepo->getByUserId($userId);
$newPendingCount = 0;
$newApprovedCount = 0;
foreach ($userReviewsAfterApproval as $r) {
    if ($r->status === 'approved') {
        $newApprovedCount++;
    } else {
        $newPendingCount++;
    }
}
assertCheck($newApprovedCount >= 1, "Review 1 successfully moved to Approved Review tab");
assertCheck($newPendingCount === ($userPendingCount - 1), "Review 1 removed from Pending Review tab");

// Clean up test reviews
$db->prepare("DELETE FROM reviews WHERE id IN (:r1, :r2)")->execute(['r1' => $rev1Id, 'r2' => $rev2Id]);
$reviewRepo->recalculateProductRating($prodId);

// Clean up test orders & items
$db->prepare("DELETE FROM order_items WHERE order_id IN (:o1, :o2, :o3)")->execute(['o1' => $order1Id, 'o2' => $order2Id, 'o3' => $order3Id]);
$db->prepare("DELETE FROM refund_proofs WHERE order_id IN (:o1, :o2, :o3)")->execute(['o1' => $order1Id, 'o2' => $order2Id, 'o3' => $order3Id]);
$db->prepare("DELETE FROM orders WHERE id IN (:o1, :o2, :o3)")->execute(['o1' => $order1Id, 'o2' => $order2Id, 'o3' => $order3Id]);

echo "\n======================================================\n";
echo " ALL E2E VERIFICATION CHECKS PASSED SUCCESSFULLY! \n";
echo "======================================================\n";
