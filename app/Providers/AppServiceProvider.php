<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.frontend.app', function ($view) {

            $cartCount = 0;

            if (Auth::guard('web')->check()) {

                $cartCount = Cart::where(
                    'user_id',
                    Auth::guard('web')->id()
                )
                ->withCount('items')
                ->first()
                ?->items_count ?? 0;
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
