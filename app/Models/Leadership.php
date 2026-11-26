<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leadership extends Model
{
    use HasFactory;

    protected $fillable = [
        'heading', 'description',
        'image1', 'name1', 'designation1',
        'image2', 'name2', 'designation2'
    ];
}
