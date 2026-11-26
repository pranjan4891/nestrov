<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    // Allow these fields to be mass assigned
    protected $fillable = [
        'name',
        'avatar',
        'message',
        'rating'
    ];
}
