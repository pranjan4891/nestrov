<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyType extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    /**
     * A property type has many properties
     */
    public function properties()
{
    return $this->hasMany(Property::class, 'property_type_id');
}

}
