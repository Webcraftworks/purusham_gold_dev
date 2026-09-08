<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $featuredImages = $this->mediaFiles('products/featured', [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ], true);

        $galleryImages = $this->mediaFiles('products/gallery', [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ], false);

        $videos = $this->mediaFiles('products/videos', [
            'mp4',
            'mov',
            'webm',
            'avi',
        ], false);

        DB::transaction(function () use ($featuredImages, $galleryImages, $videos): void {
            for ($index = 1; $index <= 10; $index++) {
                $sku = sprintf('PG-SEED-%03d', $index);
                $slug = sprintf('purusham-gold-demo-product-%02d', $index);

                $product = Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => sprintf('Purusham Gold Demo Product %02d', $index),
                        'short_description' => 'A premium Purusham Gold product for seeded catalogue data.',
                        'description' => 'This demo product is created by the product seeder and uses the existing product media.',
                        'how_to_use' => '<p>Use as directed and store in a clean, dry place.</p>',
                        'badge' => $this->badgeFor($index),
                        'featured_image' => $featuredImages[($index - 1) % count($featuredImages)],
                        'status' => 'active',
                        'authenticity_code' => sprintf('SEED%04d', $index),
                        'sku' => $sku,
                        'meta_title' => sprintf('Purusham Gold Demo Product %02d', $index),
                        'meta_description' => 'Seeded Purusham Gold demo product.',
                        'meta_keywords' => 'gold, jewellery, purusham gold',
                        'robots' => 'index,follow',
                    ]
                );

                $product->variants()->updateOrCreate(
                    ['weight' => '10g'],
                    [
                        'sku' => $sku,
                        'price' => 4999,
                        'cost_price' => 3500,
                        'sale_price' => $index % 2 === 0 ? 4499 : null,
                        'stock' => 10,
                        'cod_available' => true,
                        'cod_advance_amount' => 200,
                    ]
                );

                foreach ($galleryImages as $sortOrder => $image) {
                    $product->images()->updateOrCreate(
                        ['image' => $image],
                        [
                            'alt_text' => $product->name,
                            'sort_order' => $sortOrder,
                            'status' => true,
                        ]
                    );
                }

                foreach ($videos as $sortOrder => $video) {
                    $product->videos()->updateOrCreate(
                        ['video' => $video],
                        [
                            'sort_order' => $sortOrder,
                            'status' => true,
                        ]
                    );
                }
            }
        });

        $this->command?->info('10 seeded products with existing media.');
    }

    private function mediaFiles(string $directory, array $extensions, bool $required = false): array
    {
        $files = collect(Storage::disk('public')->files($directory))
            ->filter(function (string $path) use ($extensions): bool {
                return in_array(
                    strtolower(pathinfo($path, PATHINFO_EXTENSION)),
                    $extensions,
                    true
                );
            })
            ->sort()
            ->values()
            ->all();

        if ($files === [] && $required) {
            throw new RuntimeException("No reusable media found in storage/app/public/{$directory}.");
        }

        return $files;
    }

    private function badgeFor(int $index): ?string
    {
        return match ($index % 4) {
            1 => 'best_seller',
            2 => 'premium',
            3 => 'offer',
            default => null,
        };
    }
}
