<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactPage extends Model
{
    
    protected $fillable = [
    'banner_image', 'banner_title', 
    'loc1_name', 'loc1_address', 
    'loc2_name', 'loc2_address', 
    'loc3_name', 'loc3_address', 
    'touch_desc', 'phone', 'email', 'main_address'
];
}
