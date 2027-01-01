<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;

class WhatsAppOrder
{
    public const SETTING_KEY = 'whatsapp_number';

    /** Used until a number is saved in Admin > Settings. */
    public const DEFAULT_NUMBER = '918976453212';

    /** Digits only, with country code, as wa.me expects. */
    public static function number(): string
    {
        return once(fn () => self::normalize(
            Setting::where('key', self::SETTING_KEY)->value('value')
        ) ?? self::DEFAULT_NUMBER);
    }

    /** Returns null when the input is not a usable phone number. */
    public static function normalize(?string $number): ?string
    {
        $digits = ltrim(preg_replace('/\D/', '', (string) $number), '0');

        // A plain 10-digit number is treated as Indian.
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        return strlen($digits) >= 11 && strlen($digits) <= 15 ? $digits : null;
    }

    public static function displayNumber(): string
    {
        $number = self::number();

        return preg_match('/^91(\d{5})(\d{5})$/', $number, $parts)
            ? "+91 {$parts[1]} {$parts[2]}"
            : '+' . $number;
    }

    public static function url(string $message = 'Hi Purusham Gold, I want to place an order.'): string
    {
        return 'https://wa.me/' . self::number() . '?text=' . rawurlencode(__($message));
    }

    public static function productUrl(Product $product, ?ProductVariant $variant = null): string
    {
        $soldOut = self::isSoldOut($product);

        $lines = [
            $soldOut
                ? __('Hi Purusham Gold, when will this product be available?')
                : __('Hi Purusham Gold, I want to order:'),
            '',
            '*' . $product->name . '*',
        ];

        if ($variant) {
            if (filled($variant->weight)) {
                $lines[] = __('Pack') . ': ' . $variant->weight;
            }

            $lines[] = __('Price') . ': ₹' . number_format(self::price($variant), 2);
        }

        if (! $soldOut) {
            $lines[] = __('Quantity') . ': 1';
        }

        $lines[] = '';
        $lines[] = route('products.show', $product->slug);

        return self::url(implode("\n", $lines));
    }

    public static function price(ProductVariant $variant): float
    {
        $price = (float) $variant->price;
        $sale = (float) $variant->sale_price;

        return $sale > 0 && $sale < $price ? $sale : $price;
    }

    /** Enquiry-only products never tracked stock on the website. */
    public static function isSoldOut(Product $product): bool
    {
        return ! $product->enquiry_only && $product->variants->sum('stock') <= 0;
    }
}
