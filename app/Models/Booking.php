<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = ['property_id', 'client_id', 'start_date', 'end_date', 'status'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    
    // Define the relationship with the Property model
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // Define the relationship with the Client model
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Define the relationship with the User (Host) model via the Property model
    public function user()
    {
        return $this->hasOneThrough(
            User::class,         // Final related model (User)
            Property::class,     // Intermediate model (Property)
            'id',                // Foreign key on Property table (Property.id)
            'id',                // Foreign key on User table (User.id)
            'property_id',       // Local key on Booking table (Booking.property_id)
            'user_id'            // Local key on Property table (Property.user_id)
        );
    }



}
