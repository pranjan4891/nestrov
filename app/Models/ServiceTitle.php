<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTitle extends Model
{
    protected $fillable = [
        'main_title',
        'description',
        'highlight_text',
    ];
}

