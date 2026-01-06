<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
        'preferred_language',
        'preferred_currency',
        'time_zone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
