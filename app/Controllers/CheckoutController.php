<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Cart;
use App\Repositories\CartRepository;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\UserRepository;
use App\Services\PaymentService;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    private CartRepository $cartRepo;
    private OrderRepository $orderRepo;
    private UserRepository $userRepo;
    private PaymentService $paymentService;
    private PaymentRepository $paymentRepo;
    private \App\Services\Mail\MailService $mailService;

    public const BANGLADESH_DISTRICTS = [
        'Dhaka', 'Gazipur', 'Narayanganj', 'Tangail', 'Kishoreganj', 'Manikganj', 'Munshiganj', 'Narsingdi',
        'Faridpur', 'Gopalganj', 'Madaripur', 'Rajbari', 'Shariatpur', 'Chattogram', 'Cox\'s Bazar', 'Cumilla',
        'Feni', 'Brahmanbaria', 'Chandpur', 'Noakhali', 'Lakshmipur', 'Khagrachhari', 'Rangamati', 'Bandarban',
        'Sylhet', 'Moulvibazar', 'Habiganj', 'Sunamganj', 'Rajshahi', 'Bogura', 'Joypurhat', 'Naogaon',
        'Natore', 'Chapainawabganj', 'Pabna', 'Sirajganj', 'Khulna', 'Jashore', 'Satkhira', 'Bagerhat',
        'Kushtia', 'Chuadanga', 'Meherpur', 'Jhenaidah', 'Magura', 'Narail', 'Barishal', 'Bhola',
        'Jhalokathi', 'Pirojpur', 'Barguna', 'Patuakhali', 'Rangpur', 'Dinajpur', 'Gaibandha', 'Kurigram',
        'Lalmonirhat', 'Nilphamari', 'Panchagarh', 'Thakurgaon', 'Mymensingh', 'Jamalpur', 'Netrokona', 'Sherpur',
    ];

    public function __construct(
        ?CartRepository $cartRepo = null,
        ?OrderRepository $orderRepo = null,
        ?UserRepository $userRepo = null,
        ?PaymentService $paymentService = null,
        ?PaymentRepository $paymentRepo = null,
        ?\App\Services\Mail\MailService $mailService = null
    ) {
        $this->cartRepo = $cartRepo ?? new CartRepository();
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->userRepo = $userRepo ?? new UserRepository();
        $this->paymentService = $paymentService ?? new PaymentService();
        $this->paymentRepo = $paymentRepo ?? new PaymentRepository();
        $this->mailService = $mailService ?? new \App\Services\Mail\MailService();
    }

    /**
     * Resolve active cart model.
     */
    private function resolveCart(): Cart
    {
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        $userId = $userId !== null ? (int) $userId : null;
        $sessionId = session_id() ?: null;

        return $this->cartRepo->getOrCreateCart($userId, $sessionId);
    }

    /**
     * Display Single-Page Checkout view (PRD Section 58 & Worklog Step 24).
     */
    public function index(Request $request): Response
    {
        $cart = $this->resolveCart();
        $cartDetails = $this->cartRepo->getCartDetails((int) $cart->id);

        if (!empty($cartDetails['is_empty'])) {
            Session::flash('warning', 'Your shopping cart is empty. Please add products before checking out.');
            return $this->redirect('/cart');
        }

        if (!empty($cartDetails['has_stock_issues'])) {
            Session::flash('error', 'Some items in your cart have stock availability issues. Please review your cart.');
            return $this->redirect('/cart');
        }

        // Minimum order threshold enforcement (Commerce Policy)
        $minOrderAmount = (float) (function_exists('setting') ? setting('min_order_amount', 0.00) : 0.00);
        $cartSubtotal = (float) ($cartDetails['subtotal'] ?? 0.00);
        if ($minOrderAmount > 0 && $cartSubtotal < $minOrderAmount) {
            $currencySym = function_exists('setting') ? setting('currency_symbol', '৳') : '৳';
            Session::flash('error', sprintf(
                'Minimum order requirement is %s%s. Your current cart subtotal is %s%s.',
                $currencySym,
                number_format($minOrderAmount, 2),
                $currencySym,
                number_format($cartSubtotal, 2)
            ));
            return $this->redirect('/cart');
        }

        // Customer Prefill Data
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        $prefill = [
            'name' => '',
            'email' => '',
            'phone' => '',
            'address' => '',
            'district' => 'Dhaka',
            'area' => '',
            'customer_notes' => '',
        ];

        if ($userId) {
            $user = $this->userRepo->find((int) $userId);
            if ($user) {
                $prefill['name'] = (string) $user->name;
                $prefill['email'] = (string) $user->email;
                $prefill['phone'] = (string) ($user->phone ?? '');
            }
        }

        $flashOld = Session::getFlash('old_checkout') ?? [];
        if (is_array($flashOld) && !empty($flashOld)) {
            $prefill = array_merge($prefill, $flashOld);
        }

        $selectedDistrict = !empty($prefill['district']) ? (string) $prefill['district'] : 'Dhaka';
        $shipping = $this->orderRepo->calculateShipping((float) $cartDetails['subtotal'], $selectedDistrict);
        $cartDetails['shipping'] = $shipping;
        $cartDetails['total'] = max(0.00, round((float) $cartDetails['subtotal'] - (float) $cartDetails['discount'] + $shipping, 2));
        $estimatedDelivery = $this->orderRepo->getEstimatedDeliveryText($selectedDistrict);

        return $this->view('customer/checkout/index', [
            'pageTitle' => 'Secure Checkout — ' . config('app.name', 'TechStore'),
            'cart' => $cartDetails,
            'districts' => self::BANGLADESH_DISTRICTS,
            'prefill' => $prefill,
            'selectedDistrict' => $selectedDistrict,
            'estimatedDelivery' => $estimatedDelivery,
            'codEnabled' => (function_exists('setting') ? setting('cod_enabled', '1') : '1') === '1',
            'errors' => Session::getFlash('checkout_errors') ?? [],
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Cart', 'url' => '/cart'],
                ['name' => 'Checkout', 'url' => null],
            ],
        ], 'layouts/main');
    }

    /**
     * Recalculate shipping and grand total dynamically via AJAX when delivery district changes.
     */
    public function calculateSummary(Request $request): Response
    {
        $cart = $this->resolveCart();
        $cartDetails = $this->cartRepo->getCartDetails((int) $cart->id);

        if (!empty($cartDetails['is_empty'])) {
            return $this->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 400);
        }

        $district = (string) ($request->input('district') ?? 'Dhaka');
        $subtotal = (float) $cartDetails['subtotal'];
        $discount = (float) $cartDetails['discount'];
        $shipping = $this->orderRepo->calculateShipping($subtotal, $district);
        $estimatedDelivery = $this->orderRepo->getEstimatedDeliveryText($district);
        $total = max(0.00, round($subtotal - $discount + $shipping, 2));

        return $this->json([
            'success' => true,
            'subtotal' => $subtotal,
            'formatted_subtotal' => '৳' . number_format($subtotal, 0),
            'shipping' => $shipping,
            'formatted_shipping' => $shipping > 0 ? '৳' . number_format($shipping, 0) : 'Free',
            'estimated_delivery' => $estimatedDelivery,
            'discount' => $discount,
            'formatted_discount' => $discount > 0 ? '-৳' . number_format($discount, 0) : '৳0',
            'coupon_code' => $cartDetails['coupon_code'],
            'total' => $total,
            'formatted_total' => '৳' . number_format($total, 0),
            'district' => $district,
        ]);
    }

    /**
     * Process checkout submission with strict server-side validation (PRD Section 59).
     */
    public function process(Request $request): Response
    {
        $isAjax = $request->isAjax() || $request->isJson() || str_starts_with($request->uri(), '/api/');
        $cart = $this->resolveCart();
        $cartDetails = $this->cartRepo->getCartDetails((int) $cart->id);

        if (!empty($cartDetails['is_empty'])) {
            if ($isAjax) {
                return $this->json(['success' => false, 'message' => 'Your cart is empty.'], 400);
            }
            Session::flash('warning', 'Your shopping cart is empty.');
            return $this->redirect('/cart');
        }

        // Minimum order threshold enforcement (Commerce Policy)
        $minOrderAmount = (float) (function_exists('setting') ? setting('min_order_amount', 0.00) : 0.00);
        $cartSubtotal = (float) ($cartDetails['subtotal'] ?? 0.00);
        if ($minOrderAmount > 0 && $cartSubtotal < $minOrderAmount) {
            $currencySym = function_exists('setting') ? setting('currency_symbol', '৳') : '৳';
            $msg = sprintf(
                'Minimum order requirement is %s%s. Your current cart subtotal is %s%s.',
                $currencySym,
                number_format($minOrderAmount, 2),
                $currencySym,
                number_format($cartSubtotal, 2)
            );
            if ($isAjax) {
                return $this->json(['success' => false, 'message' => $msg], 422);
            }
            Session::flash('error', $msg);
            return $this->redirect('/cart');
        }

        // 1. Gather Inputs
        $customerName = trim((string) $request->input('customer_name', ''));
        $customerEmail = strtolower(trim((string) $request->input('customer_email', '')));
        $customerPhone = trim((string) $request->input('customer_phone', ''));
        $shippingAddress = trim((string) $request->input('shipping_address', ''));
        $shippingDistrict = trim((string) $request->input('shipping_district', ''));
        $shippingArea = trim((string) $request->input('shipping_area', ''));
        $shippingDivision = trim((string) $request->input('shipping_division', ''));
        $paymentMethod = strtolower(trim((string) $request->input('payment_method', 'zinipay')));
        $customerNotes = trim((string) $request->input('customer_notes', ''));

        // 2. Strict Server-Side Validation (PRD Section 59)
        $errors = [];

        if ($customerName === '') {
            $errors['customer_name'] = 'Full name is required.';
        } elseif (mb_strlen($customerName) < 2) {
            $errors['customer_name'] = 'Full name must be at least 2 characters.';
        } elseif (mb_strlen($customerName) > 100) {
            $errors['customer_name'] = 'Full name cannot exceed 100 characters.';
        }

        if ($customerEmail === '') {
            $errors['customer_email'] = 'Email address is required.';
        } elseif (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = 'Please enter a valid email address.';
        }

        // Bangladeshi Phone Validation: 01XXXXXXXXX or +8801XXXXXXXXX
        $cleanPhone = preg_replace('/[\s\-]/', '', $customerPhone);
        if ($cleanPhone === '') {
            $errors['customer_phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^(?:\+?880|0)1[3-9]\d{8}$/', $cleanPhone)) {
            $errors['customer_phone'] = 'Please enter a valid Bangladeshi phone number (e.g. 017XXXXXXXX).';
        }

        if ($shippingAddress === '') {
            $errors['shipping_address'] = 'Street delivery address is required.';
        } elseif (mb_strlen($shippingAddress) < 5) {
            $errors['shipping_address'] = 'Please provide a complete street delivery address (minimum 5 characters).';
        }

        if ($shippingDistrict === '') {
            $errors['shipping_district'] = 'Please select a delivery district.';
        }

        $codEnabled = (function_exists('setting') ? setting('cod_enabled', '1') : '1') === '1';
        $allowedPaymentMethods = ['zinipay'];
        if ($codEnabled) {
            $allowedPaymentMethods[] = 'cod';
        }

        if (!in_array($paymentMethod, $allowedPaymentMethods, true)) {
            if ($paymentMethod === 'cod') {
                $errors['payment_method'] = 'Cash on Delivery (COD) is currently disabled. Please complete your payment securely via ZiniPay.';
            } else {
                $errors['payment_method'] = 'Please choose a valid payment method.';
            }
        }

        // Return validation errors if any
        if (!empty($errors)) {
            if ($isAjax) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please check the entered information and resolve the highlighted errors.',
                    'errors' => $errors,
                ], 422);
            }

            Session::flash('checkout_errors', $errors);
            Session::flash('old_checkout', [
                'name' => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'address' => $shippingAddress,
                'district' => $shippingDistrict,
                'area' => $shippingArea,
                'customer_notes' => $customerNotes,
            ]);
            Session::flash('error', 'Please resolve the highlighted checkout errors.');
            return $this->redirect('/checkout');
        }

        // 3. Atomically Create Order
        try {
            $userId = Session::get('user_id') ?? Session::get('customer_id');
            $userId = $userId !== null ? (int) $userId : null;

            $result = $this->orderRepo->createOrderFromCart(
                (int) $cart->id,
                [
                    'name' => $customerName,
                    'email' => $customerEmail,
                    'phone' => $cleanPhone,
                    'user_id' => $userId,
                ],
                [
                    'address' => $shippingAddress,
                    'district' => $shippingDistrict,
                    'area' => $shippingArea,
                    'division' => $shippingDivision,
                ],
                $paymentMethod,
                $customerNotes !== '' ? $customerNotes : null
            );

            $orderNumber = $result['order_number'];
            $createdOrder = $result['order'] ?? null;
            Session::set('last_order_number', $orderNumber);
            Session::set('cart_count', 0);

            // Dispatch Order Placed Notifications (PRD Section 103)
            try {
                $orderItems = $this->orderRepo->getOrderItems((int) $result['order_id']);
                $this->mailService->sendOrderPlaced($createdOrder, $orderItems);
                $this->mailService->sendAdminNewOrder($createdOrder, $orderItems);
            } catch (\Throwable $mailErr) {
                // Non-blocking
            }

            // ZiniPay Payment Flow (PRD Section 60 & Worklog Page 16)
            if ($paymentMethod === 'zinipay') {
                $paymentPayload = is_array($createdOrder) ? $createdOrder : ($createdOrder instanceof \App\Models\Order ? $createdOrder->toArray() : [
                    'id' => $result['order_id'],
                    'order_number' => $orderNumber,
                    'total_amount' => 0.0,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'customer_phone' => $cleanPhone,
                ]);

                $paymentResult = $this->paymentService->initiatePayment($paymentPayload);

                if (!empty($paymentResult['success']) && !empty($paymentResult['payment_url'])) {
                    $paymentUrl = (string) $paymentResult['payment_url'];
                    $invoiceId = (string) $paymentResult['invoice_id'];
                    Session::set('last_invoice_id', $invoiceId);

                    if ($isAjax) {
                        return $this->json([
                            'success' => true,
                            'message' => 'Order created. Redirecting to ZiniPay secure gateway...',
                            'order_number' => $orderNumber,
                            'invoice_id' => $invoiceId,
                            'payment_method' => 'zinipay',
                            'redirect' => $paymentUrl,
                        ]);
                    }

                    return $this->redirect($paymentUrl);
                }

                // If invoice creation encountered an issue, inform customer and offer retry
                $errorMsg = $paymentResult['error'] ?? 'Could not initialize online payment.';
                error_log("[CheckoutController::process] ZiniPay initiation error: " . $errorMsg);

                if ($isAjax) {
                    return $this->json([
                        'success' => true,
                        'message' => 'Order created, but online payment initialization failed. You can retry payment.',
                        'order_number' => $orderNumber,
                        'payment_method' => 'zinipay',
                        'redirect' => '/payment/zinipay/pay/' . urlencode($orderNumber),
                    ]);
                }

                Session::flash('warning', 'Order placed, but the payment gateway could not be loaded immediately. Please retry payment.');
                return $this->redirect('/payment/zinipay/pay/' . urlencode($orderNumber));
            }

            // Cash on Delivery Flow
            $redirectUrl = '/order-success/' . urlencode($orderNumber);

            if ($isAjax) {
                return $this->json([
                    'success' => true,
                    'message' => 'Order placed successfully.',
                    'order_number' => $orderNumber,
                    'payment_method' => $paymentMethod,
                    'redirect' => $redirectUrl,
                ]);
            }

            Session::flash('success', 'Your order has been placed successfully!');
            return $this->redirect($redirectUrl);
        } catch (RuntimeException $re) {
            if ($isAjax) {
                return $this->json([
                    'success' => false,
                    'message' => $re->getMessage(),
                ], 400);
            }

            Session::flash('error', $re->getMessage());
            Session::flash('old_checkout', [
                'name' => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'address' => $shippingAddress,
                'district' => $shippingDistrict,
                'area' => $shippingArea,
                'customer_notes' => $customerNotes,
            ]);
            return $this->redirect('/checkout');
        } catch (Throwable $e) {
            error_log("[CheckoutController::process] Unexpected error: " . $e->getMessage());

            if ($isAjax) {
                return $this->json([
                    'success' => false,
                    'message' => 'An unexpected server error occurred while processing your order. Please try again.',
                ], 500);
            }

            Session::flash('error', 'Unable to complete your order at this time. Please try again.');
            return $this->redirect('/checkout');
        }
    }

    /**
     * Display Order Success view (PRD Section 62).
     */
    public function success(Request $request, ?string $orderNumber = null): Response
    {
        if ($orderNumber === null || trim($orderNumber) === '') {
            $orderNumber = (string) ($request->input('order_number') ?? Session::get('last_order_number') ?? '');
        }

        $orderNumber = trim($orderNumber);
        if ($orderNumber === '') {
            return $this->redirect('/shop');
        }

        $order = $this->orderRepo->findByOrderNumber($orderNumber);

        if (!$order) {
            Session::flash('error', 'Order not found or invalid order number.');
            return $this->redirect('/shop');
        }

        $payment = $this->paymentRepo->findByOrderId((int) $order['id']);

        return $this->view('customer/checkout/success', [
            'pageTitle' => 'Order Confirmed — ' . config('app.name', 'TechStore'),
            'order' => $order,
            'payment' => $payment,
            'orderNumber' => $orderNumber,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Order Confirmed', 'url' => null],
            ],
        ], 'layouts/main');
    }
}
