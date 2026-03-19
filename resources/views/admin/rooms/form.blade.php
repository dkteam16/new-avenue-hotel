@extends('layouts.admin')
@section('title', isset($room) ? 'Edit Room' : 'Add Room')
@section('page-title', isset($room) ? 'Edit Room' : 'Add New Room')
@section('content')

<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body p-4">
        <form action="{{ isset($room) ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @if(isset($room)) @method('PUT') @endif

          @if($errors->any())
            <div class="alert alert-danger mb-3">
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
          @endif

          <div class="row g-3 mb-4">
            <div class="col-12"><h6 class="fw-bold text-muted text-uppercase" style="font-size:12px;letter-spacing:2px;">Basic Info</h6></div>
            <div class="col-md-8">
              <label class="form-label fw-600">Room Name</label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $room->name ?? '') }}" placeholder="e.g. Queen Room" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-600">Room Number</label>
              <input type="text" name="room_number" class="form-control" value="{{ old('room_number', $room->room_number ?? '') }}" placeholder="101">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Room Type</label>
              <select name="room_type" class="form-select" required>
                <option value="standard" {{ old('room_type', $room->room_type ?? '') === 'standard' ? 'selected' : '' }}>Standard</option>
                <option value="suite"    {{ old('room_type', $room->room_type ?? '') === 'suite'    ? 'selected' : '' }}>Suite</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-600">Status</label>
              <select name="status" class="form-select" required>
                <option value="available"   {{ old('status', $room->status ?? 'available') === 'available'   ? 'selected' : '' }}>Available</option>
                <option value="maintenance" {{ old('status', $room->status ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                <option value="unavailable" {{ old('status', $room->status ?? '') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-600">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Describe this room...">{{ old('description', $room->description ?? '') }}</textarea>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-12"><h6 class="fw-bold text-muted text-uppercase" style="font-size:12px;letter-spacing:2px;">Pricing</h6></div>
            <div class="col-md-4">
              <label class="form-label fw-600">Price Per Night ($)</label>
              <input type="number" name="price_per_night" class="form-control" step="0.01" value="{{ old('price_per_night', $room->price_per_night ?? '') }}" placeholder="99.00">
              <small class="text-muted">Used for Condo Suite daily rate</small>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-600">Weekday Price ($)</label>
              <input type="number" name="weekday_price" class="form-control" step="0.01" value="{{ old('weekday_price', $room->weekday_price ?? '') }}" placeholder="99.00">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-600">Weekend Price ($)</label>
              <input type="number" name="weekend_price" class="form-control" step="0.01" value="{{ old('weekend_price', $room->weekend_price ?? '') }}" placeholder="130.00">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-600">Weekly Price ($)</label>
              <input type="number" name="weekly_price" class="form-control" step="0.01" value="{{ old('weekly_price', $room->weekly_price ?? '') }}" placeholder="950.00">
            </div>
            <div class="col-md-4 d-flex align-items-end pb-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="has_weekend_pricing" id="has_weekend_pricing" value="1"
                       {{ old('has_weekend_pricing', $room->has_weekend_pricing ?? 0) ? 'checked' : '' }}>
                <label class="form-check-label fw-600" for="has_weekend_pricing">Has Weekend Pricing</label>
              </div>
            </div>
            <div class="col-md-4 d-flex align-items-end pb-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="has_weekly_pricing" id="has_weekly_pricing" value="1"
                       {{ old('has_weekly_pricing', $room->has_weekly_pricing ?? 0) ? 'checked' : '' }}>
                <label class="form-check-label fw-600" for="has_weekly_pricing">Has Weekly Pricing</label>
              </div>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-12"><h6 class="fw-bold text-muted text-uppercase" style="font-size:12px;letter-spacing:2px;">Amenities</h6></div>
            @foreach(['ac'=>'AC','wifi'=>'WiFi','tv'=>'TV','balcony'=>'Balcony'] as $key=>$label)
            <div class="col-md-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="{{ $key }}" id="{{ $key }}" value="1"
                       {{ old($key, $room->{$key} ?? 0) ? 'checked' : '' }}>
                <label class="form-check-label fw-600" for="{{ $key }}">{{ $label }}</label>
              </div>
            </div>
            @endforeach
            <div class="col-md-4">
              <label class="form-label fw-600">Bed Count</label>
              <select name="bed_count" class="form-select">
                @for($i=1;$i<=4;$i++)<option value="{{ $i }}" {{ old('bed_count', $room->bed_count ?? 1) == $i ? 'selected' : '' }}>{{ $i }} Bed{{ $i>1?'s':'' }}</option>@endfor
              </select>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-600">Room Image</label>
            @if(isset($room) && $room->image)
              <div class="mb-2">
                <img src="{{ asset('storage/'.$room->image) }}" style="height:100px;border-radius:6px;object-fit:cover;" alt="">
                <div class="text-muted small mt-1">Current image — upload new to replace</div>
              </div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn px-5 fw-bold" style="background:#C9A84C;color:#000;">
              {{ isset($room) ? 'Update Room' : 'Create Room' }}
            </button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
          </div>
        </form>

        @include('admin.rooms._images', ['room' => $room])
      </div>
    </div>
  </div>
</div>

@endsection
