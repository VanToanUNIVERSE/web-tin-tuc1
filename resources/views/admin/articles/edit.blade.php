@extends('layouts.admin')

@section('title', 'Sửa bài viết')
@section('page_title', 'Sửa bài viết')

@section('content')

<div style="display:flex;align-items:center;gap:var(--space-sm);margin-bottom:var(--space-lg);">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm" id="btn-back">← Quay lại</a>
    <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="btn btn-secondary btn-sm" id="btn-view">👁 Xem bài viết</a>
</div>

<form action="{{ route('admin.articles.update', $article) }}" method="POST" id="edit-article-form">
    @csrf
    @method('PUT')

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
                               value="{{ old('title', $article->title) }}" required>
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="article-excerpt">Tóm tắt</label>
                        <textarea id="article-excerpt" name="excerpt"
                                  class="admin-form-control" rows="3">{{ old('excerpt', $article->excerpt) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="article-content">
                            Nội dung <span class="required">*</span>
                        </label>
                        <textarea id="article-content" name="content"
                                  class="admin-form-control @error('content') is-invalid @enderror"
                                  rows="20" required>{{ old('content', $article->content) }}</textarea>
                        @error('content')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex;flex-direction:column;gap:var(--space-md);position:sticky;top:80px;">

            {{-- Publish --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Xuất bản</div>
                <div style="font-size:13px;color:#64748b;margin-bottom:var(--space-sm);">
                    Tạo: {{ $article->created_at->format('d/m/Y H:i') }}
                </div>
                @if ($article->published_at)
                    <div style="font-size:13px;color:#64748b;margin-bottom:var(--space-sm);">
                        Đăng: {{ $article->published_at->format('d/m/Y H:i') }}
                    </div>
                @endif

                <div style="display:flex;flex-direction:column;gap:var(--space-sm);">
                    <label style="display:flex;align-items:center;gap:var(--space-sm);cursor:pointer;">
                        <input type="checkbox" id="is-published" name="is_published" value="1"
                               {{ old('is_published', $article->is_published) ? 'checked' : '' }}
                               style="width:18px;height:18px;cursor:pointer;">
                        <span style="font-size:14px;font-weight:600;">✅ Đã đăng</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:var(--space-sm);cursor:pointer;">
                        <input type="checkbox" id="is-featured" name="is_featured" value="1"
                               {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                               style="width:18px;height:18px;cursor:pointer;">
                        <span style="font-size:14px;font-weight:600;">⭐ Bài viết nổi bật</span>
                    </label>
                </div>

                <div class="divider"></div>

                <button type="submit" class="btn btn-primary w-full" id="submit-update"
                        style="width:100%;justify-content:center;">
                    💾 Cập nhật bài viết
                </button>

                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                      onsubmit="return confirm('Xóa bài viết này vĩnh viễn?')"
                      id="delete-article-form"
                      style="margin-top:8px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full"
                            style="width:100%;justify-content:center;">
                        🗑 Xóa bài viết
                    </button>
                </form>
            </div>

            {{-- Category --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Chủ đề</div>
                <select id="article-category" name="category_id" class="admin-form-control" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Image --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Ảnh bài viết</div>
                <input type="text" id="article-image" name="image"
                       class="admin-form-control"
                       placeholder="https://..."
                       value="{{ old('image', $article->image) }}"
                       oninput="previewImg(this.value)">
                <div id="img-preview" style="margin-top:var(--space-sm);">
                    <img id="img-preview-src" src="{{ $article->image_url }}" alt="Preview"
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
                           value="{{ old('author', $article->author) }}">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="article-tags">Thẻ (tags)</label>
                    <input type="text" id="article-tags" name="tags"
                           class="admin-form-control"
                           placeholder="tag1, tag2"
                           value="{{ old('tags', $article->tags) }}">
                </div>
            </div>

            {{-- Stats --}}
            <div class="admin-form-card">
                <div class="admin-form-section-title" style="margin-bottom:var(--space-md);">Thống kê</div>
                <div style="font-size:14px;color:#374151;">
                    👁 <strong>{{ number_format($article->views) }}</strong> lượt đọc
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewImg(url) {
    const img = document.getElementById('img-preview-src');
    if (url && (url.startsWith('http') || url.startsWith('/'))) {
        img.src = url;
    }
}
</script>
@endpush

@endsection
