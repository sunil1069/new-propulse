<?php
// app/Models/UserSession.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'device_name',
        'browser',
        'platform',
        'is_current',
        'is_trusted',
        'last_activity',
    ];

    protected $casts = [
        'is_current'    => 'boolean',
        'is_trusted'    => 'boolean',
        'last_activity' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
