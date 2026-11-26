<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyEnquiry extends Model
{
    protected $fillable = ['property_id', 'name', 'email', 'country_code', 'mobile_no', 'message'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
