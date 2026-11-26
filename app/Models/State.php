<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class State extends Model
{
    use SoftDeletes;

    protected $fillable = ['country_id', 'name', 'slug', 'is_active'];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($state) {
            $state->slug = Str::slug($state->name);
        });
    }

    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

   
    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}