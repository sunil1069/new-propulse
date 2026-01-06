<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    protected $fillable = ['name','inclusions','price_ugx','price_usd','billing_cycle','duration_unit','duration_value'
    ];
	
	public function services() { return $this->belongsToMany(Service::class); }
    public function userServices(){ return $this->hasMany(UserService::class); }
}



