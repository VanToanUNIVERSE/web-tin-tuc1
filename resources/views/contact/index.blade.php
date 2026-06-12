@extends('layouts.app')

@section('title', 'Liên hệ')
@section('meta_description', 'Liên hệ với Web Tin Tức - Gửi thông tin, góp ý hoặc hợp tác với chúng tôi')

@section('content')

{{-- Header --}}
<div style="background: var(--color-surface-strong); padding: var(--space-xxl) 0;">
    <div class="container">
        <div class="caption-uppercase text-muted">📬 Liên hệ</div>
        <h1 class="display-sm" style="margin-top: 8px;">Liên hệ với chúng tôi</h1>
        <p class="body-md text-muted" style="margin-top: 12px; max-width: 480px;">
            Bạn có câu hỏi, góp ý hoặc muốn hợp tác? Hãy để lại thông tin và chúng tôi sẽ phản hồi trong vòng 24 giờ.
        </p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">

            {{-- Contact Form --}}
            <div>
                <h2 class="title-lg" style="margin-bottom: var(--space-xl);">Gửi tin nhắn</h2>

                @if (session('success'))
                    <div class="alert alert-success" style="margin-bottom: var(--space-lg);">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" id="contact-form">
                    @csrf

                    <div class="grid-2" style="gap: var(--space-md);">
                        <div class="form-group">
                            <label class="form-label" for="contact-name">
                                Họ và tên <span class="required">*</span>
                            </label>
                            <input type="text" id="contact-name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Nguyễn Văn A"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contact-email">
                                Email <span class="required">*</span>
                            </label>
                            <input type="email" id="contact-email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="email@example.com"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contact-phone">Số điện thoại</label>
                        <input type="tel" id="contact-phone" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="0901 234 567"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contact-message">
                            Nội dung <span class="required">*</span>
                        </label>
                        <textarea id="contact-message" name="message"
                                  class="form-control @error('message') is-invalid @enderror"
                                  placeholder="Nhập nội dung liên hệ của bạn tại đây..."
                                  rows="6"
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-full" id="contact-submit"
                            style="width: 100%; justify-content: center;">
                        📨 Gửi tin nhắn
                    </button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div>
                <h2 class="title-lg" style="margin-bottom: var(--space-xl);">Thông tin liên hệ</h2>

                <div class="contact-info-card">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">📍</div>
                        <div class="contact-info-text">
                            <h4>Địa chỉ</h4>
                            <p>123 Đường Nguyễn Huệ<br>Quận Hoàn Kiếm, Hà Nội</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">📞</div>
                        <div class="contact-info-text">
                            <h4>Điện thoại</h4>
                            <p>(024) 1234 5678<br>Thứ 2 - Thứ 6: 8:00 - 18:00</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">✉️</div>
                        <div class="contact-info-text">
                            <h4>Email</h4>
                            <p>contact@webtintuc.vn<br>bientap@webtintuc.vn</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">🌐</div>
                        <div class="contact-info-text">
                            <h4>Mạng xã hội</h4>
                            <div style="display:flex;gap:8px;margin-top:8px;">
                                <a href="#" id="contact-social-fb" class="btn btn-secondary btn-sm">📘 Facebook</a>
                                <a href="#" id="contact-social-yt" class="btn btn-secondary btn-sm">📺 YouTube</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Map placeholder --}}
                <div style="margin-top: var(--space-xl); background: var(--color-surface-card); border-radius: var(--rounded-xl); height: 200px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--color-hairline);">
                    <div style="text-align: center; color: var(--color-muted);">
                        <div style="font-size: 36px; margin-bottom: 8px;">🗺️</div>
                        <div style="font-size: 14px;">Bản đồ vị trí</div>
                        <div style="font-size: 12px; margin-top: 4px;">123 Nguyễn Huệ, Hà Nội</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
