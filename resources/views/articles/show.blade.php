@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->short_excerpt)
@section('meta_keywords', $article->tags)

@section('content')

{{-- Article Header --}}
<div class="article-detail-hero">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="breadcrumb">
            <a href="{{ route('home') }}">🏠 Trang chủ</a>
            <span class="breadcrumb-sep">›</span>
            <a href="{{ route('category.show', $article->category->slug) }}">
                {{ $article->category->icon }} {{ $article->category->name }}
            </a>
            <span class="breadcrumb-sep">›</span>
            <span>{{ Str::limit($article->title, 50) }}</span>
        </nav>

        {{-- Category badge --}}
        <a href="{{ route('category.show', $article->category->slug) }}">
            <span class="badge badge-{{ $article->category->color }}" style="font-size:14px; padding: 6px 16px;">
                {{ $article->category->icon }} {{ $article->category->name }}
            </span>
        </a>

        {{-- Title --}}
        <h1 class="article-detail-title">{{ $article->title }}</h1>

        {{-- Excerpt --}}
        @if ($article->excerpt)
            <p class="article-detail-excerpt">{{ $article->excerpt }}</p>
        @endif

        {{-- Meta --}}
        <div class="article-detail-meta" style="margin-top: var(--space-lg);">
            <div class="article-detail-meta-item">
                👤 <strong>{{ $article->author }}</strong>
            </div>
            <div class="article-detail-meta-item">
                📅 {{ $article->formatted_date }}
            </div>
            <div class="article-detail-meta-item views-count" id="article-views">
                👁 {{ number_format($article->views) }} lượt đọc
            </div>
            @if ($article->tags)
                <div class="article-detail-meta-item">
                    🏷️ {{ $article->tags }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Featured Image --}}
<div class="container">
    <img src="{{ $article->image_url }}"
         alt="{{ $article->title }}"
         class="article-featured-image"
         loading="eager">
</div>

{{-- Article Body --}}
<div class="section-sm">
    <div class="container">
        <div class="article-layout">

            {{-- Main Content --}}
            <article>
                <div class="article-content">
                    {!! $article->content !!}
                </div>

                {{-- Tags --}}
                @if ($article->tags)
                    <div style="margin-top: var(--space-xxl); padding-top: var(--space-lg); border-top: 1px solid var(--color-hairline);">
                        <span class="caption-uppercase text-muted">Thẻ:</span>
                        <div class="category-tabs" style="margin-top: var(--space-sm);">
                            @foreach (explode(',', $article->tags) as $tag)
                                <a href="{{ route('search', ['q' => trim($tag)]) }}"
                                   class="category-tab"
                                   id="tag-{{ Str::slug(trim($tag)) }}">
                                    🏷️ {{ trim($tag) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Share --}}
                <div style="margin-top: var(--space-xl); padding: var(--space-lg); background: var(--color-surface-soft); border-radius: var(--rounded-lg);">
                    <div class="caption-uppercase text-muted" style="margin-bottom: var(--space-sm);">Chia sẻ bài viết</div>
                    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                           target="_blank" class="btn btn-secondary btn-sm" id="share-fb">📘 Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                           target="_blank" class="btn btn-secondary btn-sm" id="share-tw">🐦 Twitter</a>
                        <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>alert('Đã sao chép link!'))"
                                class="btn btn-secondary btn-sm" id="share-copy">🔗 Sao chép</button>
                    </div>
                </div>

                {{-- Related Articles --}}
                @if ($relatedArticles->count() > 0)
                    <div style="margin-top: var(--space-xxl);">
                        <div class="section-label" style="margin-bottom: var(--space-md);">📌 Bài viết liên quan</div>
                        <div class="grid-2" style="gap: var(--space-md);">
                            @foreach ($relatedArticles as $related)
                                <a href="{{ route('article.show', $related->slug) }}"
                                   class="article-card"
                                   id="related-article-{{ $related->id }}">
                                    <div class="article-card-image">
                                        <img src="{{ $related->image_url }}" alt="{{ $related->title }}" loading="lazy">
                                    </div>
                                    <div class="article-card-body">
                                        <div class="article-card-title" style="font-size: 14px;">{{ $related->title }}</div>
                                        <div class="article-card-meta">
                                            <span>📅 {{ $related->formatted_date }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            {{-- Sidebar --}}
            <aside class="sidebar">
                {{-- Popular articles --}}
                <div class="sidebar-widget">
                    <div class="sidebar-widget-title">🔥 Đọc nhiều nhất</div>
                    @foreach ($popularArticles as $popular)
                        <a href="{{ route('article.show', $popular->slug) }}" class="sidebar-article" id="popular-{{ $popular->id }}">
                            <div class="sidebar-article-image">
                                <img src="{{ $popular->image_url }}" alt="{{ $popular->title }}" loading="lazy">
                            </div>
                            <div style="flex:1;">
                                <div class="sidebar-article-title">{{ $popular->title }}</div>
                                <div class="sidebar-article-date">👁 {{ number_format($popular->views) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Categories --}}
                <div class="sidebar-widget">
                    <div class="sidebar-widget-title">📂 Chủ đề</div>
                    @foreach (\App\Models\Category::withCount('publishedArticles')->get() as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="sidebar-article" id="sidebar-cat-{{ $cat->slug }}">
                            <div style="font-size:24px;">{{ $cat->icon }}</div>
                            <div style="flex:1;">
                                <div class="sidebar-article-title">{{ $cat->name }}</div>
                                <div class="sidebar-article-date">{{ $cat->published_articles_count }} bài viết</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>

        </div>
    </div>
</div>

@endsection
