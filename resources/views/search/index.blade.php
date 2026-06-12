@extends('layouts.app')

@section('title', $query ? 'Kết quả tìm kiếm: ' . $query : 'Tìm kiếm bài viết')
@section('meta_description', 'Tìm kiếm bài viết theo từ khóa trên Web Tin Tức')

@section('content')

{{-- Search Hero --}}
<div class="search-hero">
    <div class="container">
        <div class="caption-uppercase text-muted">🔍 Tìm kiếm</div>
        <h1 class="display-sm" style="margin-top: 8px;">
            @if ($query)
                Kết quả cho "<em style="color: var(--color-brand-pink);">{{ $query }}</em>"
            @else
                Tìm kiếm bài viết
            @endif
        </h1>
        <form action="{{ route('search') }}" method="GET" class="search-form-large" id="search-form">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text" name="q" value="{{ $query }}" placeholder="Nhập từ khóa tìm kiếm..." autofocus id="main-search-input">
            <button type="submit" class="btn btn-primary btn-sm" id="search-submit">Tìm kiếm</button>
        </form>
    </div>
</div>

{{-- Results --}}
<section class="section">
    <div class="container">
        @if ($query)
            <div class="search-result-count">
                Tìm thấy <strong>{{ $articles->total() }} kết quả</strong> cho từ khóa "<strong>{{ $query }}</strong>"
            </div>

            @if ($articles->count() > 0)
                {{-- Category filter --}}
                @if ($categoryFilter !== null || $categories->count() > 0)
                    <div class="category-tabs" style="margin-bottom: var(--space-xl);">
                        <a href="{{ route('search', ['q' => $query]) }}"
                           class="category-tab {{ $categoryFilter === null ? 'active' : '' }}"
                           id="filter-all">
                            🔍 Tất cả ({{ $articles->total() }})
                        </a>
                        @foreach ($categories as $cat)
                            <a href="{{ route('search', ['q' => $query, 'category' => $cat->id]) }}"
                               class="category-tab {{ $categoryFilter == $cat->id ? 'active' : '' }}"
                               id="filter-cat-{{ $cat->slug }}">
                                {{ $cat->icon }} {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="grid-3">
                    @foreach ($articles as $article)
                        <a href="{{ route('article.show', $article->slug) }}" class="article-card" id="result-{{ $article->id }}">
                            <div class="article-card-image">
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                                <div class="article-card-category">
                                    <span class="badge badge-{{ $article->category->color }}">
                                        {{ $article->category->icon }} {{ $article->category->name }}
                                    </span>
                                </div>
                            </div>
                            <div class="article-card-body">
                                <div class="article-card-title">
                                    {!! preg_replace('/(' . preg_quote($query, '/') . ')/iu', '<mark style="background:var(--color-brand-ochre);border-radius:3px;padding:0 2px;">$1</mark>', e($article->title)) !!}
                                </div>
                                <div class="article-card-excerpt">{{ $article->short_excerpt }}</div>
                                <div class="article-card-meta">
                                    <span>👤 {{ $article->author }}</span>
                                    <span>📅 {{ $article->formatted_date }}</span>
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

                    @for ($i = max(1, $articles->currentPage() - 2); $i <= min($articles->lastPage(), $articles->currentPage() + 2); $i++)
                        @if ($i === $articles->currentPage())
                            <span class="active">{{ $i }}</span>
                        @else
                            <a href="{{ $articles->url($i) }}" id="page-{{ $i }}">{{ $i }}</a>
                        @endif
                    @endfor

                    @if ($articles->hasMorePages())
                        <a href="{{ $articles->nextPageUrl() }}" id="next-page">Tiếp →</a>
                    @else
                        <span class="disabled">Tiếp →</span>
                    @endif
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <div class="empty-state-title">Không tìm thấy kết quả</div>
                    <p>Không có bài viết nào khớp với từ khóa "<strong>{{ $query }}</strong>". Hãy thử từ khóa khác.</p>
                </div>
            @endif

        @else
            {{-- No query - show suggestions --}}
            <div class="empty-state">
                <div class="empty-state-icon">💡</div>
                <div class="empty-state-title">Nhập từ khóa để tìm kiếm</div>
                <p>Tìm kiếm bài viết theo tiêu đề hoặc nội dung bài viết.</p>
            </div>

            {{-- Hot topics --}}
            <div style="margin-top: var(--space-xxl);">
                <div class="section-label" style="margin-bottom: var(--space-md);">🔥 Chủ đề hot</div>
                <div class="category-tabs">
                    @foreach (\App\Models\Category::all() as $cat)
                        <a href="{{ route('search', ['q' => $cat->name]) }}"
                           class="category-tab"
                           id="suggestion-{{ $cat->slug }}">
                            {{ $cat->icon }} {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div style="margin-top: var(--space-xxl);">
                <div class="section-label" style="margin-bottom: var(--space-md);">🕐 Đọc nhiều nhất</div>
                <div class="grid-3">
                    @foreach (\App\Models\Article::published()->orderBy('views','desc')->take(6)->with('category')->get() as $article)
                        <a href="{{ route('article.show', $article->slug) }}" class="article-card" id="popular-search-{{ $article->id }}">
                            <div class="article-card-image">
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                                <div class="article-card-category">
                                    <span class="badge badge-{{ $article->category->color }}">{{ $article->category->icon }} {{ $article->category->name }}</span>
                                </div>
                            </div>
                            <div class="article-card-body">
                                <div class="article-card-title">{{ $article->title }}</div>
                                <div class="article-card-meta">
                                    <span>👁 {{ number_format($article->views) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
