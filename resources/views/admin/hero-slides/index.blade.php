{{-- resources/views/admin/hero-slides/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Hero Slides')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-0">Hero Slides</h2>
            <p class="text-muted small mb-0">Drag rows to reorder. Changes save instantly.</p>
        </div>
        <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary">
            + Add Slide
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="30"></th>
                        <th width="80">Image</th>
                        <th>Title</th>
                        <th>Badge</th>
                        <th>Pills</th>
                        <th width="80" class="text-center">Active</th>
                        <th width="130" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="sortable-slides">
                    @forelse($slides as $slide)
                        <tr data-id="{{ $slide->id }}" style="cursor:grab;">
                            <td class="text-muted ps-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M2 4h12v1H2zm0 4h12v1H2zm0 4h12v1H2z"/>
                                </svg>
                            </td>
                            <td>
                                @if($slide->bg_image)
                                    <img src="{{ $slide->bg_image_url }}"
                                         alt="slide bg"
                                         style="width:70px;height:44px;object-fit:cover;border-radius:4px;">
                                @else
                                    <div style="width:70px;height:44px;background:{{ $slide->bg_color ?: '#1a1a2e' }};border-radius:4px;"></div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $slide->title }}</span>
                                @if($slide->title_highlight)
                                    <em class="text-warning ms-1">{{ $slide->title_highlight }}</em>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $slide->badge_text }}</td>
                            <td class="small text-muted">
                                {{ collect($slide->pills)->take(3)->implode(', ') }}
                                @if(count($slide->pills ?? []) > 3)
                                    <span class="badge bg-secondary ms-1">+{{ count($slide->pills) - 3 }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form method="POST"
                                      action="{{ route('admin.hero-slides.toggle', $slide) }}"
                                      class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm {{ $slide->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                        {{ $slide->is_active ? 'ON' : 'OFF' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}"
                                   class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.hero-slides.destroy', $slide) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this slide?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Del</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                No slides yet.
                                <a href="{{ route('admin.hero-slides.create') }}">Create your first slide →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
Sortable.create(document.getElementById('sortable-slides'), {
    animation: 150,
    onEnd: function () {
        const order = [...document.querySelectorAll('#sortable-slides tr[data-id]')]
                       .map(tr => tr.dataset.id);
        fetch('{{ route('admin.hero-slides.reorder') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order })
        });
    }
});
</script>
@endpush
