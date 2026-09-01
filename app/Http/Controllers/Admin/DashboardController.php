<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'success' => true,

            'data' => [
                'products' => Product::count(),

                'orders' => Order::count(),

                'customers' => User::count(),

                'enquiries' => Enquiry::count(),

                'reviews' => Review::count(),

                'blogs' => Blog::count(),

                'pending_orders' => Order::whereIn('status', [
                    'pending',
                    'confirmed',
                    'processing',
                ])->count(),

                'pending_reviews' => Review::where(
                    'is_approved',
                    false
                )->count(),
            ],
        ]);
    }
}