<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'how_to_use',
        'badge',
        'enquiry_only',
        'featured_image',
        'status',
        'authenticity_code',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'robots',
        'sku',
    ];

    protected $casts = [
        'enquiry_only' => 'boolean',
    ];


    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(ProductVideo::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(ProductFaq::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getAuthenticityUrlAttribute(): string
    {
        return route('products.verify', $this->authenticity_code);
    }

    public function getBadgeLabelAttribute(): ?string
    {
        return $this->badge
            ? app(\App\Services\ProductBadgeService::class)->all()[$this->badge] ?? null
            : null;
    }
}
