<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles'     => Article::count(),
            'published_articles' => Article::published()->count(),
            'draft_articles'     => Article::where('is_published', false)->count(),
            'total_categories'   => Category::count(),
            'total_views'        => Article::sum('views'),
            'total_contacts'     => Contact::count(),
            'unread_contacts'    => Contact::where('is_read', false)->count(),
            'featured_articles'  => Article::featured()->count(),
        ];

        $latestArticles  = Article::with('category')->latest()->take(8)->get();
        $popularArticles = Article::with('category')->orderBy('views', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArticles', 'popularArticles'));
    }
}
