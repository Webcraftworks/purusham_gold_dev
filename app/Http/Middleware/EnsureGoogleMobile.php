<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureGoogleMobile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();
        $routeName = $request->route()?->getName();

        if (
            $user
            && $user->google_id
            && blank($user->mobile)
            && !in_array($routeName, ['home', 'account.mobile.update', 'logout'], true)
        ) {
            return redirect()
                ->route('home')
                ->with('phone_required', true);
        }

        return $next($request);
    }
}
