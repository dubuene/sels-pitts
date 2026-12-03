<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RatingController extends Controller
{
    /** Site keys are the slugs of the titles in config/ai_sites.php. */
    public static function siteKeys(): array
    {
        return collect(config('ai_sites'))->map(fn ($s) => Str::slug($s['title']))->all();
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'site' => ['required', 'string', Rule::in(self::siteKeys())],
            'score' => ['required', 'integer', 'between:1,10'],
        ]);

        Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'site_key' => $data['site']],
            ['score' => $data['score']],
        );

        return response()->json(self::summary($data['site']));
    }

    public function reset(Request $request): JsonResponse
    {
        Rating::where('user_id', $request->user()->id)->delete();

        return response()->json(['ok' => true]);
    }

    /** @return array{avg: float|null, votes: int} */
    public static function summary(string $key): array
    {
        $q = Rating::where('site_key', $key);

        return ['avg' => $q->count() ? round((float) $q->avg('score'), 1) : null, 'votes' => $q->count()];
    }
}
