@extends('layouts.admin')

@section('title', 'Quản lý chủ đề')
@section('page_title', 'Quản lý chủ đề')

@section('content')

<div class="grid-2" style="gap:var(--space-xl);align-items:start;">

    {{-- Category List --}}
    <div class="admin-table-wrapper">
        <div class="admin-table-header">
            <span class="admin-table-title">📂 Danh sách chủ đề ({{ $categories->count() }})</span>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Chủ đề</th>
                    <th>Màu sắc</th>
                    <th style="width:80px;">Bài viết</th>
                    <th style="width:140px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:var(--space-sm);">
                                <span style="font-size:24px;">{{ $category->icon }}</span>
                                <div>
                                    <div style="font-weight:600;color:#0f172a;">{{ $category->name }}</div>
                                    <div style="font-size:12px;color:#64748b;">{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $category->color }}" style="text-transform:capitalize;">
                                {{ $category->color }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $category->published_articles_count }}</strong>
                            <span style="font-size:12px;color:#64748b;">/ {{ $category->articles_count }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <button type="button"
                                        onclick="openEditModal({{ json_encode(['id'=>$category->id,'name'=>$category->name,'description'=>$category->description,'color'=>$category->color,'icon'=>$category->icon]) }})"
                                        class="btn btn-secondary btn-sm"
                                        id="edit-cat-{{ $category->id }}">Sửa</button>

                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Xóa chủ đề \'{{ $category->name }}\'?')"
                                      id="delete-cat-{{ $category->id }}"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            id="delete-cat-btn-{{ $category->id }}"
                                            {{ $category->articles_count > 0 ? 'disabled title=\'Không thể xóa chủ đề có bài viết\'' : '' }}>
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Add/Edit Form --}}
    <div>
        {{-- Add Form --}}
        <div class="admin-form-card" id="add-category-form-card">
            <div class="admin-form-section-title" style="margin-bottom:var(--space-lg);">➕ Thêm chủ đề mới</div>
            <form action="{{ route('admin.categories.store') }}" method="POST" id="add-category-form">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="cat-name">
                        Tên chủ đề <span class="required">*</span>
                    </label>
                    <input type="text" id="cat-name" name="name"
                           class="admin-form-control @error('name') is-invalid @enderror"
                           placeholder="VD: Công nghệ"
                           value="{{ old('name') }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="cat-description">Mô tả</label>
                    <textarea id="cat-description" name="description"
                              class="admin-form-control" rows="3"
                              placeholder="Mô tả ngắn về chủ đề...">{{ old('description') }}</textarea>
                </div>

                <div class="grid-2" style="gap:var(--space-sm);">
                    <div class="form-group">
                        <label class="form-label" for="cat-color">Màu sắc <span class="required">*</span></label>
                        <select id="cat-color" name="color" class="admin-form-control" required>
                            <option value="teal"     {{ old('color') == 'teal'     ? 'selected' : '' }}>🟦 Teal (Xanh đậm)</option>
                            <option value="pink"     {{ old('color') == 'pink'     ? 'selected' : '' }}>🩷 Pink (Hồng)</option>
                            <option value="lavender" {{ old('color') == 'lavender' ? 'selected' : '' }}>🟣 Lavender (Tím)</option>
                            <option value="peach"    {{ old('color') == 'peach'    ? 'selected' : '' }}>🍑 Peach (Đào)</option>
                            <option value="ochre"    {{ old('color') == 'ochre'    ? 'selected' : '' }}>🟡 Ochre (Vàng)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cat-icon">Biểu tượng (emoji)</label>
                        <input type="text" id="cat-icon" name="icon"
                               class="admin-form-control"
                               placeholder="📰"
                               value="{{ old('icon') }}"
                               style="font-size:20px;text-align:center;">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full" id="add-cat-submit"
                        style="width:100%;justify-content:center;">
                    ➕ Thêm chủ đề
                </button>
            </form>
        </div>

        {{-- Edit Modal (inline) --}}
        <div class="admin-form-card" id="edit-category-form-card" style="display:none;margin-top:var(--space-md);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-lg);">
                <span class="admin-form-section-title">✏️ Sửa chủ đề</span>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary btn-sm">✕ Đóng</button>
            </div>
            <form action="" method="POST" id="edit-category-form">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label">Tên chủ đề <span class="required">*</span></label>
                    <input type="text" id="edit-cat-name" name="name" class="admin-form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Mô tả</label>
                    <textarea id="edit-cat-description" name="description" class="admin-form-control" rows="3"></textarea>
                </div>
                <div class="grid-2" style="gap:var(--space-sm);">
                    <div class="form-group">
                        <label class="form-label">Màu sắc</label>
                        <select id="edit-cat-color" name="color" class="admin-form-control" required>
                            <option value="teal">🟦 Teal</option>
                            <option value="pink">🩷 Pink</option>
                            <option value="lavender">🟣 Lavender</option>
                            <option value="peach">🍑 Peach</option>
                            <option value="ochre">🟡 Ochre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Biểu tượng</label>
                        <input type="text" id="edit-cat-icon" name="icon" class="admin-form-control" style="font-size:20px;text-align:center;">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full" id="edit-cat-submit"
                        style="width:100%;justify-content:center;">
                    💾 Cập nhật chủ đề
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(data) {
    document.getElementById('edit-cat-name').value        = data.name;
    document.getElementById('edit-cat-description').value = data.description || '';
    document.getElementById('edit-cat-color').value       = data.color;
    document.getElementById('edit-cat-icon').value        = data.icon || '';

    const form = document.getElementById('edit-category-form');
    form.action = '/admin/chu-de/' + data.id;

    document.getElementById('edit-category-form-card').style.display = 'block';
    document.getElementById('edit-category-form-card').scrollIntoView({ behavior: 'smooth' });
}

function closeEditModal() {
    document.getElementById('edit-category-form-card').style.display = 'none';
}
</script>
@endpush

@endsection
