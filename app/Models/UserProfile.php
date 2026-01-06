<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;


// app/Models/UserProfile.php
class UserProfile extends Model
{
   protected $fillable = [
        'user_id',
        'legal_name',
        'preferred_first_name',
        'email',
        'phone_country_code',
        'phone_number',
        'avatar_path',
        'country',
        'district',
        'city',
        'zipcode',
        'address_line',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}





?>