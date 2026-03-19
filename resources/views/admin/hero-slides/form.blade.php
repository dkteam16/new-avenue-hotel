{{-- resources/views/admin/hero-slides/form.blade.php --}}
@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Slide' : 'New Slide')

@section('content')
<div class="container-fluid py-4" style="max-width:860px;">

    <div class="mb-4">
        <a href="{{ route('admin.hero-slides.index') }}" class="text-decoration-none text-muted">
            ← Back to slides
        </a>
        <h2 class="fw-bold mt-1 mb-0">{{ $slide->exists ? 'Edit Slide' : 'New Slide' }}</h2>
    </div>

    <form method="POST"
          enctype="multipart/form-data"
          action="{{ $slide->exists
              ? route('admin.hero-slides.update', $slide)
              : route('admin.hero-slides.store') }}">
        @csrf
        @if($slide->exists) @method('PUT') @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- Background --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Background</div>
            <div class="card-body">
                <div class="row g-3 align-items-start">
                    <div class="col-md-8">
                        <label class="form-label">Background Image <small class="text-muted">(max 4 MB)</small></label>
                        <input type="file" name="bg_image" class="form-control" accept="image/*">
                        @if($slide->bg_image)
                            <div class="mt-2">
                                <img src="{{ $slide->bg_image_url }}"
                                     style="height:80px;border-radius:6px;object-fit:cover;">
                                <p class="text-muted small mt-1">Upload a new one to replace.</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fallback Colour</label>
                        <div class="input-group">
                            <input type="color" name="bg_color" class="form-control form-control-color"
                                   value="{{ old('bg_color', $slide->bg_color ?: '#1a1a2e') }}">
                            <span class="input-group-text text-muted small">if no image</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Content</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Badge text</label>
                        <input type="text" name="badge_text" class="form-control"
                               placeholder="🍁 The Pas, Manitoba"
                               value="{{ old('badge_text', $slide->badge_text) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Label (above headline)</label>
                        <input type="text" name="label_text" class="form-control"
                               placeholder="Newly Renovated · Best Value"
                               value="{{ old('label_text', $slide->label_text) }}">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Main Title</label>
                        <input type="text" name="title" class="form-control"
                               placeholder="Stay. Sip."
                               value="{{ old('title', $slide->title) }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Highlighted word <small class="text-warning">(gold italic)</small></label>
                        <input type="text" name="title_highlight" class="form-control"
                               placeholder="Explore."
                               value="{{ old('title_highlight', $slide->title_highlight) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Subtitle / description</label>
                        <textarea name="subtitle" class="form-control" rows="2"
                                  placeholder="Rooms, Bar, VLT Slots, Events…">{{ old('subtitle', $slide->subtitle) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pills <small class="text-muted">(comma-separated)</small></label>
                        <input type="text" name="pills" class="form-control"
                               placeholder="🍸 35+ Cocktails, 🎤 Karaoke Fridays, 🎰 VLT Slots"
                               value="{{ old('pills', implode(', ', $slide->pills ?? [])) }}">
                        <div class="form-text">Each item separated by a comma becomes a pill badge.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Call-to-Action Buttons</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Primary button text</label>
                        <input type="text" name="primary_btn_text" class="form-control"
                               placeholder="Book Your Stay"
                               value="{{ old('primary_btn_text', $slide->primary_btn_text) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Primary button URL</label>
                        <input type="text" name="primary_btn_url" class="form-control"
                               placeholder="#book or /rooms/book"
                               value="{{ old('primary_btn_url', $slide->primary_btn_url) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Secondary button text</label>
                        <input type="text" name="secondary_btn_text" class="form-control"
                               placeholder="View Rooms"
                               value="{{ old('secondary_btn_text', $slide->secondary_btn_text) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Secondary button URL</label>
                        <input type="text" name="secondary_btn_url" class="form-control"
                               placeholder="/rooms"
                               value="{{ old('secondary_btn_url', $slide->secondary_btn_url) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Settings</div>
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label">Sort order</label>
                        <input type="number" name="sort_order" class="form-control"
                               min="0" style="max-width:120px;"
                               value="{{ old('sort_order', $slide->sort_order ?? 0) }}">
                        <div class="form-text">Lower = shown first.</div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox"
                                   name="is_active" id="is_active" value="1"
                                   {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active (visible on site)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-5">
                {{ $slide->exists ? 'Save Changes' : 'Create Slide' }}
            </button>
            <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>

    </form>
</div>
@endsection
