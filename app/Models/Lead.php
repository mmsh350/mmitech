<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'location',
        'devices',
        'total_load',
        'daily_consumption',
        'recommended_inverter',
        'solar_panels',
        'battery',
        'estimated_cost',
        'status',
    ];

    protected $casts = [
        'devices' => 'array',
    ];
}
