<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'midtrans/webhook',
        'payment/webhook-test',
        // Bisa juga pakai wildcard
        'midtrans/*',
        'payment/*',
    ];
}