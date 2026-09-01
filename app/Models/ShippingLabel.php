<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingLabel extends Model
{
    protected $fillable = [
        'order_id',
        'label_number',
        'courier_name',
        'tracking_number',
        'shipping_date',
        'label_file',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'shipping_date' => 'datetime',
            'status' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}