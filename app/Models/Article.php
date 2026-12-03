<?php

namespace App\Models;

use App\Support\CleanHtml;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $topic
 * @property string|null $site
 * @property string $body
 * @property array<int, array{label: string, url: string}>|null $sources
 * @property string $layout
 * @property int $sort_order
 * @property string $status
 * @property Carbon|null $publish_at
 * @property Carbon|null $expires_at
 * @property string|null $note
 */
class Article extends Model
{
    use SoftDeletes;

    /** Articles per page on the public home page. */
    public const PUBLIC_PER_PAGE = 4;

    public const LAYOUTS = ['full' => 'Full width', 'half' => 'Half width'];

    protected $fillable = [
        'user_id', 'title', 'slug', 'topic', 'site', 'body', 'sources', 'layout',
        'sort_order', 'status', 'publish_at', 'expires_at', 'note',
    ];

    protected function casts(): array
    {
        return [
            'sources' => 'array',
            'publish_at' => 'datetime',
            'expires_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Whatever path writes a body, it is cleaned before it reaches the database.
        static::saving(function (Article $article) {
            $article->body = CleanHtml::clean($article->body);
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Articles the public page may show right now. */
    public function scopeLive(Builder $query): void
    {
        $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->newestFirst();
    }

    /** Newest first: by go-live time, or creation time when none is set. */
    public function scopeNewestFirst(Builder $query): void
    {
        $query->orderByRaw('coalesce(publish_at, created_at) desc')->orderByDesc('id');
    }

    /** draft | scheduled | live | expired */
    public function state(): string
    {
        if ($this->status !== 'published') {
            return 'draft';
        }
        if ($this->expires_at && $this->expires_at->lte(now())) {
            return 'expired';
        }
        if ($this->publish_at && $this->publish_at->gt(now())) {
            return 'scheduled';
        }

        return 'live';
    }

    /** Rough reading time at 220 words per minute. */
    public function readMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 220));
    }

    public function excerpt(int $limit = 150): string
    {
        return str(strip_tags($this->body))->squish()->limit($limit)->toString();
    }
}
