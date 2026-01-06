<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

use DB;
class Admin extends Authenticatable
{

   protected $table = 'users';

     protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'user_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

}
