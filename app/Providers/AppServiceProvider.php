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

            $userId = Auth::guard('web')->id() ?: session('guest_checkout_user_id');

            if ($userId) {

                $cartCount = Cart::where(
                    'user_id',
                    $userId
                )
                ->withSum('items', 'quantity')
                ->first()
                ?->items_sum_quantity ?? 0;
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
