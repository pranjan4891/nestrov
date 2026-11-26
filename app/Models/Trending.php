<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trending extends Model
{
    protected $fillable = ['title', 'description', 'property_id'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}