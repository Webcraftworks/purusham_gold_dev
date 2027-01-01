<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Shows the website in the visitor's chosen language. English is the default. */
class SetLanguage
{
    public const COOKIE = 'site_language';
    public const LANGUAGES = ['en', 'hi'];

    public function handle(Request $request, Closure $next): Response
    {
        $language = $request->cookie(self::COOKIE);

        app()->setLocale(
            ! $request->is('admin', 'admin/*') && in_array($language, self::LANGUAGES, true) ? $language : 'en'
        );

        return $next($request);
    }
}
