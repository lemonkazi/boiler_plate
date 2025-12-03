<?php

namespace App\Http\Controllers\Web;

use App\Application\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Auth Controller - Web
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This controller is responsible only for handling web authentication.
 */
class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    /**
     * Show login form
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only(['email', 'password']);
        $remember = $request->boolean('remember');

        if ($this->authService->loginViaWeb($credentials, $remember)) {
            $request->session()->regenerate();

            // Only allow admin users to access admin panel
            if (!$request->user()->isAdmin()) {
                $this->authService->logoutViaWeb();
                return back()->withErrors([
                    'email' => 'You do not have permission to access the admin panel.',
                ]);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logoutViaWeb();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

