<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property ;
class Review extends Model
{
    protected $fillable = [
        'property_id',
        'user_id',
        'customer_id',
        'booking_id',
        'rating',
        'review_text',
        'review_date',
        'status',
        'liked_aspects',
        'image_1_path',
        'image_2_path',
        'is_name_public',
    ];

       protected $casts = [
        'review_date'   => 'date',
        'liked_aspects' => 'array',   // JSON → PHP array
        'is_name_public'=> 'boolean',
    ];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function property() {
        return $this->belongsTo(Property::class);
    }

    public function booking() {
        return $this->belongsTo(Booking::class);
    }
}
