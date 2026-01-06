<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;

// app/Models/UserPrivacySetting.php
class UserPrivacySetting extends Model
{

   protected $fillable = [
        'user_id',
        'read_receipts',
        'include_listings_in_search',
        'show_home_city_country',
        'show_trip_type',
        'show_length_of_stay',
        'show_booked_services',
    ];

    protected $casts = [
        'read_receipts'            => 'boolean',
        'include_listings_in_search'=> 'boolean',
        'show_home_city_country'   => 'boolean',
        'show_trip_type'           => 'boolean',
        'show_length_of_stay'      => 'boolean',
        'show_booked_services'     => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
}
