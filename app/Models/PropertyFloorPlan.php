<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyFloorPlan extends Model
{
     protected $fillable = [
        'property_id',
        'name',
        'price',
        'file',
    ];

    
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
