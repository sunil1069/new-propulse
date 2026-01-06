<?php

namespace App\Models\Booking;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'type',
        'price',
        'is_available',
        'photo'
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
    
    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
