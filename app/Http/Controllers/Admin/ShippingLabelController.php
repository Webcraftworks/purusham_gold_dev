<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ShippingLabel;
use App\Services\Shipping\ShiprocketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RuntimeException;

class ShippingLabelController extends Controller
{
    public function webhook(Request $request): JsonResponse
    {
        $secret = trim((string) config('services.shiprocket.webhook_secret', ''));
        $providedSecret = (string) $request->header('X-Shiprocket-Secret', '');
        if ($secret !== '' && ! hash_equals($secret, $providedSecret)) {
            return response()->json(['success' => false, 'message' => 'Invalid webhook signature.'], 401);
        }

        $payload = $request->all();
        $awb = data_get($payload, 'awb')
            ?: data_get($payload, 'awb_code')
            ?: data_get($payload, 'tracking_data.awb_code');
        $shipmentId = data_get($payload, 'shipment_id')
            ?: data_get($payload, 'shipmentId')
            ?: data_get($payload, 'tracking_data.shipment_id');
        $status = data_get($payload, 'current_status')
            ?: data_get($payload, 'shipment_status')
            ?: data_get($payload, 'status')
            ?: data_get($payload, 'tracking_data.shipment_status');
        $rtoStatus = data_get($payload, 'rto_status')
            ?: data_get($payload, 'rto_status_label')
            ?: data_get($payload, 'tracking_data.rto_status');
        $courierName = data_get($payload, 'courier_name')
            ?: data_get($payload, 'courier_company_name')
            ?: data_get($payload, 'tracking_data.courier_name');
        $trackingUrl = data_get($payload, 'track_url')
            ?: data_get($payload, 'tracking_url')
            ?: data_get($payload, 'tracking_data.track_url');

        if (! $awb && ! $shipmentId) {
            return response()->json(['success' => false, 'message' => 'Webhook payload has no AWB or shipment ID.'], 422);
        }

        $label = ShippingLabel::query()
            ->when($awb, fn ($query) => $query->where('awb_code', $awb))
            ->when(! $awb && $shipmentId, fn ($query) => $query->where('shipment_id', $shipmentId))
            ->first();

        if (! $label) {
            return response()->json(['success' => false, 'message' => 'Shipping label not found.'], 404);
        }

        $label->update([
            'awb_code' => $awb ?: $label->awb_code,
            'tracking_number' => $awb ?: $label->tracking_number,
            'status' => $status ?: $label->status,
            'rto_status' => $rtoStatus ?: $label->rto_status,
            'courier_name' => $courierName ?: $label->courier_name,
            'tracking_url' => $trackingUrl ?: $label->tracking_url,
            'last_synced_at' => now(),
        ]);

        $normalizedStatus = strtolower((string) $status);
        if ($rtoStatus || str_contains($normalizedStatus, 'rto') || str_contains($normalizedStatus, 'return')) {
            $label->update(['rto_status' => $rtoStatus ?: $status]);
        } elseif (str_contains($normalizedStatus, 'delivered')) {
            $order = $label->order()->with('payment')->first();
            $order->update(['status' => 'delivered', 'delivered_at' => now()]);

            if ($order->payment_method === 'cod') {
                $order->update([
                    'payment_status' => 'paid',
                    'cod_amount' => 0,
                ]);

                $order->payment?->update([
                    'amount' => $order->total_amount,
                    'status' => 'paid',
                ]);
            }
        } elseif (str_contains($normalizedStatus, 'shipped') || str_contains($normalizedStatus, 'transit')) {
            $label->order()->update(['status' => 'shipped', 'dispatched_at' => now()]);
        }

        return response()->json(['success' => true]);
    }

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

    public function createShiprocketShipment(Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        try {
            $label = $order->shippingLabel()->firstOrCreate([
                'order_id' => $order->id,
            ], [
                'label_number' => $this->generateLabelNumber(),
                'status' => 'created',
            ]);

            if ($label->shipment_id) {
                return response()->json(['success' => true, 'message' => 'Shiprocket shipment already exists.', 'label' => $label]);
            }

            $shipment = $shiprocket->createShipment($order);
            $label->update([
                ...$shipment,
                'status' => 'shipment_created',
                'last_synced_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Shiprocket shipment created.', 'label' => $label]);
        } catch (RuntimeException $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function assignAwb(Request $request, Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        $validated = $request->validate(['courier_id' => ['nullable', 'integer', 'min:1']]);
        $label = $order->shippingLabel;

        if (! $label?->shipment_id) {
            return response()->json(['success' => false, 'message' => 'Create the Shiprocket shipment first.'], 422);
        }

        try {
            $awb = $shiprocket->assignAwb($label->shipment_id, $validated['courier_id'] ?? null);
            $label->update([...$awb, 'tracking_number' => $awb['awb_code'], 'status' => 'awb_assigned', 'last_synced_at' => now()]);
            return response()->json(['success' => true, 'message' => 'AWB assigned successfully.', 'label' => $label]);
        } catch (RuntimeException $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function generateShiprocketLabel(Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        $label = $order->shippingLabel;
        if (! $label?->shipment_id) {
            return response()->json(['success' => false, 'message' => 'Create the Shiprocket shipment first.'], 422);
        }
        if (! $label->awb_code) {
            return response()->json(['success' => false, 'message' => 'Assign an AWB / courier before generating the label.'], 422);
        }

        try {
            $data = $shiprocket->generateLabel($label->shipment_id);
            $label->update([...$data, 'status' => 'label_generated', 'last_synced_at' => now()]);
            return response()->json(['success' => true, 'message' => 'Shiprocket label generated.', 'label' => $label]);
        } catch (RuntimeException $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function requestPickup(Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        $label = $order->shippingLabel;
        if (! $label?->shipment_id) {
            return response()->json(['success' => false, 'message' => 'Create the Shiprocket shipment first.'], 422);
        }

        try {
            $data = $shiprocket->requestPickup($label->shipment_id);
            $label->update([...$data, 'status' => 'pickup_requested', 'last_synced_at' => now()]);
            return response()->json(['success' => true, 'message' => 'Pickup requested from Shiprocket.', 'label' => $label]);
        } catch (RuntimeException $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function refreshTracking(Order $order, ShiprocketService $shiprocket): JsonResponse
    {
        $label = $order->shippingLabel;
        if (! $label?->awb_code) {
            return response()->json(['success' => false, 'message' => 'Assign AWB before refreshing tracking.'], 422);
        }

        try {
            $tracking = $shiprocket->track($label->awb_code);
            $label->update([
                'status' => $tracking['status'] ?: $label->status,
                'rto_status' => $tracking['rto_status'],
                'tracking_url' => $tracking['tracking_url'] ?: $label->tracking_url,
                'last_synced_at' => now(),
            ]);
            return response()->json(['success' => true, 'message' => 'Tracking refreshed.', 'label' => $label]);
        } catch (RuntimeException $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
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
