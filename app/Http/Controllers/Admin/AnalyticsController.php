<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        return view('admin.analytics.index');
    }

    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $to = Carbon::parse($validated['to'] ?? now()->toDateString())->endOfDay();
        $from = Carbon::parse($validated['from'] ?? $to->copy()->subDays(29)->toDateString())->startOfDay();

        $orders = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->with('items.variant')
            ->get();

        $itemCosts = DB::table('order_items')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->whereIn('order_items.order_id', $orders->pluck('id'))
            ->select('order_items.id')
            ->selectRaw('(product_variants.cost_price * order_items.quantity) as cost')
            ->pluck('cost', 'id');

        $revenue = (float) $orders->sum('total_amount');
        $discounts = (float) $orders->sum('discount_amount');
        $shippingCollected = (float) $orders->sum('shipping_amount');
        $cost = (float) $orders->flatMap->items->sum(
            fn ($item) => (float) ($itemCosts[$item->id] ?? 0)
        );
        $profit = $revenue - $cost;
        $missingCostItems = $orders->flatMap->items
            ->filter(fn ($item) => (float) ($itemCosts[$item->id] ?? 0) <= 0)
            ->sum('quantity');

        $daily = collect(CarbonPeriod::create($from->copy()->startOfDay(), '1 day', $to->copy()->startOfDay()))
            ->map(function (Carbon $date) use ($orders, $itemCosts): array {
                $dayOrders = $orders->filter(fn ($order) => $order->created_at->isSameDay($date));
                $dayCost = (float) $dayOrders->flatMap->items->sum(
                    fn ($item) => (float) ($itemCosts[$item->id] ?? 0)
                );

                return [
                    'label' => $date->format('d M'),
                    'orders' => $dayOrders->count(),
                    'revenue' => (float) $dayOrders->sum('total_amount'),
                    'cost' => $dayCost,
                    'profit' => (float) $dayOrders->sum('total_amount') - $dayCost,
                ];
            })->values();

        $products = $orders->flatMap->items
            ->groupBy('product_name')
            ->map(function ($items, $name) use ($itemCosts): array {
                $sales = (float) $items->sum(fn ($item) => (float) $item->unit_price * (int) $item->quantity);
                $cost = (float) $items->sum(fn ($item) => (float) ($itemCosts[$item->id] ?? 0));

                return [
                    'name' => $name,
                    'units' => (int) $items->sum('quantity'),
                    'sales' => $sales,
                    'profit' => $sales - $cost,
                ];
            })->sortByDesc('sales')->take(8)->values();

        $paymentMethods = $orders->groupBy('payment_method')->map(fn ($items) => [
            'orders' => $items->count(),
            'amount' => (float) $items->sum('total_amount'),
        ]);

        return response()->json([
            'success' => true,
            'range' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'summary' => [
                'revenue' => $revenue,
                'cost' => $cost,
                'profit' => $profit,
                'margin' => $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0,
                'orders' => $orders->count(),
                'average_order_value' => $orders->count() ? round($revenue / $orders->count(), 2) : 0,
                'discounts' => $discounts,
                'shipping_collected' => $shippingCollected,
                'missing_cost_items' => (int) $missingCostItems,
            ],
            'chart' => [
                'labels' => $daily->pluck('label'),
                'revenue' => $daily->pluck('revenue'),
                'cost' => $daily->pluck('cost'),
                'profit' => $daily->pluck('profit'),
                'orders' => $daily->pluck('orders'),
            ],
            'products' => $products,
            'payment_methods' => $paymentMethods,
        ]);
    }
}
