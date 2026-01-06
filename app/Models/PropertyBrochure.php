<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyBrochure extends Model
{
     protected $fillable = [
        'property_id',
        'image',
    ];

    // Relationship to Property
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
