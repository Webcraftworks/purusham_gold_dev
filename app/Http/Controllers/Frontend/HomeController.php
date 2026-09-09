<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Homepage
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Home Products
        |--------------------------------------------------------------------------
        | Homepage par latest active 4 products show honge.
        | Variants price ke liye load honge.
        | Sirf approved reviews rating/count ke liye load honge.
        |--------------------------------------------------------------------------
        */

        $homeProducts = Product::with([
            'variants',
            'images',
            'faqs',
            'reviews' => function ($query) {
                $query->where('is_approved', 1);
            },
        ])
            ->where('status', 1)
            ->latest()
            ->take(4)
            ->get();

        $featuredProduct = $homeProducts->first();

        $codAvailable = $homeProducts
            ->flatMap(fn ($product) => $product->variants)
            ->contains(fn ($variant) => (bool) $variant->cod_available);

        $homeReviews = \App\Models\Review::with('product')
            ->where('is_approved', 1)
            ->latest()
            ->take(10)
            ->get();

        $homeBlogs = Blog::with('category:id,name')
            ->where('status', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(10)
            ->get();

        return view('frontend.pages.home', compact(
            'homeProducts',
            'homeBlogs',
            'featuredProduct',
            'homeReviews',
            'codAvailable'
        ));
    }
}