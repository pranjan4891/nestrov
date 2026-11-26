<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    /**
     * Casts
     */
    protected $casts = [
        'is_active'    => 'boolean',
        'is_featured'  => 'boolean',
        'year_built'   => 'date',
    ];

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'property_type_id',
        'title',
        'slug',
        'description',
        'price',
        'villa_size',
        'property_size',
        'garage_size',
        'bedrooms',
        'bathrooms',
        'year_built',
        'address',
        'latitude',
        'longitude',
        'map_url',
        'is_featured',
        'is_active',
        'listing_status',
        'location_id',
        'country_id',   
        'state_id',     
        'video_file',   
        'youtube_link' 
    ];

    /**
     * Relationships
     */
   public function type()
{
    return $this->belongsTo(PropertyType::class, 'property_type_id');
}

public function images()
{
    return $this->hasMany(PropertyImage::class);
}

public function primaryImage()
{
    return $this->hasOne(PropertyImage::class)
                ->where('is_featured', 1);
}

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'property_amenity');
    }

    public function features()
    {
        return $this->belongsToMany(PropertyFeature::class, 'property_property_feature');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function relatedProperties()
    {
        return $this->belongsToMany(Property::class, 'related_properties', 'property_id', 'related_id');
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
