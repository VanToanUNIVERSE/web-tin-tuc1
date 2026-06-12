<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('category')->latest();

        if ($request->get('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->get('category')) {
            $query->where('category_id', $request->get('category'));
        }

        if ($request->get('status') === 'published') {
            $query->where('is_published', true);
        } elseif ($request->get('status') === 'draft') {
            $query->where('is_published', false);
        }

        $articles   = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'excerpt'     => 'nullable|string|max:500',
            'author'      => 'nullable|string|max:255',
            'image'       => 'nullable|string|max:1000',
            'tags'        => 'nullable|string|max:500',
        ]);

        $slug = Article::generateSlug($request->title);

        Article::create([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'slug'         => $slug,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'image'        => $request->image,
            'author'       => $request->author ?: 'Ban biên tập',
            'tags'         => $request->tags,
            'is_published' => $request->has('is_published'),
            'is_featured'  => $request->has('is_featured'),
            'published_at' => $request->has('is_published') ? Carbon::now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Đã thêm bài viết thành công!');
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'       => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required|string',
            'excerpt'     => 'nullable|string|max:500',
            'author'      => 'nullable|string|max:255',
            'image'       => 'nullable|string|max:1000',
            'tags'        => 'nullable|string|max:500',
        ]);

        $wasPublished  = $article->is_published;
        $nowPublished  = $request->has('is_published');

        $article->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'image'        => $request->image,
            'author'       => $request->author ?: 'Ban biên tập',
            'tags'         => $request->tags,
            'is_published' => $nowPublished,
            'is_featured'  => $request->has('is_featured'),
            'published_at' => (!$wasPublished && $nowPublished) ? Carbon::now() : $article->published_at,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Đã cập nhật bài viết thành công!');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Đã xóa bài viết thành công!');
    }
}
