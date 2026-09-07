<?php

namespace App\Services\Order;

use App\Mail\OrderConfirmationMail;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OrderConfirmationNotifier
{
    public function send(Order $order): void
    {
        $order->loadMissing(['items', 'payment']);

        try {
            $adminEmails = Admin::query()
                ->where('status', true)
                ->whereNotNull('email')
                ->pluck('email')
                ->filter()
                ->values()
                ->all();

            Mail::to($order->customer_email)
                ->bcc($adminEmails)
                ->send(new OrderConfirmationMail($order));
        } catch (Throwable $exception) {
            Log::error('Order confirmation email failed.', [
                'order_id' => $order->id,
                'error' => $exception->getMessage(),
            ]);
        }

        $recipients = collect([$order->customer_mobile])
            ->merge(Admin::query()->where('status', true)->pluck('phone'))
            ->filter()
            ->map(fn (string $phone): string => $this->normalizePhone($phone))
            ->filter()
            ->unique()
            ->values();

        foreach ($recipients as $phone) {
            try {
                $this->sendWhatsApp($order, $phone);
            } catch (Throwable $exception) {
                Log::error('Order confirmation WhatsApp failed.', [
                    'order_id' => $order->id,
                    'phone' => $phone,
                    'error' => $exception->getMessage(),
                ]);
            }
        }
    }

    private function sendWhatsApp(Order $order, string $phone): void
    {
        $endpoint = trim((string) (Setting::where('key', 'wati_endpoint')->value('value') ?: config('services.wati.endpoint')));
        $token = trim((string) (Setting::where('key', 'wati_token')->value('value') ?: config('services.wati.token')));
        $template = trim((string) (Setting::where('key', 'wati_template')->value('value') ?: config('services.wati.template')));

        if ($endpoint === '' || $token === '' || $template === '') {
            return;
        }

        $url = rtrim($endpoint, '/');
        if (! str_ends_with($url, '/sendTemplateMessage')) {
            $url .= '/sendTemplateMessage';
        }

        Http::timeout(15)
            ->withToken($token)
            ->acceptJson()
            ->post($url, [
                'whatsappNumber' => $phone,
                'template_name' => $template,
                'broadcast_name' => 'order_confirmation',
                'parameters' => [
                    ['name' => 'customer_name', 'value' => $order->customer_name],
                    ['name' => 'order_number', 'value' => $order->order_number],
                    ['name' => 'total_amount', 'value' => number_format((float) $order->total_amount, 2)],
                ],
            ])
            ->throw();
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (strlen($digits) === 10) {
            return '91' . $digits;
        }

        return ltrim($digits, '+');
    }
}
