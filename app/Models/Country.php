<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Country extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'dial_code', 'currency_code', 'currency_symbol', 'is_active'];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($country) {
            $country->slug = Str::slug($country->name);
        });
    }

    // Relationship with States
    public function states()
    {
        return $this->hasMany(State::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
