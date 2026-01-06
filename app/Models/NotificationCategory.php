<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;

// app/Models/UserPrivacySetting.php
class NotificationCategory extends Model
{
    protected $fillable = [
        'key','name'
    ];

    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
