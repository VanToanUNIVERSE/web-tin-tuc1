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

        {{-- Hero Right: Auto-sliding mini carousel --}}
        @php
            $heroSlides = \App\Models\Article::published()
                ->with('category')
                ->orderByRaw('is_featured DESC, views DESC')
                ->take(5)
                ->get();
        @endphp
        <div class="hero-illustration" id="hero-carousel-wrapper">
            {{-- Image track --}}
            <div class="hero-carousel" id="hero-carousel">
                @foreach ($heroSlides as $hi => $hs)
                <div class="hero-carousel-item {{ $hi === 0 ? 'active' : '' }}"
                     id="hero-item-{{ $hi }}"
                     data-href="{{ route('article.show', $hs->slug) }}">
                    <div class="hero-illustration-card">
                        <img src="{{ $hs->image_url }}"
                             alt="{{ $hs->title }}"
                             loading="{{ $hi === 0 ? 'eager' : 'lazy' }}">
                        {{-- Gradient overlay on image --}}
                        <div class="hero-carousel-img-overlay"></div>
                    </div>
                    {{-- Info card below image --}}
                    <div class="hero-carousel-info">
                        <span class="badge badge-{{ $hs->category->color }}">
                            {{ $hs->category->icon }} {{ $hs->category->name }}
                        </span>
                        <p class="hero-carousel-title">{{ Str::limit($hs->title, 75) }}</p>
                        <div class="hero-carousel-meta">
                            <span>👤 {{ $hs->author }}</span>
                            <span>👁 {{ number_format($hs->views) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Dot indicators --}}
            <div class="hero-carousel-dots" id="hero-dots">
                @foreach ($heroSlides as $hi => $hs)
                    <button class="hero-dot {{ $hi === 0 ? 'active' : '' }}"
                            id="hero-dot-{{ $hi }}"
                            onclick="heroGoTo({{ $hi }})"
                            aria-label="Slide {{ $hi + 1 }}"></button>
                @endforeach
            </div>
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

{{-- ============= AUTO-SLIDING BANNER ============= --}}
@php
    $bannerArticles = \App\Models\Article::published()
        ->with('category')
        ->orderByRaw('is_featured DESC, views DESC')
        ->take(6)
        ->get();
@endphp
@if ($bannerArticles->count() > 0)
<section class="banner-carousel-section" id="banner-carousel-section">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-lg);">
            <div>
                <div class="section-label">🎯 Đang nổi bật</div>
                <h2 class="section-title">Không thể bỏ qua</h2>
            </div>
            {{-- Carousel controls --}}
            <div style="display:flex;align-items:center;gap:var(--space-sm);">
                <button class="carousel-btn" id="banner-prev" aria-label="Slide trước">←</button>
                <div class="carousel-dots" id="banner-dots">
                    @foreach ($bannerArticles as $i => $a)
                        <button class="carousel-dot {{ $i === 0 ? 'active' : '' }}"
                                id="banner-dot-{{ $i }}"
                                aria-label="Slide {{ $i+1 }}"
                                onclick="bannerGoTo({{ $i }})"></button>
                    @endforeach
                </div>
                <button class="carousel-btn" id="banner-next" aria-label="Slide tiếp">→</button>
            </div>
        </div>
    </div>

    {{-- Carousel Track --}}
    <div class="carousel-wrapper" id="banner-wrapper">
        <div class="carousel-track" id="banner-track">
            @foreach ($bannerArticles as $i => $article)
            <div class="carousel-slide" id="banner-slide-{{ $i }}">
                <a href="{{ route('article.show', $article->slug) }}" class="carousel-slide-inner">
                    {{-- Background image --}}
                    <div class="carousel-bg"
                         style="background-image: url('{{ $article->image_url }}');"></div>
                    <div class="carousel-overlay"></div>

                    {{-- Content --}}
                    <div class="carousel-content">
                        <div class="carousel-meta">
                            <span class="badge badge-{{ $article->category->color }}" style="font-size:13px;">
                                {{ $article->category->icon }} {{ $article->category->name }}
                            </span>
                            @if ($article->is_featured)
                                <span class="badge" style="background:var(--color-brand-ochre);color:var(--color-ink);">⭐ Nổi bật</span>
                            @endif
                        </div>
                        <h3 class="carousel-title">{{ $article->title }}</h3>
                        <p class="carousel-excerpt">{{ $article->short_excerpt }}</p>
                        <div class="carousel-info">
                            <span>👤 {{ $article->author }}</span>
                            <span>📅 {{ $article->formatted_date }}</span>
                            <span>👁 {{ number_format($article->views) }}</span>
                        </div>
                        <span class="btn btn-on-color" style="margin-top: 20px; display:inline-flex; align-items:center; gap:8px; align-self: flex-start;">
                            Đọc ngay →
                        </span>
                    </div>

                    {{-- Slide counter --}}
                    <div class="carousel-counter">
                        <span id="banner-current">{{ $i+1 }}</span> / {{ $bannerArticles->count() }}
                    </div>

                    {{-- Progress bar removed --}}
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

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

@push('scripts')
<script>
(function () {
    'use strict';

    /* ── Config ────────────────────────────────────────────── */
    const TRANSITION_MS = 650;    // must match CSS transition

    /* ── DOM refs ──────────────────────────────────────────── */
    const track   = document.getElementById('banner-track');
    const wrapper = document.getElementById('banner-wrapper');
    if (!track || !wrapper) return;   // carousel not rendered

    const slides  = track.querySelectorAll('.carousel-slide');
    const dots    = document.querySelectorAll('.carousel-dot');
    const btnPrev = document.getElementById('banner-prev');
    const btnNext = document.getElementById('banner-next');
    const total   = slides.length;
    if (total <= 1) return;

    /* ── State ─────────────────────────────────────────────── */
    let current     = 0;
    let isAnimating = false;

    /* ── Touch / swipe state ───────────────────────────────── */
    let touchStartX = 0;
    let touchDeltaX = 0;

    /* ── Init: stretch track to fit all slides side-by-side ─ */
    track.style.width = (total * 100) + '%';
    slides.forEach(slide => {
        slide.style.width = (100 / total) + '%';
    });

    /* ── Go to slide ───────────────────────────────────────── */
    function goTo(index) {
        if (isAnimating) return;
        isAnimating = true;

        const prev = current;
        current = ((index % total) + total) % total;

        /* Move track */
        track.style.transform = `translateX(-${(current / total) * 100}%)`;

        /* Active class for content animation */
        slides[prev].classList.remove('is-active');
        slides[current].classList.add('is-active');

        /* Dots */
        dots.forEach((d, i) => d.classList.toggle('active', i === current));

        /* Counter — only shows index of ACTIVE slide */
        const counters = document.querySelectorAll('.carousel-counter span');
        counters.forEach(el => { el.textContent = current + 1; });

        setTimeout(() => { isAnimating = false; }, TRANSITION_MS);
    }

    /* ── Button handlers ───────────────────────────────────── */
    if (btnPrev) btnPrev.addEventListener('click', () => goTo(current - 1));
    if (btnNext) btnNext.addEventListener('click', () => goTo(current + 1));

    /* ── External dot handler (called from Blade onclick) ──── */
    window.bannerGoTo = function (i) {
        goTo(i);
    };

    /* ── Keyboard navigation ───────────────────────────────── */
    document.addEventListener('keydown', (e) => {
        if (!document.getElementById('banner-carousel-section')) return;
        if (e.key === 'ArrowLeft')  { goTo(current - 1); }
        if (e.key === 'ArrowRight') { goTo(current + 1); }
    });

    /* ── Touch / swipe support ─────────────────────────────── */
    wrapper.addEventListener('touchstart', e => {
        touchStartX = e.touches[0].clientX;
        touchDeltaX = 0;
    }, { passive: true });

    wrapper.addEventListener('touchmove', e => {
        touchDeltaX = e.touches[0].clientX - touchStartX;
    }, { passive: true });

    wrapper.addEventListener('touchend', () => {
        const THRESHOLD = 50; // px
        if (touchDeltaX < -THRESHOLD) { goTo(current + 1); }
        if (touchDeltaX >  THRESHOLD) { goTo(current - 1); }
        touchDeltaX = 0;
    });

    /* ── Boot ──────────────────────────────────────────────── */
    slides[current].classList.add('is-active');

})();

/* ════════════════════════════════════════════════════════
   HERO MINI CAROUSEL (right-side of hero section)
   ════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    const DELAY = 3500; // ms per slide

    const items = document.querySelectorAll('.hero-carousel-item');
    const dots  = document.querySelectorAll('.hero-dot');
    if (!items.length) return;

    let current    = 0;
    let timer      = null;
    let isPaused   = false;
    const total    = items.length;

    function showSlide(index) {
        const prev = current;
        current = ((index % total) + total) % total;

        items[prev].classList.remove('active');
        items[current].classList.add('active');

        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    function next() {
        if (!isPaused) showSlide(current + 1);
    }

    function startTimer() {
        clearInterval(timer);
        timer = setInterval(next, DELAY);
    }

    /* Click on item → navigate to article */
    items.forEach(item => {
        item.addEventListener('click', () => {
            const href = item.dataset.href;
            if (href) window.location.href = href;
        });
    });

    /* External dot handler */
    window.heroGoTo = function (i) {
        showSlide(i);
        startTimer(); // reset interval
    };

    /* Pause on hover */
    const wrapper = document.getElementById('hero-carousel-wrapper');
    if (wrapper) {
        wrapper.addEventListener('mouseenter', () => { isPaused = true; });
        wrapper.addEventListener('mouseleave', () => { isPaused = false; });
    }

    /* Start offset by half the main carousel delay so both don't fire together */
    setTimeout(() => {
        startTimer();
    }, DELAY / 2);

})();
</script>
@endpush
