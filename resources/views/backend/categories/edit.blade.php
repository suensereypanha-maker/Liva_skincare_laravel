@extends('backend.layouts.app')

@section('title', 'Edit Category — LIVA')

@section('content')
    @php
        $en = $category->translations->where('locale', 'en')->first();
        $km = $category->translations->where('locale', 'km')->first();
        $zh = $category->translations->where('locale', 'zh')->first();
    @endphp

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Edit Category</h4>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- Category Information --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#lang-en"
                                        type="button" role="tab">
                                        English
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#lang-km"
                                        type="button" role="tab">
                                        Khmer (ខ្មែរ)
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#lang-zh"
                                        type="button" role="tab">
                                        Chinese (中文)
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content mb-3">
                                {{-- English --}}
                                <div class="tab-pane fade show active" id="lang-en" role="tabpanel">
                                    <div class="mb-3">
                                        <label class="form-label">Name (English) <span class="text-danger">*</span></label>
                                        <input type="text" name="name_en"
                                            class="form-control @error('name_en') is-invalid @enderror"
                                            value="{{ old('name_en', $en?->name ?? $category->name) }}"
                                            placeholder="Enter category name in English">
                                        @error('name_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="form-label">Description (English)</label>
                                        <textarea name="description_en" rows="4"
                                            class="form-control @error('description_en') is-invalid @enderror"
                                            placeholder="Enter category description in English">{{ old('description_en', $en?->description) }}</textarea>
                                        @error('description_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Khmer --}}
                                <div class="tab-pane fade" id="lang-km" role="tabpanel">
                                    <div class="mb-3">
                                        <label class="form-label">Name (Khmer)</label>
                                        <input type="text" name="name_km"
                                            class="form-control @error('name_km') is-invalid @enderror"
                                            value="{{ old('name_km', $km?->name) }}"
                                            placeholder="បញ្ចូលឈ្មោះប្រភេទជាភាសាខ្មែរ">
                                        @error('name_km')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="form-label">Description (Khmer)</label>
                                        <textarea name="description_km" rows="4"
                                            class="form-control @error('description_km') is-invalid @enderror"
                                            placeholder="បញ្ចូលការពិពណ៌នាជាភាសាខ្មែរ">{{ old('description_km', $km?->description) }}</textarea>
                                        @error('description_km')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Chinese --}}
                                <div class="tab-pane fade" id="lang-zh" role="tabpanel">
                                    <div class="mb-3">
                                        <label class="form-label">Name (Chinese)</label>
                                        <input type="text" name="name_zh"
                                            class="form-control @error('name_zh') is-invalid @enderror"
                                            value="{{ old('name_zh', $zh?->name) }}"
                                            placeholder="请输入中文分类名称">
                                        @error('name_zh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="form-label">Description (Chinese)</label>
                                        <textarea name="description_zh" rows="4"
                                            class="form-control @error('description_zh') is-invalid @enderror"
                                            placeholder="请输入中文分类描述">{{ old('description_zh', $zh?->description) }}</textarea>
                                        @error('description_zh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Slug</label>
                                    <input type="text" name="slug"
                                        class="form-control @error('slug') is-invalid @enderror"
                                        value="{{ old('slug', $category->slug) }}"
                                        placeholder="Auto-generated if left blank">
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Parent Category</label>
                                    <select name="parent_id"
                                        class="form-select @error('parent_id') is-invalid @enderror">
                                        <option value="">— None (Top Level) —</option>
                                        @foreach ($parents as $parent)
                                            <option value="{{ $parent->id }}"
                                                @selected(old('parent_id', $category->parent_id) == $parent->id)>
                                                {{ $parent->translations->first()?->name ?? $parent->name ?? $parent->slug }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" min="0"
                                        class="form-control @error('sort_order') is-invalid @enderror"
                                        value="{{ old('sort_order', $category->sort_order) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image & Status --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0">Image & Status</h6>
                        </div>

                        <div class="card-body">
                            @if ($category->image)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                        alt="{{ $en?->name ?? $category->name }}"
                                        class="img-thumbnail" style="max-height: 140px;">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Category Image</label>
                                <input type="file" name="image" accept="image/*"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="status" value="1"
                                    id="status" @checked(old('status', $category->status))>
                                <label class="form-check-label" for="status">Active</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-lg me-1"></i>
                                Update Category
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
@endsection
