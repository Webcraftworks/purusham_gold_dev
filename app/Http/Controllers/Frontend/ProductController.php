<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\ProductBadgeService;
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
                    ->limit(15);
            },
        ]);

        $reviewStats = $product->reviews()
            ->where(function ($query) {
                $query
                    ->where('rating', '>=', 4)
                    ->orWhere('is_approved', true);
            });
        $approvedReviewsCount = (clone $reviewStats)->count();
        $averageRating = (clone $reviewStats)->avg('rating') ?? 0;

        $similarProducts = Product::query()
            ->whereIn('status', ['active', 'coming_soon'])
            ->where('id', '!=', $product->id)
            ->with([
                'variants',
                'images',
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
            ])
            ->withCount(['reviews as approved_reviews_count' => function ($query) {
                $query->where('is_approved', true);
            }])
            ->withAvg(['reviews as approved_reviews_average' => function ($query) {
                $query->where('is_approved', true);
            }], 'rating');


        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);
            $badgeValues = collect(app(ProductBadgeService::class)->all())
                ->filter(function ($label, $value) use ($search) {
                    return str_contains(strtolower($label), strtolower($search))
                        || str_contains(strtolower($value), strtolower($search));
                })
                ->keys()
                ->all();

            $query->where(function ($q) use ($search, $badgeValues) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere(
                        'short_description',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere('slug', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%');

                if ($badgeValues) {
                    $q->orWhereIn('badge', $badgeValues);
                }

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
