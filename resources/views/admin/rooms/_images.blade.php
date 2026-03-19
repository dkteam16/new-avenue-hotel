{{--
    resources/views/admin/rooms/_images.blade.php

    Drop this into your room edit/create form blade:
        @include('admin.rooms._images', ['room' => $room])

    Requires: $room (Room model, must already exist / be saved)
--}}

@if(!$room->exists)
    <div class="alert alert-info">Save the room first, then you can upload images.</div>
@else

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="fw-semibold">📷 Room Images</span>
        <small class="text-muted">Drag to reorder · Click ⭐ to set cover (shown on frontend)</small>
    </div>
    <div class="card-body">

        {{-- ── Upload form ──────────────────────────────────────────── --}}
        <form method="POST"
              enctype="multipart/form-data"
              action="{{ route('admin.rooms.images.store', $room) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Upload Images</label>
                <input type="file"
                       name="images[]"
                       class="form-control @error('images.*') is-invalid @enderror"
                       multiple
                       accept="image/*">
                <div class="form-text">You can select multiple files at once. Max 5 MB each.</div>
                @error('images.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Upload</button>
        </form>

        <hr>

        {{-- ── Image grid ───────────────────────────────────────────── --}}
        @php $images = $room->images; @endphp

        @if($images->isEmpty())
            <p class="text-muted text-center py-3">No images yet. Upload some above.</p>
        @else
            <div id="room-image-grid"
                 class="row g-3 mt-1"
                 data-reorder-url="{{ route('admin.rooms.images.reorder', $room) }}">

                @foreach($images as $img)
                <div class="col-6 col-md-4 col-lg-3 room-image-item" data-id="{{ $img->id }}">
                    <div class="card h-100 {{ $img->is_cover ? 'border-warning border-2' : '' }}"
                         style="position:relative;">

                        {{-- Cover badge --}}
                        @if($img->is_cover)
                            <span class="badge bg-warning text-dark"
                                  style="position:absolute;top:6px;left:6px;z-index:2;">
                                ⭐ Cover
                            </span>
                        @endif

                        {{-- Drag handle --}}
                        <span class="drag-handle"
                              style="position:absolute;top:6px;right:6px;z-index:2;
                                     background:rgba(0,0,0,.45);color:#fff;
                                     border-radius:4px;padding:2px 6px;cursor:grab;font-size:.75rem;">
                            ⠿
                        </span>

                        {{-- Image --}}
                        <img src="{{ $img->url }}"
                             alt="{{ $img->caption ?: 'Room image' }}"
                             style="width:100%;height:130px;object-fit:cover;border-radius:4px 4px 0 0;">

                        <div class="card-body p-2">

                            {{-- Caption --}}
                            <form method="POST"
                                  action="{{ route('admin.rooms.images.caption', [$room, $img]) }}"
                                  class="mb-2">
                                @csrf @method('PATCH')
                                <div class="input-group input-group-sm">
                                    <input type="text"
                                           name="caption"
                                           class="form-control form-control-sm"
                                           placeholder="Caption…"
                                           value="{{ $img->caption }}">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">✓</button>
                                </div>
                            </form>

                            <div class="d-flex gap-1">
                                {{-- Set as cover --}}
                                @unless($img->is_cover)
                                <form method="POST"
                                      action="{{ route('admin.rooms.images.set-cover', [$room, $img]) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-warning w-100"
                                            title="Set as cover image">
                                        ⭐ Set Cover
                                    </button>
                                </form>
                                @endunless

                                {{-- Delete --}}
                                <form method="POST"
                                      action="{{ route('admin.rooms.images.destroy', [$room, $img]) }}"
                                      onsubmit="return confirm('Delete this image?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete image">🗑</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach

            </div>{{-- /grid --}}
        @endif

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
(function () {
    const grid = document.getElementById('room-image-grid');
    if (!grid) return;

    Sortable.create(grid, {
        animation: 150,
        handle: '.drag-handle',
        onEnd: function () {
            const order = [...grid.querySelectorAll('.room-image-item')]
                           .map(el => el.dataset.id);
            fetch(grid.dataset.reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order })
            });
        }
    });
})();
</script>
@endpush

@endif {{-- room->exists --}}
