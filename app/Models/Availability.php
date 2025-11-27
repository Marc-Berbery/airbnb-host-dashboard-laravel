<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $fillable = ['property_id', 'date', 'status'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
