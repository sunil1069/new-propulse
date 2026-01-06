<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyUtility extends Model
{
    protected $fillable = [
        'property_id','utility_id'
    ];
	public function utility(){
        return $this->belongsTo(Utility::class,'utility_id');
    }
}
