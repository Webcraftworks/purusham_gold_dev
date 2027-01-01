<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $product = Product::with('images')->where('status', 'active')->latest()->first();
        $photo = $product?->featured_image ?: $product?->images->first()?->image;

        return view('frontend.pages.about', compact('product', 'photo'));
    }

    public function howToOrder(): View
    {
        return view('frontend.pages.how-to-order');
    }

    public function contact(): View
    {
        return view('frontend.pages.contact');
    }

    public function privacyPolicy(): View
    {
        return view('frontend.pages.privacy');
    }

    public function terms(): View
    {
        return view('frontend.pages.terms');
    }

    public function refundPolicy(): View
    {
        return view('frontend.pages.refund');
    }

    public function faq(): View
    {
        return view('frontend.pages.faq');
    }
}
