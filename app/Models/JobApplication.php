<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'job_opening_id',
        'name',
        'email',
        'phone',
        'resume',
        'message'
    ];


    public function jobOpening()
    {
        return $this->belongsTo(JobOpening::class, 'job_opening_id');
    }
}
