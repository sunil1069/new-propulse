<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;


class ConversationParticipant extends Model
{
    protected $fillable = [
        'conversation_id', 'user_id', 'role',
        'last_read_message_id', 'last_read_at'
    ];

    public function conversation() {
        return $this->belongsTo(Conversation::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}





?>