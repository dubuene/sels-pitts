<?php

namespace App\Support;

use App\Models\ImageNote;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

/** The pictures in public/images/gallery, with the admin's comments and AI labels. */
class Gallery
{
    /** How many pictures are sprinkled through the home page. */
    public const FEATURED = 7;

    /** @return Collection<int, string> filenames */
    public static function files(): Collection
    {
        $dir = public_path('images/gallery');

        if (! is_dir($dir)) {
            return collect();
        }

        return collect(File::files($dir))->map(fn ($f) => $f->getFilename())->sort(SORT_NATURAL)->values();
    }

    /** @return array{file: string, url: string, ai: bool, comment: string|null} */
    public static function item(string $file, ?Collection $notes = null): array
    {
        $note = ($notes ?? ImageNote::all()->keyBy('file'))->get($file);

        return [
            'file' => $file,
            'url' => asset('images/gallery/'.$file),
            'ai' => $note?->ai ?? true,
            'comment' => filled($note?->comment) ? $note->comment : null,
        ];
    }

    /** @return Collection<int, array> every picture as an item */
    public static function all(): Collection
    {
        $notes = ImageNote::all()->keyBy('file');

        return self::files()->map(fn ($f) => self::item($f, $notes));
    }

    /** The pictures featured on the home page. Stable for a whole day so it does not reshuffle on every refresh. */
    public static function featuredFiles(int $count = self::FEATURED): Collection
    {
        $day = now()->format('Y-m-d');

        // Only AI-generated pictures are featured; real photos and third-party graphics stay out of the spreads.
        $notAi = ImageNote::where('ai', false)->pluck('file');

        // Order by a hash of the day plus the filename: looks random, but is identical on every request that day.
        return self::files()
            ->reject(fn ($file) => $notAi->contains($file))
            ->sortBy(fn ($file) => crc32($day.'|'.$file))
            ->take($count)->values();
    }
}
