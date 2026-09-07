<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingLabel extends Model
{
    protected $fillable = [
        'order_id',
        'shiprocket_order_id',
        'shipment_id',
        'label_number',
        'courier_name',
        'courier_id',
        'tracking_number',
        'status',
        'label_url',
        'tracking_url',
        'pickup_status',
        'rto_status',
        'generated_at',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
            'last_synced_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
