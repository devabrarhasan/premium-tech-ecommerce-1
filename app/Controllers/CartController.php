<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Cart;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;

class CartController extends Controller
{
    private CartRepository $cartRepo;
    private ProductRepository $productRepo;

    public function __construct(
        ?CartRepository $cartRepo = null,
        ?ProductRepository $productRepo = null
    ) {
        $this->cartRepo = $cartRepo ?? new CartRepository();
        $this->productRepo = $productRepo ?? new ProductRepository();
    }

    /**
     * Resolve the active cart model for the current user or guest session.
     */
    private function resolveCart(): Cart
    {
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        $userId = $userId !== null ? (int) $userId : null;
        $sessionId = session_id() ?: null;

        return $this->cartRepo->getOrCreateCart($userId, $sessionId);
    }

    /**
     * Display the Shopping Cart view (PRD Section 55 & 56).
     */
    public function index(Request $request): Response
    {
        $cart = $this->resolveCart();
        $cartDetails = $this->cartRepo->getCartDetails((int) $cart->id);

        // Sync session badge count
        Session::set('cart_count', $cartDetails['items_count']);

        return $this->view('customer/cart/index', [
            'pageTitle' => 'Your Cart - ' . config('app.name', 'TechStore'),
            'cart' => $cartDetails,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Cart', 'url' => null],
            ],
        ], 'layouts/main');
    }

    /**
     * Add product to cart (AJAX & Form POST).
     */
    public function add(Request $request): Response
    {
        $productId = (int) ($request->input('product_id') ?? $request->input('id') ?? 0);
        $quantity = max(1, (int) ($request->input('quantity') ?? 1));
        $variantId = $request->input('variant_id') ? (int) $request->input('variant_id') : null;

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        // Requirement 4: User must be logged in to add to cart
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        if (!$userId) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'require_login' => true,
                    'redirect' => url('/login'),
                    'message' => 'Please sign in to add products to your cart.',
                ], 401);
            }
            Session::flash('info', 'Please sign in to add products to your cart.');
            Session::set('intended_url', $request->header('Referer') ?: url('/cart'));
            return $this->redirect('/login');
        }

        if ($productId <= 0) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'error' => 'invalid_input',
                    'message' => 'Invalid product specified.',
                ], 400);
            }
            Session::flash('error', 'Invalid product specified.');
            return $this->redirect('/cart');
        }

        $cart = $this->resolveCart();
        $result = $this->cartRepo->addItem((int) $cart->id, $productId, $quantity, $variantId);

        if ($result['success']) {
            Session::set('cart_count', $result['items_count']);

            if ($isJson) {
                return $this->json($result);
            }

            Session::flash('success', $result['message']);
            $referer = $request->header('Referer');
            return $this->redirect($referer ?: '/cart');
        }

        if ($isJson) {
            return $this->json($result, 422);
        }

        Session::flash('error', $result['message']);
        $referer = $request->header('Referer');
        return $this->redirect($referer ?: '/cart');
    }

    /**
     * Update quantity of an existing cart item.
     */
    public function update(Request $request, ?string $id = null): Response
    {
        $itemId = (int) ($id ?? $request->input('item_id') ?? $request->input('id') ?? 0);
        $quantity = (int) ($request->input('quantity') ?? 1);

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        if ($itemId <= 0) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'error' => 'invalid_input',
                    'message' => 'Invalid item specified.',
                ], 400);
            }
            Session::flash('error', 'Invalid item specified.');
            return $this->redirect('/cart');
        }

        $cart = $this->resolveCart();
        $result = $this->cartRepo->updateQuantity((int) $cart->id, $itemId, $quantity);

        if ($result['success']) {
            Session::set('cart_count', $result['items_count']);

            if ($isJson) {
                return $this->json($result);
            }

            Session::flash('success', $result['message']);
            return $this->redirect('/cart');
        }

        if ($isJson) {
            return $this->json($result, 422);
        }

        Session::flash('error', $result['message']);
        return $this->redirect('/cart');
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request, ?string $id = null): Response
    {
        $itemId = (int) ($id ?? $request->input('item_id') ?? $request->input('id') ?? 0);
        $productId = (int) ($request->input('product_id') ?? 0);

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        $cart = $this->resolveCart();

        if ($itemId > 0) {
            $this->cartRepo->removeItem((int) $cart->id, $itemId);
        } elseif ($productId > 0) {
            $this->cartRepo->removeByProduct((int) $cart->id, $productId);
        }

        $summary = $this->cartRepo->getCartDetails((int) $cart->id);
        Session::set('cart_count', $summary['items_count']);

        if ($isJson) {
            return $this->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'items_count' => $summary['items_count'],
                'cart_summary' => $summary,
            ]);
        }

        Session::flash('info', 'Item removed from your cart.');
        return $this->redirect('/cart');
    }

    /**
     * Apply coupon code to active cart (PRD Section 57).
     */
    public function applyCoupon(Request $request): Response
    {
        $code = (string) ($request->input('coupon_code') ?? $request->input('code') ?? '');
        $cart = $this->resolveCart();
        $userId = Session::get('user_id') ?? Session::get('customer_id');
        $userId = $userId !== null ? (int) $userId : null;

        $result = $this->cartRepo->applyCoupon((int) $cart->id, $code, $userId);

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        if (!$result['success']) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/cart');
        }

        if ($isJson) {
            return $this->json([
                'success' => true,
                'message' => $result['message'],
                'coupon_code' => $result['coupon_code'] ?? null,
                'discount' => $result['discount'] ?? 0.00,
                'cart_summary' => $result['cart'] ?? $this->cartRepo->getCartDetails((int) $cart->id),
            ]);
        }

        Session::flash('success', $result['message']);
        return $this->redirect('/cart');
    }

    /**
     * Remove applied coupon code from cart.
     */
    public function removeCoupon(Request $request): Response
    {
        $cart = $this->resolveCart();
        $result = $this->cartRepo->removeCoupon((int) $cart->id);

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        if ($isJson) {
            return $this->json([
                'success' => true,
                'message' => $result['message'],
                'cart_summary' => $result['cart'] ?? $this->cartRepo->getCartDetails((int) $cart->id),
            ]);
        }

        Session::flash('info', $result['message']);
        return $this->redirect('/cart');
    }

    /**
     * Clear all items in the cart.
     */
    public function clear(Request $request): Response
    {
        $cart = $this->resolveCart();
        $this->cartRepo->clearCart((int) $cart->id);
        Session::set('cart_count', 0);

        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        if ($isJson) {
            return $this->json([
                'success' => true,
                'message' => 'Cart has been cleared.',
                'items_count' => 0,
                'cart_summary' => $this->cartRepo->getCartDetails((int) $cart->id),
            ]);
        }

        Session::flash('info', 'Your cart has been cleared.');
        return $this->redirect('/cart');
    }

    /**
     * Return JSON cart state for client components.
     */
    public function data(Request $request): Response
    {
        $cart = $this->resolveCart();
        $summary = $this->cartRepo->getCartDetails((int) $cart->id);
        Session::set('cart_count', $summary['items_count']);

        return $this->json([
            'success' => true,
            'cart' => $summary,
        ]);
    }
}
