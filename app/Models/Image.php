<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['property_id', 'path'];

    /**
     * Define the relationship with the Property model.
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}

