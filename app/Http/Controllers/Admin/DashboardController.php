<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
    }

    public function stats(): JsonResponse
    {
        $startDate = Carbon::today()->subDays(6);
        $orders = Order::whereDate('created_at', '>=', $startDate)->get();

        $chartLabels = [];
        $chartOrders = [];
        $chartRevenue = [];

        for ($day = 0; $day < 7; $day++) {
            $date = $startDate->copy()->addDays($day);
            $dayOrders = $orders->filter(fn ($order) => $order->created_at->isSameDay($date));

            $chartLabels[] = $date->format('D');
            $chartOrders[] = $dayOrders->count();
            $chartRevenue[] = (float) $dayOrders->sum('total_amount');
        }

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $financials = Order::query()
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue')
            ->selectRaw('COALESCE(SUM(advance_amount), 0) as advance_received')
            ->selectRaw('COALESCE(SUM(total_amount - advance_amount), 0) as pending_amount')
            ->first();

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

                'financials' => [
                    'revenue' => (float) $financials->revenue,
                    'advance_received' => (float) $financials->advance_received,
                    'pending_amount' => (float) $financials->pending_amount,
                ],

                'chart' => [
                    'labels' => $chartLabels,
                    'orders' => $chartOrders,
                    'revenue' => $chartRevenue,
                ],

                'order_statuses' => [
                    'pending' => (int) ($statusCounts['pending'] ?? 0),
                    'confirmed' => (int) ($statusCounts['confirmed'] ?? 0),
                    'processing' => (int) ($statusCounts['processing'] ?? 0),
                    'shipped' => (int) ($statusCounts['shipped'] ?? 0),
                    'delivered' => (int) ($statusCounts['delivered'] ?? 0),
                    'cancelled' => (int) ($statusCounts['cancelled'] ?? 0),
                ],

                'recent_orders' => Order::latest('id')
                    ->take(5)
                    ->get(['order_number', 'customer_name', 'total_amount', 'status', 'created_at'])
                    ->map(fn ($order) => [
                        'order_number' => $order->order_number,
                        'customer_name' => $order->customer_name,
                        'total_amount' => (float) $order->total_amount,
                        'status' => $order->status,
                        'created_at' => $order->created_at->format('d M Y'),
                    ])
                    ->values(),
            ],
        ]);
    }
}
