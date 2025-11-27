<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'properties';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'name',
        'location',
        'latitude',
        'longitude',
        'description',
        'price',
        'cleaning_fee',
        'security_deposit',
        'amenities',
        'pet_friendly',
        'smoking_allowed',
        'cancellation_policy',
        'max_guests',
        'type',
        'space', 
        'auto_approve',
    ];
    

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'cleaning_fee' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'price' => 'decimal:2',
        'pet_friendly' => 'boolean',
        'smoking_allowed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'space' => 'decimal:2',
    ];

    /**
     * The relationships to always include.
     *
     * You can define eager loading of related models here if needed.
     */
    protected $with = [];

    /**
     * Define the relationship with the user who owns the property.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'property_id');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'property_id');
    }

}
