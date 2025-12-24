<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function itinerary()
    {
        return $this->hasMany(QuotationItinerary::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }
}
