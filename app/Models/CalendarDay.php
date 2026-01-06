<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class CalendarDay extends Model
{
    use HasFactory;
    protected $fillable = [
    'property_id',
    'date',
    'price_cents',
    'min_nights',
    'max_nights',
    'is_blocked',
    'inventory_override',
    'blocked_reason',
];

public $timestamps = true;
}
