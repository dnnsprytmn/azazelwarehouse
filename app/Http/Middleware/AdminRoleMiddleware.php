<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminRoleMiddleware
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::guard('admin')->user();

        // Super Admin boleh semua
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Admin boleh area admin
        if ($role === 'admin' && $user->role === 'admin') {
            return $next($request);
        }

        // Manager hanya area manager
        if ($role === 'manager' && $user->role === 'manager') {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}