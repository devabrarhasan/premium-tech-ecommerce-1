<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\SocialAuthService;

class SocialAuthController extends Controller
{
    private SocialAuthService $socialAuthService;

    public function __construct(?SocialAuthService $socialAuthService = null)
    {
        $this->socialAuthService = $socialAuthService ?? new SocialAuthService();
    }

    /**
     * Redirect to Google OAuth 2.0 Consent Screen.
     */
    public function redirectToGoogle(Request $request): Response
    {
        if (!$this->socialAuthService->isEnabled('google')) {
            Session::flash('error', 'Google authentication is currently disabled by administrator.');
            return $this->redirect('/login');
        }

        $mode = (string) $request->input('mode', 'login');
        $authUrl = $this->socialAuthService->getGoogleAuthUrl($mode);

        return $this->redirect($authUrl);
    }

    /**
     * Handle Google OAuth 2.0 Callback.
     */
    public function handleGoogleCallback(Request $request): Response
    {
        // Check for Google OAuth cancellation or errors
        $error = (string) $request->input('error', '');
        if (!empty($error)) {
            $msg = ($error === 'access_denied')
                ? 'Google sign-in was cancelled.'
                : 'Google authentication error: ' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
            Session::flash('info', $msg);
            return $this->redirect('/login');
        }

        $code  = (string) $request->input('code', '');
        $state = (string) $request->input('state', '');

        if (empty($code) || empty($state)) {
            Session::flash('error', 'Invalid Google authorization response. Missing code or state.');
            return $this->redirect('/login');
        }

        $result = $this->socialAuthService->handleGoogleCallback($code, $state);

        if (!$result['success']) {
            Session::flash('error', $result['message']);
            return $this->redirect('/login');
        }

        $user = $result['data']['user'] ?? null;
        $name = $user ? htmlspecialchars((string) $user->name, ENT_QUOTES, 'UTF-8') : 'Member';

        Session::flash('success', $result['message']);
        return $this->redirect('/');
    }

    /**
     * Redirect to Facebook Login Screen.
     */
    public function redirectToFacebook(Request $request): Response
    {
        if (!$this->socialAuthService->isEnabled('facebook')) {
            Session::flash('error', 'Facebook authentication is currently disabled by administrator.');
            return $this->redirect('/login');
        }

        $mode = (string) $request->input('mode', 'login');
        $authUrl = $this->socialAuthService->getFacebookAuthUrl($mode);

        return $this->redirect($authUrl);
    }

    /**
     * Handle Facebook OAuth Callback.
     */
    public function handleFacebookCallback(Request $request): Response
    {
        // Check for Facebook cancellation or errors
        $error = (string) $request->input('error', '');
        if (!empty($error)) {
            $msg = ($error === 'access_denied')
                ? 'Facebook sign-in was cancelled.'
                : 'Facebook authentication error: ' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
            Session::flash('info', $msg);
            return $this->redirect('/login');
        }

        $code  = (string) $request->input('code', '');
        $state = (string) $request->input('state', '');

        if (empty($code) || empty($state)) {
            Session::flash('error', 'Invalid Facebook authorization response. Missing code or state.');
            return $this->redirect('/login');
        }

        $result = $this->socialAuthService->handleFacebookCallback($code, $state);

        if (!$result['success']) {
            Session::flash('error', $result['message']);
            return $this->redirect('/login');
        }

        Session::flash('success', $result['message']);
        return $this->redirect('/');
    }

    /**
     * Interactive Developer Sandbox Screen (active when API keys are pending configuration).
     */
    public function sandboxAuth(Request $request): Response
    {
        $provider = strtolower((string) $request->input('provider', 'google'));
        $state    = (string) $request->input('state', Session::get('oauth_state', ''));
        $mode     = (string) $request->input('mode', Session::get('oauth_mode', 'login'));

        return $this->view('customer/auth/sandbox', [
            'pageTitle' => 'Developer OAuth Sandbox — ' . ucfirst($provider),
            'provider'  => $provider,
            'state'     => $state,
            'mode'      => $mode,
        ], 'layouts/main');
    }

    /**
     * Process Sandbox Simulation and redirect back to real callback.
     */
    public function simulateSandbox(Request $request): Response
    {
        $provider   = strtolower((string) $request->input('provider', 'google'));
        $state      = (string) $request->input('state', '');
        $name       = trim((string) $request->input('name', 'Demo User'));
        $email      = strtolower(trim((string) $request->input('email', 'demo@example.com')));
        $providerId = trim((string) $request->input('provider_id', 'mock_' . $provider . '_' . time()));
        $avatar     = trim((string) $request->input('avatar', ''));

        Session::set('oauth_mock_data', [
            'provider_id' => $providerId,
            'name'        => $name,
            'email'       => $email,
            'avatar'      => !empty($avatar) ? $avatar : null,
        ]);

        $callbackUri = ($provider === 'facebook')
            ? '/auth/facebook/callback'
            : '/auth/google/callback';

        return $this->redirect($callbackUri . '?code=mock_code_' . bin2hex(random_bytes(8)) . '&state=' . urlencode($state));
    }
}
