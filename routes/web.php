<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\ForgotPasswordController;
use App\Http\Controllers\Frontend\ResetPasswordController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;

Route::get('/', function () {
    return view('frontend.pages.home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [
        AuthController::class,
        'redirectToGoogle',
    ])->name('google.redirect');


    Route::get('/auth/google/callback', [
        AuthController::class,
        'handleGoogleCallback',
    ])->name('google.callback');

    Route::view('/login', 'frontend.pages.login')
        ->name('login');

    Route::view('/register', 'frontend.pages.register')
        ->name('register');

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->name('register.store');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->name('login.store');


    Route::get('/forgot-password', [
        ForgotPasswordController::class,
        'show',
    ])->name('password.request');


    Route::post('/forgot-password', [
        ForgotPasswordController::class,
        'send',
    ])->name('password.email');


    Route::get('/reset-password/{token}', [
        ResetPasswordController::class,
        'show',
    ])->name('password.reset');


    Route::post('/reset-password', [
        ResetPasswordController::class,
        'reset',
    ])->name('password.update');
});


Route::post('/logout', [
    AuthController::class,
    'logout',
])->middleware('auth')
  ->name('logout');


Route::prefix('cart')->name('cart.')->group(function () {

Route::get('/', [CartController::class, 'index'])
    ->name('index');

Route::post('/add', [CartController::class, 'add'])
    ->name('add');

Route::post('/item/{item}/update', [CartController::class, 'update'])
    ->name('update');

Route::delete('/item/{item}', [CartController::class, 'remove'])
    ->name('remove');

Route::delete('/clear', [CartController::class, 'clear'])
    ->name('clear');
});

Route::get('/products', [FrontendProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/data', [FrontendProductController::class, 'data'])
    ->name('products.data');

Route::get('/products/{product:slug}', [FrontendProductController::class, 'show'])
    ->name('products.show');

/*
|--------------------------------------------------------------------------
| Customer Account
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('account')
    ->name('account.')
    ->group(function () {

        Route::get('/', [
            AccountController::class,
            'dashboard',
        ])->name('dashboard');

        Route::get('/profile', [
            AccountController::class,
            'profile',
        ])->name('profile');

        Route::post('/profile/update', [
            AccountController::class,
            'updateProfile',
        ])->name('profile.update');

        Route::view('/orders', 'frontend.account.orders')
            ->name('orders');

        Route::get('/addresses', [
            AddressController::class,
            'index',
        ])->name('addresses');

        Route::post('/addresses', [
            AddressController::class,
            'store',
        ])->name('addresses.store');

        Route::delete('/addresses/{address}', [
            AddressController::class,
            'destroy',
        ])->name('addresses.destroy');

        Route::post('/addresses/{address}/default', [
            AddressController::class,
            'setDefault',
        ])->name('addresses.default');


        Route::get('/orders', [
            AccountController::class,
            'orders',
        ])->name('orders');

        Route::get('/orders/data', [
            AccountController::class,
            'ordersData',
        ])->name('orders.data');

        Route::get('/orders/{orderNumber}', [
            AccountController::class,
            'orderDetail',
        ])->name('orders.detail');

    });

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/

Route::view('/about-us', 'frontend.pages.about')
    ->name('about');

Route::view('/contact-us', 'frontend.pages.contact')
    ->name('contact');

Route::view('/privacy-policy', 'frontend.pages.privacy')
    ->name('privacy');

Route::view('/refund-policy', 'frontend.pages.refund')
    ->name('refund');

Route::view('/terms-and-conditions', 'frontend.pages.terms')
    ->name('terms');

Route::view('/how-to-order', 'frontend.pages.how-to-order')
    ->name('how-to-order');


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::middleware('guest')->group(function () {

            Route::get('/login', [
                AdminAuthController::class,
                'showLogin',
            ])->name('login');

            Route::post('/login', [
                AdminAuthController::class,
                'login',
            ])->name('login.store');
            
        });


        Route::middleware('admin.auth')->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/dashboard/stats', [DashboardController::class, 'stats'])
                ->name('dashboard.stats');

            Route::post('/logout', [
                AdminAuthController::class,
                'logout',
            ])->name('logout');


            Route::prefix('products')->name('products.')->group(function () {

                Route::get('/', [ProductController::class, 'index'])->name('index');
                Route::get('/data', [ProductController::class, 'data'])->name('data');

                Route::get('/create', [ProductController::class, 'create'])->name('create');
                Route::post('/', [ProductController::class, 'store'])->name('store');

                // Gallery
                Route::post('/{product}/images', [ProductController::class, 'storeImage'])
                    ->name('images.store');

                Route::post('/images/{image}', [ProductController::class, 'updateImage'])
                    ->name('images.update');

                Route::delete('/images/{image}', [ProductController::class, 'destroyImage'])
                    ->name('images.destroy');

                // Product
                Route::get('/{product}/edit', [ProductController::class, 'edit'])
                    ->name('edit');

                Route::post('/{product}', [ProductController::class, 'update'])
                    ->name('update');

                Route::delete('/{product}', [ProductController::class, 'destroy'])
                    ->name('destroy');
            });

            Route::prefix('orders')->name('orders.')->group(function () {

                Route::get('/', [OrderController::class, 'index'])
                    ->name('index');

                Route::get('/data', [OrderController::class, 'data'])
                    ->name('data');

                Route::get('/{order}', [OrderController::class, 'show'])
                    ->name('show');

                Route::post('/{order}/status', [OrderController::class, 'updateStatus'])
                    ->name('status.update');
            });

        });

    });