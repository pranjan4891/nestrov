<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamSection extends Model
{
    protected $fillable = [
        'title',
        'description',
    ];

    // Optional: relationship with team members
    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
}
