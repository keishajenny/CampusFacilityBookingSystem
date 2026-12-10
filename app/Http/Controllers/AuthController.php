<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Generate a unique key for login attempts.
        $throttleKey = Str::transliterate(
            Str::lower($request->input('email')) . '|' . $request->ip()
        );

        // Check whether the login attempts have exceeded the limit.
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in '
                    . RateLimiter::availableIn($throttleKey)
                    . ' seconds.',
            ]);
        }

        // Attempt authentication.
        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            // Regenerate session after successful login.
            $request->session()->regenerate();

            // Reset failed login attempts.
            RateLimiter::clear($throttleKey);

            return redirect()->route(
                $request->user()->role === 'administrator' ? 'dashboard' : 'facilities.index'
            );
        }

        // Record failed login attempt.
        RateLimiter::hit($throttleKey, 60);

        return back()
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])
            ->onlyInput('email');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
