<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;

// app/Models/UserIdentityDocument.php
class UserIdentityDocument extends Model
{
    protected $fillable = [
        'user_id','type','document_number','photo_path',
        'expiry_date','status',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
