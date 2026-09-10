<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Str;

class ProductBadgeService
{
    public function all(): array
    {
        $stored = Setting::where('key', 'product_badges')->value('value');
        $badges = $stored ? json_decode($stored, true) : null;

        return is_array($badges) && $badges !== []
            ? $badges
            : config('product.badges', []);
    }

    public function add(string $label): array
    {
        $badges = $this->all();
        $value = Str::slug($label, '_');

        $badges[$value] = trim($label);

        Setting::updateOrCreate(
            ['key' => 'product_badges'],
            ['value' => json_encode($badges)]
        );

        return $badges;
    }

    public function remove(string $value): void
    {
        $badges = $this->all();
        unset($badges[$value]);

        Setting::updateOrCreate(
            ['key' => 'product_badges'],
            ['value' => json_encode($badges)]
        );
    }
}
