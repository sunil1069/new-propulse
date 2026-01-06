<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLocationService extends Model
{
     protected $fillable = [
        'property_id',
        'name',
        'type',
        'distance',
    ];

    /**
     * Get the property that owns this location service.
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
