<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(string $slug)
    {
        $article = Article::published()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        // Increment views
        $article->incrementViews();

        $relatedArticles = $article->relatedArticles(4);

        $popularArticles = Article::published()
            ->orderBy('views', 'desc')
            ->with('category')
            ->take(5)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles', 'popularArticles'));
    }
}
