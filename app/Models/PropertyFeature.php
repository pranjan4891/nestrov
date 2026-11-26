<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyFeature extends Model
{
    protected $fillable = [
        'name',
        'icon_class',
         'icon_image',
    ];

    /**
     * Feature belongs to many properties
     */
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'property_property_feature');
    }
}
