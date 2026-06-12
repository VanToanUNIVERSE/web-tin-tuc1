@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="admin-stats">
    <div class="admin-stat-card">
        <div class="admin-stat-icon">📝</div>
        <div class="admin-stat-value">{{ number_format($stats['total_articles']) }}</div>
        <div class="admin-stat-label">Tổng bài viết</div>
        <div class="admin-stat-change">{{ $stats['published_articles'] }} đã đăng</div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-icon">👁</div>
        <div class="admin-stat-value">{{ number_format($stats['total_views']) }}</div>
        <div class="admin-stat-label">Tổng lượt đọc</div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-icon">📂</div>
        <div class="admin-stat-value">{{ $stats['total_categories'] }}</div>
        <div class="admin-stat-label">Chủ đề</div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-icon">📬</div>
        <div class="admin-stat-value">{{ $stats['total_contacts'] }}</div>
        <div class="admin-stat-label">Liên hệ</div>
        @if ($stats['unread_contacts'] > 0)
            <div class="admin-stat-change" style="color: var(--color-warning);">
                {{ $stats['unread_contacts'] }} chưa đọc
            </div>
        @endif
    </div>
</div>

{{-- Quick Actions --}}
<div style="display:flex;gap:var(--space-sm);margin-bottom:var(--space-xl);flex-wrap:wrap;">
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary" id="btn-new-article">
        ✏️ Thêm bài viết mới
    </a>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary" id="btn-all-articles">
        📋 Xem tất cả bài viết
    </a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary" id="btn-categories">
        📂 Quản lý chủ đề
    </a>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary" id="btn-view-site">
        🌐 Xem website
    </a>
</div>

<div class="grid-2">
    {{-- Latest Articles --}}
    <div class="admin-table-wrapper">
        <div class="admin-table-header">
            <span class="admin-table-title">📝 Bài viết mới nhất</span>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm">Xem tất cả</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Chủ đề</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($latestArticles as $article)
                    <tr>
                        <td>
                            <div class="admin-table-title-text">{{ $article->title }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $article->category->color }}">
                                {{ $article->category->icon }} {{ $article->category->name }}
                            </span>
                        </td>
                        <td>
                            @if ($article->is_published)
                                <span class="status-badge status-published">✅ Đã đăng</span>
                            @else
                                <span class="status-badge status-draft">⏸ Nháp</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-secondary btn-sm">Sửa</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Popular Articles --}}
    <div class="admin-table-wrapper">
        <div class="admin-table-header">
            <span class="admin-table-title">🔥 Đọc nhiều nhất</span>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Lượt đọc</th>
                    <th>Chủ đề</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($popularArticles as $article)
                    <tr>
                        <td>
                            <div class="admin-table-title-text">{{ $article->title }}</div>
                        </td>
                        <td><strong>{{ number_format($article->views) }}</strong></td>
                        <td>
                            <span class="badge badge-{{ $article->category->color }}">{{ $article->category->name }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
