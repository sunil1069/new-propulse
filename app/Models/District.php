<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = ['name', 'country_id'];
	
	public function country()
	{
		return $this->belongsTo(Country::class);
	}
}
