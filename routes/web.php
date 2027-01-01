<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\SetLanguage;

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductBadgeController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\EnquiryController as FrontendEnquiryController;
use App\Http\Controllers\Frontend\NewsletterController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/language/{language}', function (string $language) {
    // Only the path is used, so the link can never send visitors to another site.
    $path = parse_url((string) url()->previous(), PHP_URL_PATH) ?: '/';

    return redirect()->to(url(str_starts_with($path, '/language') ? '/' : $path))
        ->withCookie(cookie(SetLanguage::COOKIE, $language, 60 * 24 * 365));
})->whereIn('language', SetLanguage::LANGUAGES)->name('language');

// Orders are taken on WhatsApp. Old cart, checkout and account links go to the shop.
Route::get('/{closedPage}', fn () => redirect()->route('products.index'))
    ->where('closedPage', '(cart|checkout|account|login|register|forgot-password|reset-password)(/.*)?');

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/how-to-order', [PageController::class, 'howToOrder'])->name('how-to-order');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/enquiry', [FrontendEnquiryController::class, 'store'])->name('contact.enquiry.store');
Route::post('/product-enquiry', [FrontendEnquiryController::class, 'productStore'])->name('product.enquiry.store');
Route::get('/campaign', [FrontendEnquiryController::class, 'campaign'])->name('campaign');
Route::post('/campaign/enquiry', [FrontendEnquiryController::class, 'campaignStore'])->name('campaign.enquiry.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [PageController::class, 'refundPolicy'])->name('refund');

Route::get('/products', [FrontendProductController::class, 'index'])->name('products.index');
Route::get('/verify/{code}', [FrontendProductController::class, 'verify'])->name('products.verify');
Route::get('/products/data', [FrontendProductController::class, 'data'])->name('products.data');
Route::get('/products/{product:slug}', [FrontendProductController::class, 'show'])->name('products.show');


Route::get('/blogs', [FrontendBlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{blog:slug}', [FrontendBlogController::class, 'show'])->name('blogs.show');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin.auth')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/data', [AnalyticsController::class, 'data'])->name('analytics.data');
        Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qr-code');
        Route::prefix('product-badges')->name('product-badges.')->group(function () {
            Route::get('/', [ProductBadgeController::class, 'index'])->name('index');
            Route::post('/', [ProductBadgeController::class, 'store'])->name('store');
            Route::delete('/{value}', [ProductBadgeController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('admins')->name('admins.')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::get('/data', [AdminController::class, 'data'])->name('data');
            Route::post('/', [AdminController::class, 'store'])->name('store');
            Route::put('/{admin}', [AdminController::class, 'update'])->name('update');
            Route::delete('/{admin}', [AdminController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::get('/data', [RoleController::class, 'data'])->name('data');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        });

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/data', [ProductController::class, 'data'])->name('data');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::post('/{product}/images', [ProductController::class, 'storeImage'])->name('images.store');
            Route::post('/images/{image}', [ProductController::class, 'updateImage'])->name('images.update');
            Route::delete('/images/{image}', [ProductController::class, 'destroyImage'])->name('images.destroy');
            Route::delete('/{product}/videos/{video}', [ProductController::class, 'destroyVideo'])->name('videos.destroy');
            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::post('/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/data', [OrderController::class, 'data'])->name('data');
            Route::get('/{order}/invoice', [OrderController::class, 'invoice'])->name('invoice');
            Route::get('/{order}', [OrderController::class, 'show'])->name('show');
            Route::post('/{order}/status', [OrderController::class, 'updateStatus'])->name('status.update');
        });

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/data', [CustomerController::class, 'data'])->name('customers.data');

        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [AdminReviewController::class, 'index'])->name('index');
            Route::get('/data', [AdminReviewController::class, 'data'])->name('data');
            Route::post('/', [AdminReviewController::class, 'store'])->name('store');
            Route::post('/{review}/toggle-approval', [AdminReviewController::class, 'toggleApproval'])->name('toggle-approval');
        });

        Route::prefix('blogs')->name('blogs.')->group(function () {
            Route::get('/', [AdminBlogController::class, 'index'])->name('index');
            Route::get('/data', [AdminBlogController::class, 'data'])->name('data');
            Route::post('/', [AdminBlogController::class, 'store'])->name('store');
            Route::post('/{blog}/toggle-status', [AdminBlogController::class, 'toggleStatus'])->name('toggle-status');
            Route::put('/{blog}', [AdminBlogController::class, 'update'])->name('update');
            Route::delete('/{blog}', [AdminBlogController::class, 'destroy'])->name('destroy');
        });

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/announcement', [SettingController::class, 'updateAnnouncement'])->name('settings.announcement.update');
        Route::post('/settings/whatsapp', [SettingController::class, 'updateWhatsapp'])->name('settings.whatsapp.update');
        Route::get('/seo', [SettingController::class, 'seo'])->name('seo.index');
        Route::post('/seo', [SettingController::class, 'updateSeo'])->name('seo.update');

        Route::prefix('enquiries')->name('enquiries.')->group(function () {
            Route::get('/', [AdminEnquiryController::class, 'index'])->name('index');
            Route::get('/data', [AdminEnquiryController::class, 'data'])->name('data');
            Route::get('/products', [AdminEnquiryController::class, 'product'])->name('products');
            Route::get('/products/data', [AdminEnquiryController::class, 'productData'])->name('products.data');
            Route::get('/unread-count', [AdminEnquiryController::class, 'unreadCount'])->name('unread-count');
            Route::post('/{enquiry}/read', [AdminEnquiryController::class, 'markRead'])->name('read');
        });

        Route::get('/campaign-enquiries', [AdminEnquiryController::class, 'campaign'])->name('campaign-enquiries.index');
        Route::get('/campaign-enquiries/data', [AdminEnquiryController::class, 'campaignData'])->name('campaign-enquiries.data');

        Route::prefix('subscribers')->name('subscribers.')->group(function () {
            Route::get('/', [NewsletterSubscriberController::class, 'index'])->name('index');
            Route::get('/data', [NewsletterSubscriberController::class, 'data'])->name('data');
        });
    });
});

// Keeps the chosen language on the "page not found" page
Route::fallback(fn () => abort(404));
