<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index');
    }

    public function data(Request $request)
    {
        $query = Order::with([
            'user:id,name,email,mobile',
        ])->latest('id');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('order_number', 'like', "%{$search}%")

                    ->orWhere('payment_method', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($userQuery) use ($search) {

                        $userQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Order Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('payment_status')) {
            $query->where(
                'payment_status',
                $request->payment_status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $financials = (clone $query)
            ->reorder()
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue')
            ->selectRaw('COALESCE(SUM(advance_amount), 0) as advance_received')
            ->selectRaw('COALESCE(SUM(total_amount - advance_amount), 0) as pending_amount')
            ->first() ?: (object) [
                'revenue' => 0,
                'advance_received' => 0,
                'pending_amount' => 0,
            ];

        $orders = $query
            ->paginate(50)
            ->withQueryString();

        return response()->json([
            'success' => true,

            'html' => view(
                'admin.orders.partials.table',
                compact('orders')
            )->render(),

            'pagination' => view(
                'admin.orders.partials.pagination',
                compact('orders')
            )->render(),

            'financials' => [
                'revenue' => (float) $financials->revenue,
                'advance_received' => (float) $financials->advance_received,
                'pending_amount' => (float) $financials->pending_amount,
            ],
        ]);
    }


    public function show(Order $order)
    {
        $order->load([
            'user',
            'address',
            'items.product',
            'items.variant',
            'payment',
            'shippingLabel',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        $order->load(['items', 'payment']);

        return Pdf::loadView('emails.orders.invoice', compact('order'))
            ->download('invoice-' . $order->order_number . '.pdf');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,processing,shipped,delivered,cancelled',
            ],
        ]);

        $oldStatus = $order->status;

        $order->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => $oldStatus === $order->status
                ? 'Order status is already ' . ucfirst($order->status) . '.'
                : 'Order status updated successfully.',
            'status' => $order->status,
        ]);
    }
}
