<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Article::where('published', true)
                ->orderBy('created_at', 'desc')
                ->get()
        );
    }

    public function show(Article $article): JsonResponse
    {
        if (!$article->published) {
            return response()->json(['error' => 'Article not found'], 404);
        }
        return response()->json($article->load('ratings'));
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:articles',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'published' => 'boolean',
        ]);

        return response()->json(Article::create($validated), 201);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
            'excerpt' => 'nullable|string',
            'published' => 'boolean',
        ]);

        $article->update($validated);
        return response()->json($article);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);
        $article->delete();
        return response()->json(null, 204);
    }
}
