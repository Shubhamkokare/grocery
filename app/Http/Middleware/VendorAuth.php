<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VendorAuth
{
    public function handle(Request $request, Closure $next)
    {
        // If vendor NOT logged in
        if (!session()->has('vendor_id')) {

            // IMPORTANT: avoid redirect loop
            if ($request->routeIs('vendor.login') || 
                $request->routeIs('vendor.register')) {
                return $next($request);
            }

            return redirect()->route('vendor.login');
        }

        return $next($request);
    }
}
