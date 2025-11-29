<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::guard('web')->user();

        // Logout from web guard immediately
        Auth::guard('web')->logout();

        // Login to the appropriate guard based on role
        if ($user->isProfessor()) {
            Auth::guard('professor')->login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.professor', absolute: false));
        }

        if ($user->isStudent()) {
            Auth::guard('student')->login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard.student', absolute: false));
        }

        // Fallback: re-login to web if no role matched
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
