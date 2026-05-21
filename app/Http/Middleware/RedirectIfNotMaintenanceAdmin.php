<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotMaintenanceAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('maintenance')->check()) {
            return redirect()->route('maintenance.login');
        }

        return $next($request);
    }
} 