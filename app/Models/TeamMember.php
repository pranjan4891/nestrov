<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'team_section_id',
        'name',
        'designation',
        'image',
    ];

    public function section()
    {
        return $this->belongsTo(TeamSection::class, 'team_section_id');
    }
}
