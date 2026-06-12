<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories       = Category::withCount('publishedArticles')->get();
        $featuredArticle  = Article::published()->featured()->latest('published_at')->with('category')->first();
        $featuredArticles = Article::published()->featured()->latest('published_at')->with('category')->take(4)->get();
        $latestArticles   = Article::published()->latest('published_at')->with('category')->take(9)->get();

        return view('home.index', compact(
            'categories',
            'featuredArticle',
            'featuredArticles',
            'latestArticles'
        ));
    }
}
