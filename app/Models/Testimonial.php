<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'image',
        'rating',
        'review',
        'location',
        'status',
    ];


    protected $casts = [
        'rating' => 'integer',
        'status' => 'boolean',
    ];
}