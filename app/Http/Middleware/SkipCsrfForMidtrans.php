<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SkipCsrfForMidtrans
{
    public function handle(Request $request, Closure $next)
    {
        // Semua endpoint Midtrans → bebas CSRF
        if ($request->is('midtrans/webhook') ||
            $request->is('payment/webhook-test')) {
            return $next($request);
        }

        return $next($request);
    }
}
