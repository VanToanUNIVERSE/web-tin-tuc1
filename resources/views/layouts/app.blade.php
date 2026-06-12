<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Web Tin Tức - Cập nhật tin tức mới nhất về Công nghệ, Thể thao, Giáo dục, Giải trí, Đời sống')">
    <meta name="keywords" content="@yield('meta_keywords', 'tin tức, công nghệ, thể thao, giáo dục, giải trí, đời sống')">
    <title>@yield('title', 'Trang chủ') — Web Tin Tức</title>

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'Web Tin Tức')">
    <meta property="og:description" content="@yield('meta_description', 'Cập nhật tin tức mới nhất')">
    <meta property="og:type" content="website">

    <!-- Clay CSS -->
    <link rel="stylesheet" href="{{ asset('css/clay.css') }}">

    @stack('head')
</head>
<body>
    {{-- Navigation --}}
    @include('partials.navbar')

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="container" style="padding-top: 16px;">
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="container" style="padding-top: 16px;">
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        </div>
    @endif

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    <script>
        // Mobile nav toggle
        const hamburger = document.getElementById('hamburger');
        const mobileNav = document.getElementById('mobileNav');

        if (hamburger && mobileNav) {
            hamburger.addEventListener('click', () => {
                mobileNav.classList.toggle('open');
                hamburger.classList.toggle('is-open');
            });
        }

        // Close mobile nav when clicking a link
        document.querySelectorAll('.mobile-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('open');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
