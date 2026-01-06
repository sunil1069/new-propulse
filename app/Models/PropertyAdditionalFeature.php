<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AdditionalFeature;
class PropertyAdditionalFeature extends Model
{
    protected $fillable = [
        'property_id','features_id'
    ];
	public function feature(){
        return $this->belongsTo(AdditionalFeature::class,'features_id');
    }
}
