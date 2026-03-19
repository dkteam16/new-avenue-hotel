@extends('layouts.app')
@section('title', 'Book – ' . $room->name . ' – New Avenue Hotel')
@section('content')

<div class="booking-page">
  <div class="container-xl">
    <div class="row g-4">

      <!-- BOOKING FORM -->
      <div class="col-lg-7">
        <div class="booking-form-card">
          <h2 class="fw-bold text-white mb-1" style="font-family:'Playfair Display',serif;">Complete Your Booking</h2>
          <p class="text-muted-gold mb-4">Fill in your details to reserve {{ $room->name }}</p>

          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
          @endif

          <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">

            <!-- DATES -->
            <div class="row g-3 mb-4">
              <div class="col-12"><h6 class="text-gold fw-bold text-uppercase" style="letter-spacing:2px; font-size:13px;">Stay Dates</h6></div>
              <div class="col-md-6">
                <label class="form-label">Check-in Date</label>
                <input type="date" name="check_in" id="check_in" class="form-control" value="{{ request('check_in', old('check_in')) }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Check-out Date</label>
                <input type="date" name="check_out" id="check_out" class="form-control" value="{{ request('check_out', old('check_out')) }}" required>
              </div>
            </div>

            <!-- GUESTS -->
            <div class="row g-3 mb-4">
              <div class="col-12"><h6 class="text-gold fw-bold text-uppercase" style="letter-spacing:2px; font-size:13px;">Guests</h6></div>
              <div class="col-md-6">
                <label class="form-label">Adults</label>
                <select name="adults" class="form-select" required>
                  @for($i=1;$i<=6;$i++)<option value="{{ $i }}" {{ old('adults') == $i ? 'selected' : '' }}>{{ $i }} Adult{{ $i>1?'s':'' }}</option>@endfor
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Children</label>
                <select name="children" class="form-select">
                  @for($i=0;$i<=6;$i++)<option value="{{ $i }}" {{ old('children') == $i ? 'selected' : '' }}>{{ $i }} {{ $i==1?'Child':'Children' }}</option>@endfor
                </select>
              </div>
            </div>

            <!-- RATE TYPE -->
            <div class="mb-4">
              <h6 class="text-gold fw-bold text-uppercase mb-3" style="letter-spacing:2px; font-size:13px;">Rate Type</h6>
              <div class="row g-2">
                <div class="col-md-6">
                  <label class="d-block cursor-pointer">
                    <input type="radio" name="rate_type" id="rate_type" value="refundable" class="d-none rate-radio" {{ old('rate_type','refundable')==='refundable'?'checked':'' }}>
                    <div class="rate-card p-3 border border-secondary rounded-3" style="background:rgba(255,255,255,0.04); cursor:pointer;">
                      <div class="fw-bold text-white">Standard Rate</div>
                      <div class="text-muted-gold small">Free cancellation up to 24hrs</div>
                    </div>
                  </label>
                </div>
                <div class="col-md-6">
                  <label class="d-block cursor-pointer">
                    <input type="radio" name="rate_type" id="rate_type_nr" value="non_refundable" class="d-none rate-radio" {{ old('rate_type')==='non_refundable'?'checked':'' }}>
                    <div class="rate-card p-3 border rounded-3" style="border-color:var(--gold)!important; background:rgba(201,168,76,0.07); cursor:pointer;">
                      <div class="fw-bold text-gold">Non-Refundable <span class="badge" style="background:var(--accent); font-size:11px;">Save 15%</span></div>
                      <div class="text-muted-gold small">No cancellations or refunds</div>
                    </div>
                  </label>
                </div>
              </div>
            </div>

            @guest
            <!-- GUEST DETAILS (only if not logged in) -->
            <div class="mb-4">
              <h6 class="text-gold fw-bold text-uppercase mb-3" style="letter-spacing:2px; font-size:13px;">Your Details</h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">First Name</label>
                  <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Last Name</label>
                  <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
              </div>
            </div>
            @endguest

            <button type="submit" class="btn btn-gold w-100 py-3 fw-bold fs-5" style="letter-spacing:1px;">
              <i class="bi bi-lock-fill me-2"></i>Proceed to Secure Payment
            </button>
            <p class="text-center text-muted-gold mt-2 small"><i class="bi bi-shield-check me-1"></i>Powered by Stripe — Your payment is secure</p>
          </form>
        </div>
      </div>

      <!-- ROOM SUMMARY -->
      <div class="col-lg-5">
        <div class="room-summary-card sticky-top" style="top:100px;">
          <div class="room-img-wrap rounded-3 overflow-hidden mb-3">
            @if($room->image)
              <img src="{{ asset('storage/'.$room->image) }}" style="width:100%;height:200px;object-fit:cover;" alt="{{ $room->name }}">
            @else
              <img src="{{ $room->placeholder_image }}" style="width:100%;height:200px;object-fit:cover;" alt="{{ $room->name }}">
            @endif
          </div>

          @if($room->is_popular)
            <span class="badge mb-2" style="background:var(--gold);color:var(--dark);font-size:12px;">⭐ Most Popular</span>
          @endif

          <h4 class="text-white fw-bold mb-1" style="font-family:'Playfair Display',serif;">{{ $room->name }}</h4>
          <p class="text-muted-gold mb-3" style="font-size:15px;">{{ $room->tagline }}</p>

          <div class="mb-3">
            @foreach($room->feature_list as $f)
              <span class="room-feature-badge">{{ $f }}</span>
            @endforeach
          </div>

          <hr style="border-color:rgba(255,255,255,0.1);">

          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted-gold">Weekday price</span>
            @if($room->weekday_price)
              <span class="text-white fw-bold">${{ number_format($room->weekday_price,0) }}/night</span>
            @else
              <span class="text-white fw-bold">${{ number_format($room->price_per_night,0) }}/night</span>
            @endif
          </div>
          @if($room->weekend_price)
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted-gold">Weekend price</span>
            <span class="text-white fw-bold">${{ number_format($room->weekend_price,0) }}/night</span>
          </div>
          @endif
          @if($room->weekly_price)
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted-gold">Weekly rate</span>
            <span class="text-white fw-bold">${{ number_format($room->weekly_price,0) }}/week</span>
          </div>
          @endif

          <hr style="border-color:rgba(255,255,255,0.1);">

          <!-- LIVE PRICE PREVIEW -->
          <div id="price_preview"
               data-weekday="{{ $room->weekday_price ?? 0 }}"
               data-weekend="{{ $room->weekend_price ?? 0 }}"
               data-has-weekend="{{ $room->has_weekend_pricing ? '1' : '0' }}"
               data-has-weekly="{{ $room->has_weekly_pricing ? '1' : '0' }}"
               data-weekly="{{ $room->weekly_price ?? 0 }}"
               data-daily="{{ $room->price_per_night ?? 0 }}">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted-gold">Duration</span>
              <span class="text-white fw-bold" id="nights_count">Select dates</span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-gold fw-bold fs-5">Estimated Total</span>
              <span class="text-gold fw-bold fs-5" id="total_price_display">—</span>
            </div>
          </div>

          <div class="mt-3 p-3 rounded-3" style="background:rgba(201,168,76,0.08); border:1px solid rgba(201,168,76,0.2);">
            <p class="text-muted-gold mb-0 small"><i class="bi bi-info-circle me-2 text-gold"></i>Select check-in/out dates above to see your total price. Non-refundable rate includes 15% discount.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@push('scripts')
<script>
// Rate card highlight
document.querySelectorAll('.rate-radio').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelectorAll('.rate-card').forEach(c => {
      c.style.borderColor = 'rgba(255,255,255,0.2)';
      c.style.background  = 'rgba(255,255,255,0.04)';
    });
    const card = r.nextElementSibling;
    card.style.borderColor = 'var(--gold)';
    card.style.background  = 'rgba(201,168,76,0.1)';
    calculatePrice();
  });
  if (r.checked) {
    const card = r.nextElementSibling;
    card.style.borderColor = 'var(--gold)';
    card.style.background  = 'rgba(201,168,76,0.1)';
  }
});
</script>



<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});

$('#bookingForm').submit(function (e) {
    e.preventDefault();

    $.ajax({
        url: "/book",
        type: "POST",
        data: $(this).serialize(),
        success: function (res) {
            if (res.redirect_url) {
                window.location.href = res.redirect_url;
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);
        }
    });
});
</script>

@endpush

@endsection
