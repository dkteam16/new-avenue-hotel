@extends('layouts.app')
@section('title', 'My Bookings – New Avenue Hotel')
@section('content')

<div class="booking-page">
  <div class="container-xl">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
      <div>
        <h2 class="fw-bold text-white mb-1" style="font-family:'Playfair Display',serif;">My Bookings</h2>
        <p class="text-muted-gold mb-0">All your reservations at New Avenue Hotel</p>
      </div>
      <a href="{{ route('rooms.index') }}" class="btn btn-gold px-4 fw-bold"><i class="bi bi-plus-lg me-2"></i>New Booking</a>
    </div>

    @if($bookings->isEmpty())
      <div class="text-center py-5">
        <div style="font-size:70px; margin-bottom:20px;">🛏️</div>
        <h4 class="text-white mb-2">No bookings yet</h4>
        <p class="text-muted-gold mb-4">You haven't made any reservations. Browse our rooms and book your stay!</p>
        <a href="{{ route('rooms.index') }}" class="btn btn-gold px-5 py-3 fw-bold">Browse Rooms</a>
      </div>
    @else
      <div class="d-flex flex-column gap-4">
        @foreach($bookings as $booking)
        <div class="my-booking-card">
          <div class="row g-0">
            <!-- ROOM IMAGE -->
            <div class="col-md-3">
              @if($booking->room->image)
                <img src="{{ asset('storage/'.$booking->room->image) }}" style="width:100%;height:100%;min-height:180px;object-fit:cover;" alt="{{ $booking->room->name }}">
              @else
                <img src="{{ $booking->room->placeholder_image }}" style="width:100%;height:100%;min-height:180px;object-fit:cover;" alt="{{ $booking->room->name }}">
              @endif
            </div>
            <!-- DETAILS -->
            <div class="col-md-9 p-4">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                  <h5 class="text-white fw-bold mb-1" style="font-family:'Playfair Display',serif;">{{ $booking->room->name }}</h5>
                  <div class="text-muted-gold small">Booking #{{ $booking->id }}</div>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                  <span class="booking-status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                  @if($booking->payment_status !== 'paid')
                    <span class="booking-status-pending">{{ ucfirst(str_replace('_',' ',$booking->payment_status)) }}</span>
                  @else
                    <span class="booking-status-confirmed">Paid</span>
                  @endif
                  @if($booking->rate_type === 'non_refundable')
                    <span class="badge" style="background:rgba(201,168,76,0.15);color:var(--gold);font-size:11px;padding:5px 10px;border-radius:100px;">Non-Refundable</span>
                  @endif
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6 col-md-3">
                  <div class="text-muted-gold small">Check-in</div>
                  <div class="text-white fw-bold">{{ \Carbon\Carbon::parse($booking->check_in)->format('M j, Y') }}</div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="text-muted-gold small">Check-out</div>
                  <div class="text-white fw-bold">{{ \Carbon\Carbon::parse($booking->check_out)->format('M j, Y') }}</div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="text-muted-gold small">Nights</div>
                  <div class="text-white fw-bold">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }}</div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="text-muted-gold small">Total Paid</div>
                  <div class="text-gold fw-bold fs-5">${{ number_format($booking->total_price, 2) }}</div>
                </div>
              </div>

              @if($booking->bookingDetail)
              <div class="d-flex gap-3 mb-3">
                <span class="text-muted-gold small"><i class="bi bi-person me-1"></i>{{ $booking->bookingDetail->adults }} adult(s)</span>
                @if($booking->bookingDetail->children)
                <span class="text-muted-gold small"><i class="bi bi-people me-1"></i>{{ $booking->bookingDetail->children }} child(ren)</span>
                @endif
              </div>
              @endif

              <div class="d-flex gap-2 flex-wrap">
                @if($booking->payment_status === 'pending' && $booking->status !== 'cancelled')
                  <a href="{{ route('payment.pay', $booking) }}" class="btn btn-gold btn-sm px-4 fw-bold">
                    <i class="bi bi-credit-card me-2"></i>Pay Now
                  </a>
                @endif

                @if(in_array($booking->status, ['pending','confirmed']) && $booking->payment_status === 'paid' && $booking->rate_type !== 'non_refundable')
                  <form action="{{ route('booking.cancel', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to cancel this booking? Cancellation fees may apply.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm px-4 fw-bold">
                      <i class="bi bi-x-circle me-2"></i>Cancel Booking
                    </button>
                  </form>
                @endif

                @if($booking->status === 'cancelled')
                  <span class="text-muted-gold small d-flex align-items-center gap-1">
                    <i class="bi bi-info-circle"></i>
                    @if($booking->payment_status === 'refunded') Full refund processed
                    @elseif($booking->payment_status === 'partially_refunded') Partial refund processed
                    @elseif($booking->payment_status === 'no_refund') No refund (non-refundable)
                    @else Booking cancelled
                    @endif
                  </span>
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
