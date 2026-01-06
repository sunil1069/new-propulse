<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use DB;


class Conversation extends Model
{
    protected $fillable = [
        'property_id', 'booking_id', 'created_by',
        'type', 'subject', 'status', 'last_message_id', 'last_message_at','created_by_type'
    ];

    public function participants() {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function messages() {
        return $this->hasMany(Message::class);
    }

    public function lastMessage() {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function scopeBetweenUsers($query, $id1, $type1, $id2, $type2)
{
    return $query
        ->whereHas('participants', function ($q) use ($id1, $type1) {
            $q->where('user_id', $id1)
              ->where('user_type', $type1);
        })
        ->whereHas('participants', function ($q) use ($id2, $type2) {
            $q->where('user_id', $id2)
              ->where('user_type', $type2);
        });
}
}




?>