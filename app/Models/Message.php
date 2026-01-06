<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;


class Message extends Model
{
    protected $fillable = [
        'conversation_id', 'attachment', 'sender_id', 'body', 'message_type', 'sent_at','sender_type','original_name',
    ];

    public function conversation() {
        return $this->belongsTo(Conversation::class);
    }

    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }
}





?>