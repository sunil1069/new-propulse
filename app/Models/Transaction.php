<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Booking\Booking;
class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'booking_id',
        'provider',
        'type',
        'direction',
        'amount_cents',
        'currency',
        'status',
        'stripe_payment_intent_id',
        'stripe_charge_id',
        'stripe_refund_id',
        'stripe_customer_id',
        'stripe_payment_method_id',
        'idempotency_key',
        'raw_response',
    ];

    protected $casts = [
        'raw_response' => 'array',
    ];

    /**
     * Relationship: each transaction belongs to a booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
