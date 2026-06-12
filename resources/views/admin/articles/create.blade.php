@extends('layouts.admin')

@section('title', 'Thêm bài viết mới')
@section('page_title', 'Thêm bài viết mới')

@section('content')

<div style="display:flex;align-items:center;gap:var(--space-sm);margin-bottom:var(--space-lg);">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm" id="btn-back">← Quay lại</a>
</div>

<form action="{{ route('admin.articles.store') }}" method="POST" id="create-article-form">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 320px;gap:var(--space-xl);align-items:start;">

        {{-- Main content --}}
        <div>
            <div class="admin-form-card">
                <div class="admin-form-section">
                    <div class="admin-form-section-title">Nội dung bài viết</div>

                    <div class="form-group">
                        <label class="form-label" for="article-title">
                            Tiêu đề <span class="required">*</span>
                        </label>
                        <input type="text" id="article-title" name="title"
                               class="admin-form-control @error('title') is-invalid @enderror"
                               placeholder="Nhập tiêu đề bài viết..."
                               value="{{ old('title') }}" required>
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="article-excerpt">Tóm tắt</label>
                        <textarea id="article-excerpt" name="excerpt"
                                  class="admin-form-control"
                                  placeholder="Nhập tóm tắt ngắn gọn (không bắt buộc)..."
                                  rows="3">{{ old('excerpt') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="article-content">
                            Nội dung <span class="required">*</span>
                        </label>
                        <textarea id="article-content" name="content"
                                  class="admin-form-control @error('content') is-invalid @enderror"
                                  placeholder="Nhập nội dung bài viết (HTML được hỗ trợ)..."
                                  rows="20" required>{{ old('content') }}</textarea>
                        @error('content')<span class="form-error">{{ $message }}</span>@enderror
                        <span class="form-hint">Hỗ trợ HTML: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;a&gt;, v.v.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar settings --}}
        <div style="display:flex;flex-direction:column;gap:var(--space-md);position:sticky;top:80px;">

            {{-- Publish --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Xuất bản</div>

                <div style="display:flex;flex-direction:column;gap:var(--space-sm);">
                    <label style="display:flex;align-items:center;gap:var(--space-sm);cursor:pointer;">
                        <input type="checkbox" id="is-published" name="is_published" value="1"
                               {{ old('is_published', '1') ? 'checked' : '' }}
                               style="width:18px;height:18px;cursor:pointer;">
                        <span style="font-size:14px;font-weight:600;">✅ Đăng bài ngay</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:var(--space-sm);cursor:pointer;">
                        <input type="checkbox" id="is-featured" name="is_featured" value="1"
                               {{ old('is_featured') ? 'checked' : '' }}
                               style="width:18px;height:18px;cursor:pointer;">
                        <span style="font-size:14px;font-weight:600;">⭐ Bài viết nổi bật</span>
                    </label>
                </div>

                <div class="divider"></div>

                <button type="submit" class="btn btn-primary w-full" id="submit-article"
                        style="width:100%;justify-content:center;">
                    💾 Lưu bài viết
                </button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary w-full"
                   style="width:100%;justify-content:center;margin-top:8px;">
                    Hủy
                </a>
            </div>

            {{-- Category --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Chủ đề</div>
                <div class="form-group" style="margin-bottom:0;">
                    <select id="article-category" name="category_id"
                            class="admin-form-control @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Chọn chủ đề --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Image --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Ảnh bài viết</div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" id="article-image" name="image"
                           class="admin-form-control"
                           placeholder="https://picsum.photos/800/450"
                           value="{{ old('image') }}"
                           oninput="previewImg(this.value)">
                    <span class="form-hint">Nhập URL ảnh (https://...)</span>
                </div>
                <div id="img-preview" style="margin-top:var(--space-sm);display:none;">
                    <img id="img-preview-src" src="" alt="Preview"
                         style="width:100%;border-radius:var(--rounded-md);aspect-ratio:16/9;object-fit:cover;">
                </div>
            </div>

            {{-- Meta --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Thông tin bổ sung</div>
                <div class="form-group">
                    <label class="form-label" for="article-author">Tác giả</label>
                    <input type="text" id="article-author" name="author"
                           class="admin-form-control"
                           placeholder="Tên tác giả"
                           value="{{ old('author', 'Ban biên tập') }}">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="article-tags">Thẻ (tags)</label>
                    <input type="text" id="article-tags" name="tags"
                           class="admin-form-control"
                           placeholder="tag1, tag2, tag3"
                           value="{{ old('tags') }}">
                    <span class="form-hint">Phân cách bằng dấu phẩy</span>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewImg(url) {
    const preview = document.getElementById('img-preview');
    const img = document.getElementById('img-preview-src');
    if (url && url.startsWith('http')) {
        img.src = url;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
// Init preview if value exists
const imgInput = document.getElementById('article-image');
if (imgInput && imgInput.value) previewImg(imgInput.value);
</script>
@endpush

@endsection
