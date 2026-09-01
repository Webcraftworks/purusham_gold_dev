<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!Auth::guard('admin')->check()) {

            if ($request->expectsJson()) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                    'redirect' => route('admin.login'),
                ], 401);
            }

            return redirect()->route('admin.login');
        }

        if (!Auth::guard('admin')->user()->status) {

            Auth::guard('admin')->logout();

            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Your admin account is inactive.'
                );
        }

        return $next($request);
    }
}