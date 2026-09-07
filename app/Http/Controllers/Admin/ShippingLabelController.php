<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ShippingLabel;
use App\Services\Shipping\ShiprocketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ShippingLabelController extends Controller
{
    public function checkDelivery(Request $request, Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        $validated = $request->validate([
            'pincode' => ['nullable', 'string', 'regex:/^[1-9][0-9]{5}$/'],
        ]);

        try {
            $result = $shiprocket->checkServiceability(
                $validated['pincode'] ?? $order->shipping_pincode
            );

            return response()->json([
                'success' => true,
                ...$result,
            ]);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'configured' => $shiprocket->isConfigured(),
                'message' => $exception->getMessage(),
            ], $shiprocket->isConfigured() ? 422 : 503);
        }
    }

    public function generate(Request $request, Order $order)
    {
        $validated = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
        ]);

        $label = $order->shippingLabel()->updateOrCreate(
            [
                'order_id' => $order->id,
            ],
            [
                'label_number' => 'PG-LBL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'courier_name' => $validated['courier_name'] ?? null,
                'tracking_number' => $validated['tracking_number'] ?? null,
                'status' => 'generated',
                'generated_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Shipping label generated successfully.',
            'label_id' => $label->id,
            'label_number' => $label->label_number,
            'print_url' => route('admin.orders.shipping-label.print', $order),
        ]);
    }

    public function print(Order $order): View
    {
        $order->load([
            'items',
            'shippingLabel',
        ]);

        abort_unless(
            $order->shippingLabel,
            404,
            'Shipping label not found.'
        );

        return view(
            'admin.orders.shipping-label',
            compact('order')
        );
    }

    protected function generateLabelNumber(): string
    {
        do {
            $number =
                'PG-LBL-' .
                now()->format('Ymd') .
                '-' .
                strtoupper(Str::random(6));

        } while (
            ShippingLabel::query()
                ->where('label_number', $number)
                ->exists()
        );

        return $number;
    }
}
