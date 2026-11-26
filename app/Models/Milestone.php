<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    protected $fillable = [
        'title', 'description',
        'text1', 'number1',
        'text2', 'number2',
        'text3', 'number3',
        'text4', 'number4',
    ];
}
