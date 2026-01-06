<?php

namespace App\Models;
use App\Models\Property;
use App\Models\Booking\Booking;
use Illuminate\Database\Eloquent\Model;

class PropertyGallery extends Model
{
	protected $table = 'property_galleries';
    protected $fillable = [
        'property_id','images','featured_image'
    ];

    public function property()
{
    return $this->belongsTo(Property::class, 'property_id', 'id');
}

    public function booking()
{
    return $this->belongsTo(Booking::class, 'property_id');
}
}
