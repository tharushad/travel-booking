<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }

    public function transportRequests()
    {
        return $this->hasMany(TransportRequest::class);
    }

    public function financialRecords()
    {
        return $this->hasMany(FinancialRecord::class);
    }
}
