<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; // Correct namespace

class Client extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone_number'];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'client_id');
    }

}
