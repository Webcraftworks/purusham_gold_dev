<?php

namespace App\Services\Shipping;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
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

        $cacheKey = 'shiprocket:serviceability:' . md5(implode('|', [
            $deliveryPostcode,
            number_format(max($weight, 0.1), 2, '.', ''),
            $cod ? '1' : '0',
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($deliveryPostcode, $weight, $cod): array {
        $response = Http::connectTimeout(3)->timeout(6)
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
        });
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
        $phone = preg_replace('/\D+/', '', (string) $order->customer_mobile);
        $phone = substr($phone, -10);

        $response = $this->request('post', '/orders/create/adhoc', [
            'order_id' => $order->order_number,
            'order_date' => $order->created_at?->format('Y-m-d H:i'),
            'pickup_location' => config('services.shiprocket.pickup_location'),
            'billing_customer_name' => $order->customer_name,
            'billing_last_name' => '-',
            'billing_address' => $order->shipping_address,
            'billing_address_2' => $order->shipping_landmark ?: '-',
            'billing_city' => $order->shipping_city,
            'billing_pincode' => $order->shipping_pincode,
            'billing_state' => $order->shipping_state,
            'billing_country' => $order->shipping_country ?: 'India',
            'billing_email' => $order->customer_email,
            'billing_phone' => $phone,
            'shipping_is_billing' => true,
            'shipping_customer_name' => $order->customer_name,
            'shipping_last_name' => '-',
            'shipping_address' => $order->shipping_address,
            'shipping_address_2' => $order->shipping_landmark ?: '-',
            'shipping_city' => $order->shipping_city,
            'shipping_pincode' => $order->shipping_pincode,
            'shipping_state' => $order->shipping_state,
            'shipping_country' => $order->shipping_country ?: 'India',
            'shipping_email' => $order->customer_email,
            'shipping_phone' => $phone,
            'order_items' => $items,
            'payment_method' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'sub_total' => (float) $order->subtotal,
            'length' => 10,
            'breadth' => 10,
            'height' => 5,
            'weight' => 0.5,
        ]);
        $shiprocketOrderId = data_get($response, 'order_id')
            ?: data_get($response, 'orderId')
            ?: data_get($response, 'data.order_id')
            ?: data_get($response, 'data.orderId');
        $shipmentId = data_get($response, 'shipment_id')
            ?: data_get($response, 'shipmentId')
            ?: data_get($response, 'data.shipment_id')
            ?: data_get($response, 'data.shipmentId');

        if (! $shiprocketOrderId || ! $shipmentId) {
            throw new RuntimeException('Shiprocket created the request without returning order or shipment IDs. Please retry once.');
        }

        return [
            'shiprocket_order_id' => (string) $shiprocketOrderId,
            'shipment_id' => (string) $shipmentId,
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
        $awbCode = $assigned['awb_code'] ?? $assigned['awb'] ?? '';
        $awbError = $assigned['awb_assign_error'] ?? $response['message'] ?? null;

        if (! $awbCode) {
            throw new RuntimeException($awbError ?: 'Shiprocket could not assign an AWB.');
        }

        return [
            'awb_code' => (string) $awbCode,
            'courier_id' => isset($assigned['courier_company_id']) ? (int) $assigned['courier_company_id'] : $courierId,
            'courier_name' => $assigned['courier_name'] ?? null,
        ];
    }

    public function generateLabel(string $shipmentId): array
    {
        $response = $this->request('post', '/courier/generate/label', ['shipment_id' => $shipmentId]);
        $labelUrl = data_get($response, 'label_url')
            ?: data_get($response, 'labelUrl')
            ?: data_get($response, 'data.label_url')
            ?: data_get($response, 'data.labelUrl')
            ?: data_get($response, 'response.label_url')
            ?: data_get($response, 'response.data.label_url');

        if (! $labelUrl) {
            throw new RuntimeException(data_get($response, 'response') ?: 'Shiprocket could not generate the label. Assign an AWB first.');
        }

        return [
            'label_url' => $labelUrl,
            'generated_at' => $labelUrl ? now() : null,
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
        $request = Http::connectTimeout(3)->timeout(10)->acceptJson()->withToken($this->token());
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

        $token = Cache::remember('shiprocket:token', now()->addMinutes(45), function () {
            $response = Http::connectTimeout(3)->timeout(6)->acceptJson()->post($this->url('/auth/login'), [
                'email' => config('services.shiprocket.email'),
                'password' => config('services.shiprocket.password'),
            ]);

            if ($response->failed() || ! $response->json('token')) {
                throw new RuntimeException($response->json('message') ?: 'Unable to authenticate with Shiprocket.');
            }

            return $response->json('token');
        });

        return $this->token = $token;
    }

    private function url(string $path): string
    {
        return rtrim(config('services.shiprocket.base_url'), '/') . '/' . ltrim($path, '/');
    }
}
