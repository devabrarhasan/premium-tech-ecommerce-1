<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use App\Services\PaymentService;
use App\Services\ZiniPayService;
use Throwable;

/**
 * PaymentController handles gateway callbacks, cancellation, direct payment initiation, webhook notifications, and failure states.
 * Complies with PRD Sections 60, 61, 63, 115, 116, 146.
 */
class PaymentController extends Controller
{
    private PaymentService $paymentService;
    private PaymentRepository $paymentRepo;
    private OrderRepository $orderRepo;

    public function __construct(
        ?PaymentService $paymentService = null,
        ?PaymentRepository $paymentRepo = null,
        ?OrderRepository $orderRepo = null
    ) {
        $this->paymentRepo = $paymentRepo ?? new PaymentRepository();
        $this->orderRepo = $orderRepo ?? new OrderRepository();
        $this->paymentService = $paymentService ?? new PaymentService($this->paymentRepo, new ZiniPayService(), $this->orderRepo);
    }

    /**
     * Direct payment initiation / retry for an order (GET /payment/zinipay/pay/{orderNumber}).
     */
    public function pay(Request $request, ?string $orderNumber = null): Response
    {
        $orderNumber = trim((string) ($orderNumber ?? $request->input('order_number') ?? Session::get('last_order_number') ?? ''));

        if ($orderNumber === '') {
            Session::flash('error', 'Please provide a valid order number to proceed with payment.');
            return $this->redirect('/shop');
        }

        $order = $this->orderRepo->findByOrderNumber($orderNumber);
        if (!$order) {
            Session::flash('error', 'Order not found for number #' . htmlspecialchars($orderNumber));
            return $this->redirect('/shop');
        }

        // If order is already paid, redirect to success
        $isPaid = is_array($order) ? (($order['payment_status'] ?? '') === 'paid') : ($order instanceof \App\Models\Order && $order->isPaid());
        if ($isPaid) {
            Session::flash('info', 'This order has already been paid and confirmed.');
            return $this->redirect('/order-success/' . urlencode($orderNumber));
        }

        $orderId = (int) (is_array($order) ? ($order['id'] ?? 0) : ($order->id ?? 0));

        // Check if an existing pending payment record has an active payment_url
        $existingPayment = $this->paymentRepo->findByOrderId($orderId);
        if ($existingPayment && $existingPayment->isPending() && !empty($existingPayment->payment_url)) {
            return $this->redirect((string) $existingPayment->payment_url);
        }

        // Generate a fresh payment invoice via PaymentService
        $result = $this->paymentService->initiatePayment($order);

        if (!empty($result['success']) && !empty($result['payment_url'])) {
            Session::set('last_order_number', $orderNumber);
            Session::set('last_invoice_id', $result['invoice_id']);
            return $this->redirect((string) $result['payment_url']);
        }

        Session::flash('error', 'Unable to initialize payment gateway at this time: ' . ($result['error'] ?? 'Please try again.'));
        return $this->redirect('/payment/failed?order_number=' . urlencode($orderNumber));
    }

    /**
     * ZiniPay Gateway Redirect Landing / Callback (GET /payment/zinipay/callback).
     * Where customer lands after completing or attempting payment on the hosted gateway.
     * Actively triggers backend verification and redirects to order confirmation upon success.
     */
    public function callback(Request $request): Response
    {
        $invoiceId = trim((string) ($request->input('invoice_id') ?? $request->input('invoice') ?? Session::get('last_invoice_id') ?? ''));
        $orderNumber = trim((string) ($request->input('order_id') ?? $request->input('order_number') ?? Session::get('last_order_number') ?? ''));
        $gatewayStatus = strtolower(trim((string) ($request->input('status') ?? '')));

        $payment = $invoiceId !== '' ? $this->paymentRepo->findByInvoiceId($invoiceId) : null;
        $order = null;

        if ($payment) {
            $order = $this->orderRepo->findById((int) $payment->order_id);
            if ($order) {
                $orderNumber = (string) (is_array($order) ? ($order['order_number'] ?? '') : ($order->order_number ?? ''));
            }
        } elseif ($orderNumber !== '') {
            $order = $this->orderRepo->findByOrderNumber($orderNumber);
        }

        // Check if order is already marked paid (e.g. via async webhook)
        $isOrderPaid = is_array($order)
            ? in_array($order['payment_status'] ?? '', ['completed', 'paid'], true)
            : ($order instanceof \App\Models\Order && $order->isPaid());

        if ($order && $isOrderPaid) {
            Session::flash('success', 'Your payment was successfully verified and confirmed!');
            return $this->redirect('/order-success/' . urlencode($orderNumber));
        }

        // If gateway explicitly reported cancellation
        if ($gatewayStatus === 'cancelled' || $gatewayStatus === 'canceled') {
            if ($payment && $payment->isPending()) {
                $this->paymentRepo->updateStatus((int) $payment->id, 'cancelled');
            }
            return $this->redirect('/payment/zinipay/cancel?order_number=' . urlencode($orderNumber));
        }

        // Active Backend Verification (PRD Section 60: Backend verifies invoice)
        if ($invoiceId !== '' && (!$payment || !$payment->isCancelled())) {
            $verifyResult = $this->paymentService->verifyAndFulfillPayment($invoiceId);

            if (!empty($verifyResult['success'])) {
                Session::flash('success', 'Your payment was successfully verified and confirmed!');
                $resolvedOrderNum = !empty($verifyResult['order_number']) ? $verifyResult['order_number'] : $orderNumber;
                return $this->redirect('/order-success/' . urlencode($resolvedOrderNum));
            }

            if (!empty($verifyResult['status']) && $verifyResult['status'] === 'failed') {
                return $this->redirect('/payment/failed?order_number=' . urlencode($orderNumber));
            }
        }

        // Render callback landing view if still awaiting async confirmation
        return $this->view('customer/payment/callback', [
            'pageTitle' => 'Verifying Payment — ' . config('app.name', 'TechStore'),
            'invoiceId' => $invoiceId,
            'orderNumber' => $orderNumber,
            'order' => $order,
            'payment' => $payment,
            'gatewayStatus' => $gatewayStatus ?: 'processing',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Payment Verification', 'url' => null],
            ],
        ]);
    }

    /**
     * ZiniPay Webhook Notification Endpoint (POST /api/payment/zinipay/webhook).
     * Machine-to-machine asynchronous verification and atomic order fulfillment (PRD Section 60 & 61).
     */
    public function webhook(Request $request): Response
    {
        $signature = (string) (
            $request->header('x-zinipay-signature')
            ?? $request->header('X-ZiniPay-Signature')
            ?? $request->header('x_zinipay_signature')
            ?? $request->input('signature')
            ?? ''
        );

        $payload = $request->json() ?: $request->all();
        $rawBody = (string) file_get_contents('php://input');

        // Fallback for simulated CLI test environments where php://input is empty
        if ($rawBody === '' && !empty($payload)) {
            $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $result = $this->paymentService->handleWebhook($payload, $signature, $rawBody);
        $statusCode = (int) ($result['code'] ?? ($result['success'] ? 200 : 400));

        return $this->json($result, $statusCode);
    }

    /**
     * ZiniPay Payment Cancellation Landing (GET /payment/zinipay/cancel[/{orderNumber}]).
     * Rendered if customer clicks cancel on gateway.
     */
    public function cancel(Request $request, ?string $orderNumber = null): Response
    {
        if ($orderNumber === null || trim($orderNumber) === '') {
            $orderNumber = trim((string) ($request->input('order_id') ?? $request->input('order_number') ?? Session::get('last_order_number') ?? ''));
        }
        $invoiceId = trim((string) ($request->input('invoice_id') ?? $request->input('invoice') ?? Session::get('last_invoice_id') ?? ''));

        $payment = $invoiceId !== '' ? $this->paymentRepo->findByInvoiceId($invoiceId) : null;
        if ($payment && $payment->isPending()) {
            $this->paymentRepo->updateStatus((int) $payment->id, 'cancelled');
        }

        $order = null;
        if ($orderNumber !== '') {
            $order = $this->orderRepo->findByOrderNumber($orderNumber);
        } elseif ($payment) {
            $order = $this->orderRepo->findById((int) $payment->order_id);
            if ($order) {
                $orderNumber = (string) (is_array($order) ? ($order['order_number'] ?? '') : ($order->order_number ?? ''));
            }
        }

        if (!$payment && $order) {
            $payment = $this->paymentRepo->findByOrderId((int) $order['id']);
        }

        return $this->view('customer/payment/cancel', [
            'pageTitle' => 'Payment Cancelled — ' . config('app.name', 'TechStore'),
            'orderNumber' => $orderNumber,
            'order' => $order,
            'payment' => $payment,
            'invoiceId' => $invoiceId,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Payment Cancelled', 'url' => null],
            ],
        ]);
    }

    /**
     * Payment Failed State (PRD Section 63) (GET /payment/failed[/{orderNumber}]).
     */
    public function failed(Request $request, ?string $orderNumber = null): Response
    {
        if ($orderNumber === null || trim($orderNumber) === '') {
            $orderNumber = trim((string) ($request->input('order_number') ?? $request->input('order_id') ?? Session::get('last_order_number') ?? ''));
        }
        $orderNumber = trim($orderNumber);
        $order = $orderNumber !== '' ? $this->orderRepo->findByOrderNumber($orderNumber) : null;

        $payment = null;
        if ($order) {
            $payment = $this->paymentRepo->findByOrderId((int) $order['id']);
        }

        $failureReason = (string) (
            $request->input('reason')
            ?? Session::get('payment_error')
            ?? Session::get('error')
            ?? ''
        );

        if ($failureReason === '' && $order && !empty($order['history'])) {
            foreach (array_reverse($order['history']) as $hist) {
                if (in_array(strtolower((string) $hist['status']), ['failed', 'cancelled'], true) && !empty($hist['notes'])) {
                    $failureReason = (string) $hist['notes'];
                    break;
                }
            }
        }

        return $this->view('customer/payment/failed', [
            'pageTitle' => 'Payment Unsuccessful — ' . config('app.name', 'TechStore'),
            'orderNumber' => $orderNumber,
            'order' => $order,
            'payment' => $payment,
            'failureReason' => $failureReason,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Payment Unsuccessful', 'url' => null],
            ],
        ]);
    }
}
