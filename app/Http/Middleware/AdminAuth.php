<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AdminAccount;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = session('admin_id');

        // Check admin session
        if (!$adminId || !session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        // Verify admin account still exists and is active
        $admin = AdminAccount::where('id', $adminId)
            ->where('is_active', true)
            ->first();

        if (!$admin) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors([
                    'pin' => 'Your admin session is no longer valid.'
                ]);
        }

        return $next($request);
    }
}
