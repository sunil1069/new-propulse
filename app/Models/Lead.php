<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'property_id','name','phone_number','email','message','contact_preference','type','scheduled_time','scheduled_date',
		'status','comment','user_id','agent_accepted','agent_ip','accept_date_time','mobile_code'
    ];
	public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
}
