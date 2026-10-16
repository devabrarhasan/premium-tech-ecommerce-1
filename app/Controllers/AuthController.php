<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\AuthService;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct(?AuthService $authService = null)
    {
        $this->authService = $authService ?? new AuthService();
    }

    public function showLogin(Request $request): Response
    {
        if ($this->authService->check()) {
            return $this->redirect('/');
        }

        return $this->view('customer/auth/login', [
            'pageTitle' => 'Sign In - ' . config('app.name'),
        ], 'layouts/main');
    }

    public function login(Request $request): Response
    {
        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');

        $result = $this->authService->login($email, $password);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            Session::flash('old_email', $email);
            return $this->redirect('/login');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json(array_merge($result, ['redirect' => url('/')]));
        }

        Session::remove('intended_url');
        Session::flash('success', 'Welcome back, ' . htmlspecialchars($result['data']->name, ENT_QUOTES, 'UTF-8') . '!');

        // Requirement 5: Redirect to homepage after login
        return $this->redirect('/');
    }

    public function showRegister(Request $request): Response
    {
        if ($this->authService->check()) {
            return $this->redirect('/');
        }

        return $this->view('customer/auth/register', [
            'pageTitle' => 'Create Account - ' . config('app.name'),
        ], 'layouts/main');
    }

    public function register(Request $request): Response
    {
        $result = $this->authService->register($request->all());

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            Session::flash('errors', $result['errors'] ?? []);
            Session::flash('old_input', [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ]);

            return $this->redirect('/register');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json(array_merge($result, ['redirect' => url('/')]), 201);
        }

        Session::remove('intended_url');
        Session::flash('success', 'Account created successfully! Welcome to ' . config('app.name') . '.');

        // Requirement 5: Redirect to homepage after register/sign up
        return $this->redirect('/');
    }

    public function logout(Request $request): Response
    {
        $this->authService->logout();

        if ($request->isAjax() || $request->isJson()) {
            return $this->json(['success' => true, 'message' => 'Logged out successfully']);
        }

        Session::flash('info', 'You have been signed out.');
        return $this->redirect('/login');
    }

    public function showForgotPassword(Request $request): Response
    {
        return $this->view('customer/auth/forgot_password', [
            'pageTitle' => 'Forgot Password - ' . config('app.name'),
        ], 'layouts/main');
    }

    public function forgotPassword(Request $request): Response
    {
        $email = (string) $request->input('email', '');
        $result = $this->authService->forgotPassword($email);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 422);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/forgot-password');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', $result['message']);
        Session::flash('forgot_email', $email);
        // Store test token in session to make testing and local links convenient
        if (!empty($result['data']['token'])) {
            Session::flash('demo_reset_token', $result['data']['token']);
        }

        return $this->redirect('/forgot-password');
    }

    public function showResetPassword(Request $request): Response
    {
        $token = (string) $request->query('token', '');
        $validation = $this->authService->validateResetToken($token);

        return $this->view('customer/auth/reset_password', [
            'pageTitle' => 'Reset Password - ' . config('app.name'),
            'token' => $token,
            'isValidToken' => $validation['valid'],
            'tokenError' => $validation['error'] ?? null,
            'maskedEmail' => $validation['masked_email'] ?? null,
        ], 'layouts/main');
    }

    public function resetPassword(Request $request): Response
    {
        $token = (string) $request->input('token', '');
        $password = (string) $request->input('password', '');
        $confirmation = (string) $request->input('password_confirmation', '');

        $result = $this->authService->resetPassword($token, $password, $confirmation);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            return $this->redirect('/reset-password?token=' . urlencode($token));
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        Session::flash('success', 'Your password has been reset successfully! You can now sign in with your new password.');
        return $this->redirect('/login');
    }

    public function account(Request $request): Response
    {
        return $this->redirect('/account');
    }
}
