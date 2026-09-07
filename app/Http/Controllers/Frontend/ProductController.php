<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function verify(string $code)
    {
        $product = Product::where('authenticity_code', strtoupper($code))
            ->where('status', 'active')
            ->first();

        return view('frontend.products.verify', compact('product', 'code'));
    }
    public function show(Product $product)
    {
        abort_if(
            $product->status === 'inactive',
            404
        );

        $product->load([
            'variants',
            'images',
            'videos',
            'faqs',
            'reviews' => function ($query) {
                $query->where(function ($reviewQuery) {
                    $reviewQuery
                        ->where('rating', '>=', 4)
                        ->orWhere('is_approved', true);
                })
                    ->latest()
                    ->take(15)
                    ->get();
            },
        ]);

        $approvedReviews = Review::where('product_id', $product->id)
            ->where(function ($query) {
                $query
                    ->where('rating', '>=', 4)
                    ->orWhere('is_approved', true);
            });

        $approvedReviewsCount = (clone $approvedReviews)->count();
        $averageRating = (clone $approvedReviews)->avg('rating') ?? 0;

        $similarProducts = Product::query()
            ->whereIn('status', ['active', 'coming_soon'])
            ->where('id', '!=', $product->id)
            ->with([
                'variants',
                'images',
                'reviews' => function ($query) {
                    $query->where('is_approved', true);
                },
            ])
            ->latest('id')
            ->take(8)
            ->get();

        $defaultAddress = Auth::guard('web')->user()?->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->first();

        return view('frontend.products.show', compact(
            'product',
            'averageRating',
            'approvedReviewsCount',
            'similarProducts',
            'defaultAddress'
        ));
    }


    public function index()
    {
        return view('frontend.products.index');
    }


    public function data(Request $request)
    {
        $query = Product::query()
            ->whereIn('status', ['active', 'coming_soon'])
            ->with([
                'variants',
                'images',
                'reviews' => function ($query) {
                    $query->where('is_approved', true);
                },
            ]);


        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere(
                        'short_description',
                        'like',
                        '%' . $search . '%'
                    );

            });
        }


        // Sorting
        switch ($request->get('sort')) {

            case 'price_low':

                $query->orderByRaw(
                    '(SELECT MIN(COALESCE(sale_price, price))
                      FROM product_variants
                      WHERE product_variants.product_id = products.id)'
                );

                break;


            case 'price_high':

                $query->orderByRaw(
                    '(SELECT MAX(COALESCE(sale_price, price))
                      FROM product_variants
                      WHERE product_variants.product_id = products.id)'
                );

                break;


            case 'oldest':

                $query->oldest();

                break;


            default:

                $query->latest();

                break;
        }


        $products = $query->paginate(12);

        return response()->json([
            'success' => true,
            'html' => view(
                'frontend.products.partials.cards',
                compact('products')
            )->render(),
            'pagination' => view(
                'frontend.products.partials.pagination',
                compact('products')
            )->render(),
        ]);

        // return response()->json([
        //     'success' => true,

        //     'html' => view(
        //         'frontend.products.partials.cards',
        //         compact('products')
        //     )->render(),

        //     'pagination' => $products->links(),
        // ]);
    }
}
