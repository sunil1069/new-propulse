<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Amenity;
class PropertyAmenity extends Model
{
    protected $fillable = [
        'property_id','amenity_id'
    ];
	 public function amenity(){
        return $this->belongsTo(Amenity::class,'amenity_id', 'id');
    }
}
