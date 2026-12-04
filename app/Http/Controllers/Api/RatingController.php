<?php

namespace App\Http\Controllers\Api;

use App\Models\Rating;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RatingController extends Controller
{
    public function store(Request $request, Article $article): JsonResponse
    {
        $this->authorize('create', Rating::class);

        $validated = $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $rating = Rating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'article_id' => $article->id,
            ],
            [
                'value' => $validated['value'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return response()->json($rating);
    }

    public function destroy(Article $article, Rating $rating): JsonResponse
    {
        $this->authorize('delete', $rating);
        
        if ($rating->article_id !== $article->id) {
            return response()->json(['error' => 'Rating not found'], 404);
        }

        $rating->delete();
        return response()->json(null, 204);
    }
}
