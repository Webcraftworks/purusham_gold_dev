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
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Admin\ShippingLabelController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Frontend\PageController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\EnquiryController as FrontendEnquiryController;
use App\Http\Controllers\Frontend\NewsletterController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');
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

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/how-to-order', [PageController::class, 'howToOrder'])->name('how-to-order');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/enquiry', [FrontendEnquiryController::class, 'store'])
    ->name('contact.enquiry.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])
    ->name('newsletter.subscribe');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])
    ->name('privacy-policy');

Route::get('/terms-and-conditions', [PageController::class, 'terms'])
    ->name('terms');

Route::get('/refund-policy', [PageController::class, 'refundPolicy'])
    ->name('refund-policy');

Route::get('/products', [FrontendProductController::class, 'index'])
    ->name('products.index');

Route::get('/verify/{code}', [FrontendProductController::class, 'verify'])
    ->name('products.verify');

Route::get('/products/data', [FrontendProductController::class, 'data'])
    ->name('products.data');

Route::get('/products/{product:slug}', [FrontendProductController::class, 'show'])
    ->name('products.show');
Route::post('/products/{product}/reviews', [ReviewController::class,'store'])->middleware('auth')->name('products.reviews.store');

Route::get('/blogs', [FrontendBlogController::class, 'index'])
    ->name('blogs.index');

Route::get('/blogs/{blog:slug}', [FrontendBlogController::class, 'show'])
    ->name('blogs.show');
/*
|--------------------------------------------------------------------------
| Customer Account
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {

    Route::get('/', [
        CheckoutController::class,
        'index'
    ])->name('index');

    Route::get('/summary', [
        CheckoutController::class,
        'summary'
    ])->name('summary');

    Route::post('/apply-coupon', [
        CheckoutController::class,
        'applyCoupon'
    ])->name('apply-coupon');

    Route::post('/remove-coupon', [
        CheckoutController::class,
        'removeCoupon'
    ])->name('remove-coupon');

    Route::post('/place-order', [
        CheckoutController::class,
        'placeOrder'
    ])->name('place-order');

    Route::post('/create-razorpay-order', [
        CheckoutController::class,
        'createRazorpayOrder'
    ])->name('create-razorpay-order');

    Route::post('/verify-payment', [
        CheckoutController::class,
        'verifyPayment'
    ])->name('verify-payment');

    Route::get('/thank-you/{orderNumber}', [
        CheckoutController::class,
        'thankYou'
    ])->name('thank-you');
});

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

        Route::post('/mobile/update', [
            AccountController::class,
            'updateMobile',
        ])->name('mobile.update');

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

        Route::middleware('guest:admin')->group(function () {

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

            Route::get('/qr-code', [QrCodeController::class, 'index'])
                ->name('qr-code');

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

                    Route::post(
                        '/{order}/shipping-label',
                        [ShippingLabelController::class, 'generate']
                    )->name('shipping-label.generate');

                    Route::get(
                        '/{order}/shipping-label/print',
                        [ShippingLabelController::class, 'print']
                    )->name('shipping-label.print');
            });

            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index');

            Route::get('/customers/data', [CustomerController::class, 'data'])
                ->name('customers.data');

            Route::prefix('reviews')->name('reviews.')->group(function () {
                Route::get('/', [AdminReviewController::class, 'index'])->name('index');
                Route::get('/data', [AdminReviewController::class, 'data'])->name('data');
                Route::post('/', [AdminReviewController::class, 'store'])->name('store');
                Route::post('/{review}/toggle-approval', [AdminReviewController::class, 'toggleApproval'])
                    ->name('toggle-approval');
            });

            Route::prefix('blogs')->name('blogs.')->group(function () {
                Route::get('/', [AdminBlogController::class, 'index'])->name('index');
                Route::get('/data', [AdminBlogController::class, 'data'])->name('data');
                Route::post('/', [AdminBlogController::class, 'store'])->name('store');
                Route::put('/{blog}', [AdminBlogController::class, 'update'])->name('update');
                Route::delete('/{blog}', [AdminBlogController::class, 'destroy'])->name('destroy');
            });

            Route::get('/settings', [SettingController::class, 'index'])
                ->name('settings.index');
            Route::post('/settings/announcement', [SettingController::class, 'updateAnnouncement'])
                ->name('settings.announcement.update');
            Route::get('/seo', [SettingController::class, 'seo'])
                ->name('seo.index');
            Route::post('/seo', [SettingController::class, 'updateSeo'])
                ->name('seo.update');

            Route::prefix('enquiries')->name('enquiries.')->group(function () {
                Route::get('/', [AdminEnquiryController::class, 'index'])->name('index');
                Route::get('/data', [AdminEnquiryController::class, 'data'])->name('data');
                Route::get('/unread-count', [AdminEnquiryController::class, 'unreadCount'])->name('unread-count');
                Route::post('/{enquiry}/read', [AdminEnquiryController::class, 'markRead'])->name('read');
            });

            Route::prefix('subscribers')->name('subscribers.')->group(function () {
                Route::get('/', [NewsletterSubscriberController::class, 'index'])->name('index');
                Route::get('/data', [NewsletterSubscriberController::class, 'data'])->name('data');
            });

            Route::prefix('coupons')->name('coupons.')->group(function () {

                Route::get('/', [
                    CouponController::class,
                    'index'
                ])->name('index');

                Route::get('/data', [
                    CouponController::class,
                    'data'
                ])->name('data');

                Route::get('/create', [
                    CouponController::class,
                    'create'
                ])->name('create');

                Route::post('/', [
                    CouponController::class,
                    'store'
                ])->name('store');

                Route::get('/{coupon}/edit', [
                    CouponController::class,
                    'edit'
                ])->name('edit');

                Route::post('/{coupon}', [
                    CouponController::class,
                    'update'
                ])->name('update');

                Route::post('/{coupon}/toggle-status', [
                    CouponController::class,
                    'toggleStatus'
                ])->name('toggle-status');
            });

        });

    });
