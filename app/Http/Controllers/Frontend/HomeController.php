<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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
            'reviews' => function ($query) {
                $query->where('is_approved', 1);
            },
        ])
            ->where('status', 1)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.pages.home', compact(
            'homeProducts'
        ));
    }
}