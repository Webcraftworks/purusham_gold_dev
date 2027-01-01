<?php

namespace App\Support;

class Translate
{
    /**
     * Translate text that was typed in the admin panel. Text without a Hindi
     * entry in lang/hi.json is shown as it was written.
     */
    public static function text(?string $text): string
    {
        $text = trim((string) $text);
        $key = preg_replace('/\s+/u', ' ', $text);
        $lines = trans()->getLoader()->load(app()->getLocale(), '*', '*');

        return $lines[$key] ?? $text;
    }
}
