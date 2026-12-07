<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        return view('backend.dashboard');
    }

    /**
     * Display the admin login page.
     */
    public function showLogin(): View
    {
        return view('backend.auth.login');
    }

    /**
     * Handle admin login submission against the admins table.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authenticated = Auth::guard('admin')->attempt([
            $loginField => $credentials['username'],
            'password' => $credentials['password'],
            'status' => true,
        ], $request->boolean('remember'));

        if (! $authenticated) {
            return back()
                ->withErrors(['username' => __('Invalid credentials or inactive account.')])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        $admin = Auth::guard('admin')->user();
        if ($admin instanceof Admin) {
            $admin->forceFill(['last_login_at' => now()])->save();
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
