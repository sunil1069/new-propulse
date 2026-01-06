<?php
// app/Models/UserSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPaymentSetting extends Model
{
    protected $fillable = [
        'user_id',
        'service_fee_mode',
        'last_gift_card_code',
        'last_coupon_code',
        'default_payout_method_id',
    ];

    protected $casts = [
        'default_payout_method_id' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
