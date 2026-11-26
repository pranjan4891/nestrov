<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'header_logo',
        'footer_logo',
        'favicon',
        'footer_description',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array', // Casts JSON to PHP Array automatically
    ];
}
