<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerSection extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    'banner_image', 
    'hero_title', 
    'btn_text', 
    'btn_link', 
    'team_title', 
    'office_count', 
    'employee_count'
];

    /**
     * Helper to get the banner URL or a default placeholder.
     * Use this in your Blade: <img src="{{ $career->getBanner() }}">
     */
    public function getBanner()
    {
        if ($this->banner_image && file_exists(public_path($this->banner_image))) {
            return asset($this->banner_image);
        }

        // Return a default image if no banner is uploaded
        return asset('assets/images/default-banner.jpg');
    }
}
