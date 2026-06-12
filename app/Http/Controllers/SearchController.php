<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query          = $request->get('q', '');
        $categoryFilter = $request->get('category');

        $articles = collect();
        $categories = collect();

        if ($query) {
            $articlesQuery = Article::published()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%")
                      ->orWhere('excerpt', 'like', "%{$query}%")
                      ->orWhere('tags', 'like', "%{$query}%");
                })
                ->with('category')
                ->latest('published_at');

            if ($categoryFilter) {
                $articlesQuery->where('category_id', $categoryFilter);
            }

            $articles   = $articlesQuery->paginate(12)->withQueryString();
            $categories = Category::whereHas('publishedArticles', function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })->get();
        }

        return view('search.index', compact('articles', 'query', 'categoryFilter', 'categories'));
    }
}
