<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Customer;
use App\Models\Property;
class PropertyFavorite  extends Model
{
	protected $fillable = ['user_id', 'property_id','guest_token'];

    public function user()
    {
		if (auth()->guard('customer')->check()) {
            return $this->belongsTo(Customer::class, 'user_id');
        }

        return $this->belongsTo(User::class, 'user_id');
   
    }

     public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
    
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
