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
