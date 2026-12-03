<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Imports the articles from config/ai_articles.php so the dashboard starts with real content. */
class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('ai_articles') as $i => $a) {
            Article::updateOrCreate(['slug' => Str::slug($a['title'])], [
                'title' => $a['title'],
                'topic' => $a['topic'],
                'body' => collect($a['paras'])->map(fn ($p) => '<p>'.e($p).'</p>')->implode(''),
                'sources' => collect($a['sources'])->map(fn ($s) => ['label' => $s[0], 'url' => $s[1]])->all(),
                'layout' => $i === 0 ? 'full' : 'half',
                'publish_at' => now()->subMinutes(count(config('ai_articles')) - $i), // config order is oldest first, so the last entry is the newest
                'status' => 'published',
            ]);
        }
    }
}
