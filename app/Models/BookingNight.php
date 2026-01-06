<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingNight extends Model
{
   protected $fillable = [
    'booking_id',
    'property_id',
    'date',
    'unit_no',
    'price_cents',
    'status',
];
}
