<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'full_name',
        'agency_company',
        'national_id',
        'company_reg_no',
        'phone_number',
        'office_address',
        'years_of_experience',
        'image',
    ];
}
