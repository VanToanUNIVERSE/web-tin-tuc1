@php
    $footerCategories = \App\Models\Category::all();
@endphp

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-grid">
            {{-- Brand --}}
            <div>
                <a href="{{ route('home') }}" class="navbar-logo" style="text-decoration:none;">
                    <div class="navbar-logo-icon">📰</div>
                    <div class="navbar-logo-text">Web<span>Tin</span>Tức</div>
                </a>
                <p class="footer-brand-text">
                    Cập nhật tin tức nhanh nhất, chính xác nhất về Công nghệ, Thể thao, Giáo dục, Giải trí và Đời sống hằng ngày.
                </p>
            </div>

            {{-- Chủ đề --}}
            <div>
                <div class="footer-col-title">Chủ đề</div>
                <div class="footer-links">
                    @foreach ($footerCategories as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="footer-link">
                            {{ $cat->icon }} {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Liên kết --}}
            <div>
                <div class="footer-col-title">Liên kết</div>
                <div class="footer-links">
                    <a href="{{ route('home') }}" class="footer-link">Trang chủ</a>
                    <a href="{{ route('search') }}" class="footer-link">Tìm kiếm</a>
                    <a href="{{ route('contact') }}" class="footer-link">Liên hệ</a>
                    <a href="{{ route('admin.login') }}" class="footer-link">Quản trị</a>
                </div>
            </div>

            {{-- Liên hệ --}}
            <div>
                <div class="footer-col-title">Liên hệ</div>
                <div class="footer-links">
                    <div class="footer-link">📍 123 Đường ABC, Hà Nội</div>
                    <div class="footer-link">📞 (024) 1234 5678</div>
                    <div class="footer-link">✉️ contact@webtintuc.vn</div>
                    <div class="footer-link">🕐 Thứ 2 - Thứ 7: 8:00 - 18:00</div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <span class="footer-bottom-text">© {{ date('Y') }} Web Tin Tức. Bảo lưu mọi quyền.</span>
            <div class="footer-social">
                <a href="#" class="footer-social-link" id="social-fb" title="Facebook">📘</a>
                <a href="#" class="footer-social-link" id="social-yt" title="YouTube">📺</a>
                <a href="#" class="footer-social-link" id="social-tw" title="Twitter">🐦</a>
                <a href="#" class="footer-social-link" id="social-tg" title="Telegram">✈️</a>
            </div>
        </div>
    </div>
</footer>
