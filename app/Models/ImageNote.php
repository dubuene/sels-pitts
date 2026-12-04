<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageNote extends Model
{
    protected $fillable = [
        'image_url',
        'note',
        'x',
        'y',
        'user_id',
    ];

    protected $casts = [
        'x' => 'float',
        'y' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
