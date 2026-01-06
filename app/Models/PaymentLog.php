<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    protected $fillable = [
        'user_id',
        'gateway',
        'payment_status',
        'currency',
        'amount',
        'transaction_id',
        'payment_intent_id',
        'request_payload',
        'response_payload',
        'failure_reason',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
    ];
}