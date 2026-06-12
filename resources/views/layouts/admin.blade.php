<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Admin | Web Tin Tức</title>
    <link rel="stylesheet" href="{{ asset('css/clay.css') }}">
    @stack('head')
</head>
<body>
<div class="admin-layout">
    {{-- Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <div class="admin-sidebar-logo">
                <div class="admin-sidebar-logo-icon">📰</div>
                <div>
                    <div class="admin-sidebar-logo-text">Web Tin Tức</div>
                    <div class="admin-sidebar-logo-sub">Quản trị viên</div>
                </div>
            </div>
        </div>

        <nav class="admin-sidebar-nav">
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Tổng quan</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="admin-nav-link-icon">📊</span>
                    Dashboard
                </a>
            </div>

            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Nội dung</div>
                <a href="{{ route('admin.articles.index') }}" class="admin-nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                    <span class="admin-nav-link-icon">📝</span>
                    Bài viết
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="admin-nav-link-icon">📂</span>
                    Chủ đề
                </a>
            </div>

            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Hệ thống</div>
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank">
                    <span class="admin-nav-link-icon">🌐</span>
                    Xem website
                </a>
                <a href="{{ route('admin.logout') }}" class="admin-nav-link"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <span class="admin-nav-link-icon">🚪</span>
                    Đăng xuất
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button id="adminMenuBtn" style="display:none;background:none;border:none;cursor:pointer;padding:8px;border-radius:8px;" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
                    ☰
                </button>
                <h1 class="admin-topbar-title">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="admin-topbar-user">
                <div class="admin-avatar">A</div>
                <div style="font-size:14px;font-weight:600;color:#1e293b;">Admin</div>
            </div>
        </header>

        <div class="admin-content">
            {{-- Alerts --}}
            @if (session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
    // Responsive sidebar
    if (window.innerWidth <= 768) {
        document.getElementById('adminMenuBtn').style.display = 'flex';
    }
    window.addEventListener('resize', () => {
        const btn = document.getElementById('adminMenuBtn');
        if (btn) btn.style.display = window.innerWidth <= 768 ? 'flex' : 'none';
    });
</script>
@stack('scripts')
</body>
</html>
