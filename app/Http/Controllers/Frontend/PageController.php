<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('frontend.pages.about');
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
        return view('frontend.pages.privacy-policy');
    }

    public function terms(): View
    {
        return view('frontend.pages.terms');
    }

    public function refundPolicy(): View
    {
        return view('frontend.pages.refund-policy');
    }

    public function faq(): View
    {
        return view('frontend.pages.faq');
    }
}
