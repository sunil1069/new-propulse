<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSection extends Model
{
    protected $fillable = ['section', 'content'];

    protected $casts = [
        'content' => 'array',
    ];
}
