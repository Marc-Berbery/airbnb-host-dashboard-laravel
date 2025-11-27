<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['conversation_id', 'sender_id', 'message'];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Determine if the sender is the client.
     */
    public function isClient()
    {
        return $this->sender_id === 0;
    }

    /**
     * Determine if the sender is the host.
     */
    public function isHost()
    {
        return $this->sender_id === 1;
    }
}
