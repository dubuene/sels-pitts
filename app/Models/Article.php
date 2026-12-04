<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'published',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRating()
    {
        return $this->ratings()->avg('value');
    }

    public function getRatingCount()
    {
        return $this->ratings()->count();
    }
}
