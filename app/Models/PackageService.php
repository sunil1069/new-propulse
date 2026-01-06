<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageService extends Model
{
    protected $fillable = ['service_package_id','service_id'];
	
	public function services()
	{
		return $this->belongsToMany(Service::class, 'package_service');
	}
}
