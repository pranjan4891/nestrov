<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Location extends Model
{
    use SoftDeletes; 

    // country_id aur state_id add kiya
    protected $fillable = ['country_id', 'state_id', 'name', 'slug', 'is_active'];
    protected $dates = ['deleted_at']; 

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($location) {
            $location->slug = Str::slug($location->name);
        });
    }

    // Relationships
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}