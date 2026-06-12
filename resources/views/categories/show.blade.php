@extends('layouts.app')

@section('title', $category->name . ' - Tin tức ' . $category->name)
@section('meta_description', $category->description ?? 'Tin tức ' . $category->name . ' mới nhất')

@section('content')

{{-- Category Header --}}
<div class="feature-card-{{ $category->color }}" style="border-radius: 0; padding: var(--space-xxl) 0;">
    <div class="container">
        <nav class="breadcrumb" style="color: inherit; opacity: 0.7;">
            <a href="{{ route('home') }}" style="color: inherit;">🏠 Trang chủ</a>
            <span class="breadcrumb-sep">›</span>
            <span>{{ $category->name }}</span>
        </nav>
        <div style="display: flex; align-items: center; gap: var(--space-lg); margin-top: var(--space-md);">
            <span style="font-size: 56px; line-height: 1;">{{ $category->icon }}</span>
            <div>
                <h1 class="display-md" style="{{ in_array($category->color, ['pink','teal']) ? 'color: white;' : 'color: var(--color-ink);' }}">
                    {{ $category->name }}
                </h1>
                @if ($category->description)
                    <p style="font-size: 16px; margin-top: 8px; opacity: 0.8; {{ in_array($category->color, ['pink','teal']) ? 'color: white;' : 'color: var(--color-body);' }}">
                        {{ $category->description }}
                    </p>
                @endif
                <p style="font-size: 14px; margin-top: 8px; opacity: 0.65; {{ in_array($category->color, ['pink','teal']) ? 'color: white;' : 'color: var(--color-muted);' }}">
                    {{ $articles->total() }} bài viết
                </p>
            </div>
        </div>
    </div>
</div>

{{-- All Categories Nav --}}
<div style="background: var(--color-surface-soft); border-bottom: 1px solid var(--color-hairline); padding: 16px 0; overflow-x: auto;">
    <div class="container">
        <div class="category-tabs">
            <a href="{{ route('home') }}" class="category-tab" id="tab-home">🏠 Tất cả</a>
            @foreach ($allCategories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}"
                   class="category-tab {{ $cat->slug === $category->slug ? 'active' : '' }}"
                   id="tab-{{ $cat->slug }}">
                    {{ $cat->icon }} {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Articles Grid --}}
<section class="section">
    <div class="container">
        @if ($articles->count() > 0)
            <div class="grid-3">
                @foreach ($articles as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="article-card" id="article-{{ $article->id }}">
                        <div class="article-card-image">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                            @if ($article->is_featured)
                                <div class="article-card-category">
                                    <span class="badge" style="background: var(--color-brand-ochre); color: var(--color-ink);">⭐ Nổi bật</span>
                                </div>
                            @endif
                        </div>
                        <div class="article-card-body">
                            <div class="article-card-title">{{ $article->title }}</div>
                            <div class="article-card-excerpt">{{ $article->short_excerpt }}</div>
                            <div class="article-card-meta">
                                <span class="article-card-meta-item">👤 {{ $article->author }}</span>
                                <span class="article-card-meta-item">📅 {{ $article->formatted_date }}</span>
                                <span class="article-card-meta-item views-count">👁 {{ number_format($article->views) }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="pagination">
                @if ($articles->onFirstPage())
                    <span class="disabled">← Trước</span>
                @else
                    <a href="{{ $articles->previousPageUrl() }}" id="prev-page">← Trước</a>
                @endif

                @foreach ($articles->getUrlRange(max(1, $articles->currentPage()-2), min($articles->lastPage(), $articles->currentPage()+2)) as $page => $url)
                    @if ($page === $articles->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" id="page-{{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($articles->hasMorePages())
                    <a href="{{ $articles->nextPageUrl() }}" id="next-page">Tiếp →</a>
                @else
                    <span class="disabled">Tiếp →</span>
                @endif
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <div class="empty-state-title">Chưa có bài viết nào</div>
                <p>Chủ đề này chưa có bài viết. Hãy quay lại sau nhé!</p>
                <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 24px;">← Về trang chủ</a>
            </div>
        @endif
    </div>
</section>

@endsection
