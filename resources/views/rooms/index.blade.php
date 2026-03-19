@extends('layouts.app')
@section('title', 'Rooms & Suites – New Avenue Hotel')
@section('content')

<div class="rooms-page">
  <!-- HERO -->
  <div class="rooms-hero text-center">
    <div class="container">
      <div class="section-label justify-content-center">Accommodations</div>
      <h1 class="section-title">Rooms & <em>Suites</em></h1>
      <p class="section-sub mx-auto mt-3">Every room newly renovated. Microwave, fridge, free WiFi & free parking included.</p>
    </div>
  </div>

  <!-- FILTER BAR -->
  <div class="py-4" style="background:var(--charcoal); border-bottom:1px solid rgba(255,255,255,0.06);">
    <div class="container-xl">
      <form method="GET" action="{{ route('rooms.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="text-muted-gold small fw-bold">Check-in</label>
          <input type="date" name="check_in" class="form-control" style="background:rgba(255,255,255,0.06);border-color:rgba(255,255,255,0.12);color:var(--text);" value="{{ request('check_in') }}">
        </div>
        <div class="col-md-3">
          <label class="text-muted-gold small fw-bold">Check-out</label>
          <input type="date" name="check_out" class="form-control" style="background:rgba(255,255,255,0.06);border-color:rgba(255,255,255,0.12);color:var(--text);" value="{{ request('check_out') }}">
        </div>
        <div class="col-md-2">
          <label class="text-muted-gold small fw-bold">Room Type</label>
          <select name="room_type" class="form-select" style="background:rgba(255,255,255,0.06);border-color:rgba(255,255,255,0.12);color:var(--text);">
            <option value="">All Types</option>
            <option value="standard" {{ request('room_type') === 'standard' ? 'selected' : '' }}>Standard</option>
            <option value="suite"    {{ request('room_type') === 'suite'    ? 'selected' : '' }}>Suite</option>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-gold w-100 fw-bold">Filter</button>
        </div>
        <div class="col-md-2">
          <a href="{{ route('rooms.index') }}" class="btn btn-outline-gold w-100">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <!-- ROOMS GRID -->
  <div class="container-xl py-5">
    @if($rooms->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:60px; margin-bottom:20px;">🛏️</div>
        <h4 class="text-white">No rooms found</h4>
        <p class="text-muted-gold">Try adjusting your filters or <a href="{{ route('rooms.index') }}" class="text-gold">view all rooms</a>.</p>
      </div>
    @else
      <div class="row g-4">
        @foreach($rooms as $room)
        <div class="col-md-6 col-xl-4">
          <div class="room-card h-100">
            <div class="room-img-wrap">
              @if($room->image)
                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}">
              @else
                <img src="{{ $room->placeholder_image }}" alt="{{ $room->name }}">
              @endif
              @if($room->is_popular)
                <div class="room-tag">⭐ Most Popular</div>
              @endif
              @if($room->status !== 'available')
                <div class="room-tag" style="background:#666; left:auto; right:14px;">Unavailable</div>
              @endif
            </div>
            <div class="p-4 d-flex flex-column h-100">
              <div class="mb-1 text-muted-gold" style="font-size:12px; letter-spacing:2px; text-transform:uppercase;">{{ ucfirst($room->room_type) }}</div>
              <h5 class="fw-bold text-white mb-1" style="font-family:'Playfair Display',serif; font-size:22px;">{{ $room->name }}</h5>
              <p class="text-muted-gold mb-3" style="font-size:15px; line-height:1.6; flex-grow:1;">{{ $room->description }}</p>
              <div class="mb-3">
                @foreach($room->feature_list as $f)
                  <span class="room-feature-badge">{{ $f }}</span>
                @endforeach
              </div>
              <div class="d-flex justify-content-between align-items-end border-top border-secondary pt-3">
                <div>
                  <div class="text-muted-gold" style="font-size:12px;">FROM</div>
                  <div class="price-amount">${{ $room->display_price }}</div>
                  <div class="price-per">/ weekday night</div>
                  @if($room->weekend_price)
                    <div class="price-weekend">${{ number_format($room->weekend_price,0) }} / weekend</div>
                  @endif
                  @if($room->weekly_price)
                    <div class="price-weekend">Weekly: ${{ number_format($room->weekly_price,0) }}</div>
                  @endif
                </div>
                @if($room->status === 'available')
                  <a href="{{ route('booking.create', $room) }}{{ request('check_in') ? '?check_in='.request('check_in').'&check_out='.request('check_out') : '' }}"
                     class="btn btn-gold btn-sm px-4 fw-bold">Book Now</a>
                @else
                  <span class="btn btn-sm btn-secondary disabled">Unavailable</span>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif
  </div>
</div>

@endsection
