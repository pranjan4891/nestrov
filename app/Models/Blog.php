<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
    'title', 'slug', 'short_description', 'long_description', 
    'image', 'meta_title', 'meta_description', 'meta_keywords'
];

    public function getImageUrlAttribute(): string
    {
        $path = trim((string) $this->image);

        // Normalize paths saved by older upload versions.
        $path = preg_replace('#^(https?://[^/]+/)?#', '', $path);
        $path = ltrim($path, '/');
        $path = preg_replace('#^(?:nestrov/)?(?:public/)?storage/#', '', $path);

        return asset('public/storage/'.ltrim($path, '/'));
    }
}
