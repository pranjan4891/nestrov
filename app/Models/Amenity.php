<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    protected $fillable = [
        'name',
        'category',
        'image_path',
        'video_file',   
        'youtube_link',
    ];

    /**
     * Amenity belongs to many properties
     */
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'property_amenity');
    }
}
