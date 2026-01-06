<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'notification_category_id',
        'email',
        'sms',
        'phone_call',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
