<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin — Web Tin Tức</title>
    <link rel="stylesheet" href="{{ asset('css/clay.css') }}">
</head>
<body>
<div class="admin-login-page">
    <div class="admin-login-card">
        <div class="admin-login-logo">
            <div class="admin-login-logo-icon">📰</div>
            <h1 class="title-lg" style="margin-bottom: 4px;">Quản trị viên</h1>
            <p class="body-sm text-muted">Đăng nhập để quản lý website</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" id="admin-login-form">
            @csrf
            <div class="form-group">
                <label class="form-label" for="admin-email">Email</label>
                <input type="email" id="admin-email" name="email"
                       class="form-control"
                       placeholder="admin@webtintuc.vn"
                       value="{{ old('email', 'admin@webtintuc.vn') }}"
                       required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="admin-password">Mật khẩu</label>
                <div style="position:relative;">
                    <input type="password" id="admin-password" name="password"
                           class="form-control"
                           placeholder="••••••••"
                           value=""
                           required>
                    <button type="button" id="toggle-password"
                            onclick="togglePassword()"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;">
                        👁
                    </button>
                </div>
                <span class="form-hint">Mặc định: admin123</span>
            </div>

            <button type="submit" class="btn btn-primary w-full" id="login-submit"
                    style="width:100%;justify-content:center;margin-top: 8px;">
                🔐 Đăng nhập
            </button>
        </form>

        <div style="margin-top: var(--space-xl); text-align: center;">
            <a href="{{ route('home') }}" style="font-size: 14px; color: var(--color-muted); text-decoration: none;">
                ← Về trang website
            </a>
        </div>

        <div style="margin-top: var(--space-lg); padding: var(--space-md); background: var(--color-surface-soft); border-radius: var(--rounded-md); font-size: 13px; color: var(--color-muted);">
            <strong>Tài khoản mặc định:</strong><br>
            Email: admin@webtintuc.vn<br>
            Mật khẩu: admin123
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('admin-password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>
