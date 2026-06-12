@php
    $categories = \App\Models\Category::withCount('publishedArticles')->get();
    $currentRoute = request()->route()->getName();
@endphp

<nav class="navbar">
    <div class="navbar-inner">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="navbar-logo" id="logo-home">
            <div class="navbar-logo-icon">📰</div>
            <div class="navbar-logo-text">Web<span>Tin</span>Tức</div>
        </a>

        {{-- Desktop Nav --}}
        <div class="navbar-nav">
            <a href="{{ route('home') }}" id="nav-home"
               class="nav-link {{ $currentRoute === 'home' ? 'active' : '' }}">
                🏠 Trang chủ
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" id="nav-cat-{{ $category->slug }}"
                   class="nav-link {{ request()->is('chu-de/'.$category->slug) ? 'active' : '' }}">
                    {{ $category->icon }} {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" id="nav-contact"
               class="nav-link {{ $currentRoute === 'contact' ? 'active' : '' }}">
                📬 Liên hệ
            </a>
        </div>

        {{-- Search + Actions --}}
        <div class="navbar-actions">
            <form action="{{ route('search') }}" method="GET" class="nav-search-form" id="nav-search-form">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="text" name="q" placeholder="Tìm kiếm..." value="{{ request('q') }}" id="search-input">
                <button type="submit" id="search-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm" id="btn-admin" style="display:none;">
                Admin
            </a>
            @if (session('admin_logged_in'))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm" id="btn-admin-dash">⚙️ Admin</a>
            @endif
        </div>

        {{-- Hamburger --}}
        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

{{-- Mobile Nav --}}
<div class="mobile-nav" id="mobileNav">
    <a href="{{ route('home') }}" class="nav-link {{ $currentRoute === 'home' ? 'active' : '' }}">🏠 Trang chủ</a>
    @foreach ($categories as $category)
        <a href="{{ route('category.show', $category->slug) }}" class="nav-link">
            {{ $category->icon }} {{ $category->name }}
        </a>
    @endforeach
    <a href="{{ route('contact') }}" class="nav-link {{ $currentRoute === 'contact' ? 'active' : '' }}">📬 Liên hệ</a>
    <div class="divider"></div>
    <form action="{{ route('search') }}" method="GET" style="display:flex;gap:8px;">
        <input type="text" name="q" class="form-control" placeholder="Tìm kiếm bài viết..." value="{{ request('q') }}">
        <button type="submit" class="btn btn-primary">🔍</button>
    </form>
</div>
