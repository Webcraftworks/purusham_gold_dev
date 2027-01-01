<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\RedirectToShop;
use App\Http\Middleware\ClearInvalidRememberCookie;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [ClearInvalidRememberCookie::class]);
        $middleware->validateCsrfTokens(except: ['webhooks/shiprocket']);

        $middleware->alias([
            'admin.auth' => AdminAuth::class,
            'orders.whatsapp' => RedirectToShop::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if ($request->is('admin/*') && ! $request->expectsJson()) {
                return response()->view('errors.admin-404', status: 404);
            }
        });
    })->create();
