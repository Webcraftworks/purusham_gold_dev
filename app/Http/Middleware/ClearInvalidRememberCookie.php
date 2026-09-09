<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

class ClearInvalidRememberCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $invalidCookies = [];

        foreach ($request->cookies->all() as $name => $value) {
            if (! str_starts_with($name, 'remember_')) {
                continue;
            }

            $recaller = @unserialize($value, ['allowed_classes' => false]) ?: $value;
            $segments = is_string($recaller) ? explode('|', $recaller, 3) : [];
            $model = str_contains($name, 'admin') ? Admin::class : User::class;
            $user = count($segments) >= 3 ? $model::find($segments[0]) : null;

            $rememberToken = $user?->getRememberToken();
            $tokenMatches = $user
                && filled($rememberToken)
                && isset($segments[1])
                && hash_equals((string) $rememberToken, (string) $segments[1]);

            if (! $user || blank($user->getAuthPassword()) || ! $tokenMatches) {
                $invalidCookies[] = $name;
                $request->cookies->remove($name);
            }
        }

        try {
            $response = $next($request);

            foreach ($invalidCookies as $name) {
                $response->headers->setCookie(Cookie::create($name, null, time() - 3600));
            }

            return $response;
        } catch (\TypeError $exception) {
            if (! str_contains($exception->getMessage(), 'hash_equals()')
                || ! str_contains($exception->getMessage(), 'known_string')) {
                throw $exception;
            }

            $response = redirect()->to($request->fullUrl());

            foreach ($invalidCookies as $name) {
                $response->headers->setCookie(Cookie::create($name, null, time() - 3600));
            }

            return $response;
        }
    }
}
