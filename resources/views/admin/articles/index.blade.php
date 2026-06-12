@extends('layouts.admin')

@section('title', 'Quản lý bài viết')
@section('page_title', 'Quản lý bài viết')

@section('content')

{{-- Toolbar --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-lg);flex-wrap:wrap;gap:var(--space-sm);">
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <form action="{{ route('admin.articles.index') }}" method="GET" id="filter-form"
              style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
            <input type="text" name="search" class="admin-form-control" style="width:220px;"
                   placeholder="🔍 Tìm bài viết..." value="{{ request('search') }}" id="admin-search">
            <select name="category" class="admin-form-control" style="width:160px;" id="admin-cat-filter">
                <option value="">Tất cả chủ đề</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <select name="status" class="admin-form-control" style="width:140px;" id="admin-status-filter">
                <option value="">Tất cả</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>✅ Đã đăng</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>⏸ Nháp</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm" id="filter-submit">Lọc</button>
            @if (request()->anyFilled(['search','category','status']))
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm" id="filter-reset">✕ Xóa lọc</a>
            @endif
        </form>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary" id="btn-add-article">
        + Thêm bài viết
    </a>
</div>

{{-- Table --}}
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <span class="admin-table-title">📝 Danh sách bài viết ({{ $articles->total() }})</span>
    </div>

    @if ($articles->count() > 0)
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">Ảnh</th>
                    <th>Tiêu đề</th>
                    <th style="width:120px;">Chủ đề</th>
                    <th style="width:80px;">Lượt đọc</th>
                    <th style="width:110px;">Trạng thái</th>
                    <th style="width:100px;">Ngày đăng</th>
                    <th style="width:130px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>
                            <img src="{{ $article->image_url }}" alt=""
                                 class="admin-table-img" loading="lazy">
                        </td>
                        <td>
                            <div class="admin-table-title-text">{{ $article->title }}</div>
                            <div style="font-size:12px;color:#64748b;margin-top:2px;">
                                👤 {{ $article->author }}
                                @if ($article->is_featured)
                                    &nbsp;<span class="status-badge status-featured">⭐ Nổi bật</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $article->category->color }}">
                                {{ $article->category->icon }} {{ $article->category->name }}
                            </span>
                        </td>
                        <td>{{ number_format($article->views) }}</td>
                        <td>
                            @if ($article->is_published)
                                <span class="status-badge status-published">✅ Đã đăng</span>
                            @else
                                <span class="status-badge status-draft">⏸ Nháp</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:#64748b;">
                            {{ $article->published_at ? $article->published_at->format('d/m/Y') : ($article->created_at->format('d/m/Y')) }}
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                <a href="{{ route('article.show', $article->slug) }}" target="_blank"
                                   class="btn btn-secondary btn-sm" id="view-article-{{ $article->id }}"
                                   title="Xem bài viết">👁</a>
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                   class="btn btn-secondary btn-sm" id="edit-article-{{ $article->id }}">Sửa</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                      onsubmit="return confirm('Xóa bài viết này?')"
                                      id="delete-form-{{ $article->id }}"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            id="delete-article-{{ $article->id }}">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        @if ($articles->hasPages())
            <div style="padding: var(--space-md) var(--space-lg);">
                {{ $articles->withQueryString()->links() }}
            </div>
        @endif

    @else
        <div class="empty-state" style="padding: var(--space-xxl);">
            <div class="empty-state-icon">📭</div>
            <div class="empty-state-title">Chưa có bài viết</div>
            @if (request()->anyFilled(['search','category','status']))
                <p>Không có bài viết nào khớp với bộ lọc hiện tại.</p>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary" style="margin-top:16px;">Xóa bộ lọc</a>
            @else
                <p>Chưa có bài viết nào. Hãy thêm bài viết đầu tiên!</p>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary" style="margin-top:16px;">+ Thêm bài viết</a>
            @endif
        </div>
    @endif
</div>

@endsection
