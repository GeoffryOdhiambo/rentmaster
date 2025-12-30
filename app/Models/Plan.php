<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price_kes',
        'billing_period',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_kes' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
