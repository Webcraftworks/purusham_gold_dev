<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Orders are taken on WhatsApp, so the cart, checkout and customer account
 * pages are closed. Remove the "orders.whatsapp" middleware in routes/web.php
 * to open them again.
 */
class RedirectToShop
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Please order on WhatsApp.',
            ], 410);
        }

        return redirect()->route('products.index');
    }
}
