<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name','description','price_ugx','price_usd','billing_cycle','is_optional','category','duration_value','duration_unit'
    ];

    // Accessor (optional) – “UGX 1,200,000”
    public function getPriceUgxFormattedAttribute(): string
    {
        return 'UGX '.number_format($this->price_ugx, 0);
    }
	public function packages()
	{
		return $this->belongsToMany(ServicePackage::class, 'package_service');
	}
	public function purchases()
	{
		return $this->hasMany(UserService::class);
	}
	
	
    public function userServices(){ return $this->hasMany(UserService::class); }
}
