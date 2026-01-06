<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class UserService extends Model
{
   protected $fillable = [
        'user_id','service_id','service_package_id','no_of_property','start_date','end_date','amount_paid_usd','status',
		'currency','payment_status','stripe_session_id','stripe_payment_intent_id','stripe_response'
   ];
	public function user()        { return $this->belongsTo(User::class); }
    public function service()     { return $this->belongsTo(Service::class); }
    public function package()     { return $this->belongsTo(ServicePackage::class,'service_package_id'); }
    public function property()    { return $this->belongsTo(Property::class); } 
	
	public static function activeFeaturedService(string $userId): ?UserService
	{
		return UserService::query()
        ->where('user_id', $userId)
        ->where('status', 'active')
        ->whereRelation('service', 'name', 'Featured Listing (7 days)')
        ->first();                 
	}
}



