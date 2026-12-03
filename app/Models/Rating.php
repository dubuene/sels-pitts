<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $user_id
 * @property string $site_key
 * @property int $score 1 (turd) to 10 (roses)
 */
class Rating extends Model
{
    protected $fillable = ['user_id', 'site_key', 'score'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
