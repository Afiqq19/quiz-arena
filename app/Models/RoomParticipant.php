<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomParticipant extends Model
{
    protected $fillable = [
        'room_id',
        'user_id',
        'guest_name',
        'score',
        'answered_count',
        'last_answered_at',
        'status',
        'finished_at'
    ];

    protected $casts = [
        'finished_at' => 'datetime',
        'last_answered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
