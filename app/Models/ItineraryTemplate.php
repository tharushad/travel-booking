<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItineraryTemplate extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'itinerary_data' => 'array',
    ];
}
