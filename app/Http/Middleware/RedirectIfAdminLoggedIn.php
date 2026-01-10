<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdminLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ If admin already logged in, block login/register pages
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
