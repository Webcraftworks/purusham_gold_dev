<?php

namespace App\Services\Shipping;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ShiprocketService
{
    private ?string $token = null;

    public function isConfigured(): bool
    {
        return filled(config('services.shiprocket.email'))
            && filled(config('services.shiprocket.password'))
            && filled(config('services.shiprocket.pickup_postcode'));
    }

    public function checkServiceability(
        string $deliveryPostcode,
        float $weight = 0.5,
        bool $cod = false
    ): array {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Shiprocket delivery check is not configured yet.');
        }

        $response = Http::timeout(15)
            ->acceptJson()
            ->withToken($this->token())
            ->get($this->url('/courier/serviceability'), [
                'pickup_postcode' => config('services.shiprocket.pickup_postcode'),
                'delivery_postcode' => $deliveryPostcode,
                'weight' => max($weight, 0.1),
                'cod' => $cod ? 1 : 0,
            ]);

        if ($response->failed()) {
            throw new RuntimeException($response->json('message') ?: 'Shiprocket delivery check failed.');
        }

        $couriers = collect($response->json('data.available_courier_companies', []));

        return [
            'serviceable' => $couriers->isNotEmpty(),
            'couriers' => $couriers->map(fn (array $courier): array => [
                'name' => $courier['courier_name'] ?? null,
                'estimated_delivery_days' => $courier['etd'] ?? null,
                'freight_charge' => $courier['freight_charge'] ?? null,
                'cod_available' => (bool) ($courier['cod'] ?? false),
            ])->values()->all(),
        ];
    }

    public function createShipment(\App\Models\Order $order): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Shiprocket is not configured yet.');
        }

        $items = $order->items()->get()->map(fn ($item): array => [
            'name' => $item->product_name,
            'sku' => $item->sku ?: 'PG-' . $item->product_id,
            'units' => (int) $item->quantity,
            'selling_price' => (float) $item->unit_price,
            'discount' => 0,
            'tax' => 0,
            'hsn' => '',
        ])->values()->all();

        $response = $this->request('post', '/orders/create/adhoc', [
            'order_id' => $order->order_number,
            'order_date' => $order->created_at?->format('Y-m-d H:i'),
            'pickup_location' => config('services.shiprocket.pickup_location'),
            'billing_customer_name' => $order->customer_name,
            'billing_last_name' => '',
            'billing_address' => $order->shipping_address,
            'billing_address_2' => $order->shipping_landmark ?: '',
            'billing_city' => $order->shipping_city,
            'billing_pincode' => $order->shipping_pincode,
            'billing_state' => $order->shipping_state,
            'billing_country' => $order->shipping_country ?: 'India',
            'billing_email' => $order->customer_email,
            'billing_phone' => preg_replace('/\D+/', '', $order->customer_mobile),
            'shipping_is_billing' => true,
            'shipping_customer_name' => $order->customer_name,
            'shipping_address' => $order->shipping_address,
            'shipping_address_2' => $order->shipping_landmark ?: '',
            'shipping_city' => $order->shipping_city,
            'shipping_pincode' => $order->shipping_pincode,
            'shipping_state' => $order->shipping_state,
            'shipping_country' => $order->shipping_country ?: 'India',
            'shipping_email' => $order->customer_email,
            'shipping_phone' => preg_replace('/\D+/', '', $order->customer_mobile),
            'order_items' => $items,
            'payment_method' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'sub_total' => (float) $order->subtotal,
            'length' => 10,
            'breadth' => 10,
            'height' => 5,
            'weight' => 0.5,
        ]);

        return [
            'shiprocket_order_id' => (string) ($response['order_id'] ?? $response['orderId'] ?? ''),
            'shipment_id' => (string) ($response['shipment_id'] ?? $response['shipmentId'] ?? ''),
        ];
    }

    public function assignAwb(string $shipmentId, ?int $courierId = null): array
    {
        $payload = ['shipment_id' => $shipmentId];
        if ($courierId) {
            $payload['courier_id'] = $courierId;
        }

        $response = $this->request('post', '/courier/assign/awb', $payload);
        $assigned = $response['response']['data'] ?? $response['data'] ?? $response;

        return [
            'awb_code' => (string) ($assigned['awb_code'] ?? $assigned['awb'] ?? ''),
            'courier_id' => isset($assigned['courier_company_id']) ? (int) $assigned['courier_company_id'] : $courierId,
            'courier_name' => $assigned['courier_name'] ?? null,
        ];
    }

    public function generateLabel(string $shipmentId): array
    {
        $response = $this->request('post', '/courier/generate/label', ['shipment_id' => $shipmentId]);
        return [
            'label_url' => $response['label_url'] ?? $response['labelUrl'] ?? data_get($response, 'response.label_url'),
        ];
    }

    public function requestPickup(string $shipmentId): array
    {
        $response = $this->request('post', '/courier/generate/pickup', ['shipment_id' => $shipmentId]);
        return [
            'pickup_status' => $response['status'] ?? data_get($response, 'response.status') ?? 'requested',
        ];
    }

    public function track(string $awb): array
    {
        $response = $this->request('get', '/courier/track/awb/' . urlencode($awb));
        $tracking = data_get($response, 'tracking_data', $response);
        $shipmentStatus = data_get($tracking, 'shipment_status') ?: data_get($tracking, 'shipment_status_id');

        return [
            'status' => is_scalar($shipmentStatus) ? (string) $shipmentStatus : null,
            'rto_status' => data_get($tracking, 'rto_status'),
            'tracking_url' => data_get($tracking, 'track_url') ?: data_get($tracking, 'tracking_url'),
            'raw' => $response,
        ];
    }

    private function request(string $method, string $path, array $payload = []): array
    {
        $request = Http::timeout(20)->acceptJson()->withToken($this->token());
        $response = $method === 'get'
            ? $request->get($this->url($path), $payload)
            : $request->{$method}($this->url($path), $payload);

        if ($response->failed()) {
            throw new RuntimeException($response->json('message') ?: 'Shiprocket request failed.');
        }

        return $response->json() ?: [];
    }

    private function token(): string
    {
        if ($this->token) {
            return $this->token;
        }

        $response = Http::timeout(15)->acceptJson()->post($this->url('/auth/login'), [
            'email' => config('services.shiprocket.email'),
            'password' => config('services.shiprocket.password'),
        ]);

        if ($response->failed() || ! $response->json('token')) {
            throw new RuntimeException($response->json('message') ?: 'Unable to authenticate with Shiprocket.');
        }

        return $this->token = $response->json('token');
    }

    private function url(string $path): string
    {
        return rtrim(config('services.shiprocket.base_url'), '/') . '/' . ltrim($path, '/');
    }
}
