<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\AdminAccount;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'regex:/^[0-9]{4}$/'],
        ]);

        $key = 'admin-login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'pin' => 'Too many attempts. Please try again later.'
            ]);
        }

        $admin = AdminAccount::where('is_active', true)->first();

        if (!$admin || !Hash::check($request->pin, $admin->pin_hash)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'pin' => 'Incorrect PIN. Please try again.'
            ]);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        $request->session()->put([
            'admin_authenticated' => true,
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }
}
