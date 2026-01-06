<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAdvertisement extends Model
{
    protected $fillable = ['type','device','size','price_usd','billing_cycle','duration_unit','duration_value'];
	public function userServices(){ return $this->hasMany(UserService::class); }
}
