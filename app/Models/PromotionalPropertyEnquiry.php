<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionalPropertyEnquiry extends Model
{
    protected $table = 'promotional_properties_enquiery';
    protected $fillable = ['promotional_property_id', 'property_slug', 'property_name', 'user_name', 'phone', 'email', 'marketing_consent'];

    protected $casts = [
        'marketing_consent' => 'boolean',
    ];
}
