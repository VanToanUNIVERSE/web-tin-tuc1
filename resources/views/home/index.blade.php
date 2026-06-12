@extends('layouts.app')

@section('title', 'Trang chủ')
@section('meta_description', 'Cập nhật tin tức mới nhất về Công nghệ, Thể thao, Giáo dục, Giải trí, Đời sống')

@section('content')

{{-- ============= HERO BANNER ============= --}}
<section class="hero-band">
    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-label">
                🔥 Mới nhất hôm nay
            </div>
            <h1 class="hero-heading">
                Tin tức <em>nhanh</em>,<br>chính xác, đáng tin
            </h1>
            <p class="hero-subtext">
                Cập nhật tin tức mới nhất mỗi ngày về Công nghệ, Thể thao, Giáo dục, Giải trí và Đời sống từ đội ngũ phóng viên chuyên nghiệp.
            </p>
            <div class="hero-actions">
                <a href="#latest" class="btn btn-primary" id="btn-hero-explore">
                    📰 Đọc bài mới nhất
                </a>
                <a href="{{ route('search') }}" class="btn btn-secondary" id="btn-hero-search">
                    🔍 Tìm kiếm
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-value">{{ \App\Models\Article::published()->count() }}+</span>
                    <span class="hero-stat-label">Bài viết</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value">{{ \App\Models\Category::count() }}</span>
                    <span class="hero-stat-label">Chủ đề</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value">{{ number_format(\App\Models\Article::sum('views')) }}</span>
                    <span class="hero-stat-label">Lượt đọc</span>
                </div>
            </div>
        </div>

        {{-- Featured Article Image --}}
        <div class="hero-illustration">
            @if ($featuredArticle)
                <a href="{{ route('article.show', $featuredArticle->slug) }}" style="display:block;">
                    <div class="hero-illustration-card">
                        <img src="{{ $featuredArticle->image_url }}"
                             alt="{{ $featuredArticle->title }}"
                             loading="eager">
                    </div>
                    <div style="margin-top: 16px; padding: 16px; background: var(--color-surface-card); border-radius: var(--rounded-lg);">
                        <span class="badge badge-{{ $featuredArticle->category->color }}">
                            {{ $featuredArticle->category->icon }} {{ $featuredArticle->category->name }}
                        </span>
                        <p style="margin-top: 10px; font-size: 15px; font-weight: 600; color: var(--color-ink); line-height: 1.4;">
                            {{ Str::limit($featuredArticle->title, 80) }}
                        </p>
                    </div>
                </a>
            @else
                <div class="hero-illustration-card" style="display:flex;align-items:center;justify-content:center;font-size:64px;">
                    📰
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ============= CATEGORY SHOWCASE ============= --}}
<section class="section-sm" style="background: var(--color-surface-soft);">
    <div class="container">
        <div class="category-showcase">
            @foreach ($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}"
                   class="category-card feature-card-{{ $cat->color }}"
                   id="cat-card-{{ $cat->slug }}">
                    <span class="category-card-icon">{{ $cat->icon }}</span>
                    <span class="category-card-name">{{ $cat->name }}</span>
                    <span class="category-card-count">{{ $cat->published_articles_count }} bài</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============= FEATURED ARTICLES ============= --}}
@if ($featuredArticles->count() > 0)
<section class="section" id="featured">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-label">⭐ Nổi bật</div>
                <h2 class="section-title">Bài viết nổi bật</h2>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
            @foreach ($featuredArticles->take(2) as $article)
                <a href="{{ route('article.show', $article->slug) }}" class="article-card-hero" id="featured-article-{{ $article->id }}">
                    <div class="article-card-image">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        <div class="article-card-category">
                            <span class="badge badge-{{ $article->category->color }}">
                                {{ $article->category->icon }} {{ $article->category->name }}
                            </span>
                        </div>
                    </div>
                    <div class="article-card-body">
                        <div class="article-card-title" style="font-size: 22px; -webkit-line-clamp: 3;">
                            {{ $article->title }}
                        </div>
                        <div class="article-card-excerpt">{{ $article->short_excerpt }}</div>
                        <div class="article-card-meta">
                            <span class="article-card-meta-item">
                                👤 {{ $article->author }}
                            </span>
                            <span class="article-card-meta-item">
                                📅 {{ $article->formatted_date }}
                            </span>
                            <span class="article-card-meta-item">
                                👁 {{ number_format($article->views) }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============= LATEST ARTICLES ============= --}}
<section class="section" id="latest" style="background: var(--color-surface-soft);">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-label">🕐 Mới nhất</div>
                <h2 class="section-title">Tin tức mới nhất</h2>
            </div>
            <a href="{{ route('search') }}" class="btn btn-secondary btn-sm" id="btn-view-all">Xem tất cả →</a>
        </div>

        <div class="grid-3">
            @foreach ($latestArticles as $article)
                <a href="{{ route('article.show', $article->slug) }}" class="article-card" id="article-card-{{ $article->id }}">
                    <div class="article-card-image">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        <div class="article-card-category">
                            <span class="badge badge-{{ $article->category->color }}">
                                {{ $article->category->icon }} {{ $article->category->name }}
                            </span>
                        </div>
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
    </div>
</section>

{{-- ============= BY CATEGORY SECTIONS ============= --}}
@foreach ($categories as $index => $category)
    @php
        $colorOrder = ['pink', 'teal', 'lavender', 'peach', 'ochre'];
        $color = $colorOrder[$index % count($colorOrder)];
        $catArticles = $category->publishedArticles()->latest('published_at')->take(4)->get();
    @endphp
    @if ($catArticles->count() > 0)
    <section class="section {{ $index % 2 === 1 ? '' : '' }}" id="section-{{ $category->slug }}" style="{{ $index % 2 === 0 ? 'background: var(--color-canvas);' : 'background: var(--color-surface-soft);' }}">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-label">{{ $category->icon }} {{ strtoupper($category->name) }}</div>
                    <h2 class="section-title">{{ $category->name }}</h2>
                </div>
                <a href="{{ route('category.show', $category->slug) }}"
                   class="btn btn-secondary btn-sm"
                   id="btn-more-{{ $category->slug }}">
                    Xem thêm →
                </a>
            </div>

            <div class="grid-4">
                @foreach ($catArticles as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="article-card" id="cat-article-{{ $article->id }}">
                        <div class="article-card-image">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        </div>
                        <div class="article-card-body">
                            <div class="article-card-title">{{ $article->title }}</div>
                            <div class="article-card-meta">
                                <span class="article-card-meta-item">📅 {{ $article->formatted_date }}</span>
                                <span class="article-card-meta-item views-count">👁 {{ number_format($article->views) }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endforeach

{{-- ============= CTA BAND ============= --}}
<div class="container">
    <div class="cta-band">
        <div class="cta-band-title">Không bỏ lỡ bất kỳ tin tức nào</div>
        <p class="cta-band-subtitle">Tìm kiếm và đọc ngay những bài viết mới nhất theo chủ đề yêu thích của bạn.</p>
        <div class="hero-actions">
            <a href="{{ route('search') }}" class="btn btn-primary" id="btn-cta-search">🔍 Tìm kiếm ngay</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary" id="btn-cta-contact">📬 Liên hệ chúng tôi</a>
        </div>
    </div>
</div>

@endsection
