<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['articles', 'publishedArticles'])->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
            'color'       => 'required|in:pink,teal,lavender,peach,ochre',
            'icon'        => 'nullable|string|max:10',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'color'       => $request->color,
            'icon'        => $request->icon ?: '📰',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Đã thêm chủ đề thành công!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'color'       => 'required|in:pink,teal,lavender,peach,ochre',
            'icon'        => 'nullable|string|max:10',
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
            'color'       => $request->color,
            'icon'        => $request->icon ?: $category->icon,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật chủ đề thành công!');
    }

    public function destroy(Category $category)
    {
        if ($category->articles()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Không thể xóa chủ đề đang có bài viết! Hãy chuyển bài viết sang chủ đề khác trước.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Đã xóa chủ đề thành công!');
    }
}
