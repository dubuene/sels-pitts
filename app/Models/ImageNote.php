<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $file
 * @property string|null $comment
 * @property bool $ai
 */
class ImageNote extends Model
{
    protected $fillable = ['file', 'comment', 'ai'];

    protected function casts(): array
    {
        return ['ai' => 'boolean'];
    }
}
