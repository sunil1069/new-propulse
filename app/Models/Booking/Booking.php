<?php

namespace App\Models\Booking;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Property;
use App\Models\User;
use App\Models\Customer;
use App\Models\Review;
use App\Models\PropertyGallery;

class Booking extends Model
{
    protected $table = 'bookings';
    use HasFactory;

 protected $fillable = [
    'code', 'property_id', 'guest_id', 'request_type', 'status', 'payment_status',
    'cancel_policy', 'checkin_date', 'checkout_date', 'nights', 'guests', 'currency',
    'subtotal_cents', 'total_cents', 'notes', 'deposit_due_cents','extension_amount','extra_guest_fee_cents'
];
    
    public function room() {
        return $this->belongsTo(Room::class);
    }

     public function property() {

        return $this->belongsTo(Property::class, 'property_id');
    }
    public function guest()
    {
        return $this->belongsTo(Customer::class, 'guest_id');
    }
    

    	public function propertyGallery()
	{
		return $this->hasMany(PropertyGallery::class, 'property_id', 'property_id');
	}

    public function reviews()
{
    return $this->hasMany(Review::class, 'booking_id');
}

}
