<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        // If customer NOT logged in
        if (!session()->has('customer_id')) {

            // IMPORTANT: avoid redirect loop
            if ($request->routeIs('customer.login') || 
                $request->routeIs('customer.register')) {
                return $next($request);
            }

            return redirect()->route('customer.login');
        }

        return $next($request);
    }
}
