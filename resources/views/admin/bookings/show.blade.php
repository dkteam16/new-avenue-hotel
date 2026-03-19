@extends('layouts.admin')
@section('title', 'Booking #' . $booking->id)
@section('page-title', 'Booking Detail #' . $booking->id)
@section('content')

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Booking #{{ $booking->id }}</span>
        <div class="d-flex gap-2">
          <span class="badge-status badge-status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
          @if($booking->payment_status === 'paid')
            <span class="badge-status badge-status-confirmed">Paid</span>
          @else
            <span class="badge-status badge-status-pending">{{ ucfirst(str_replace('_',' ',$booking->payment_status)) }}</span>
          @endif
        </div>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="text-muted small fw-bold text-uppercase mb-1">Check-in</div>
            <div class="fw-bold">{{ \Carbon\Carbon::parse($booking->check_in)->format('l, M j, Y') }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small fw-bold text-uppercase mb-1">Check-out</div>
            <div class="fw-bold">{{ \Carbon\Carbon::parse($booking->check_out)->format('l, M j, Y') }}</div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Nights</div>
            <div class="fw-bold">{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }}</div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Rate Type</div>
            <div class="fw-bold">{{ $booking->rate_type === 'non_refundable' ? 'Non-Refundable' : 'Standard (Refundable)' }}</div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Total Paid</div>
            <div class="fw-bold fs-5" style="color:#C9A84C;">${{ number_format($booking->total_price, 2) }}</div>
          </div>
          @if($booking->bookingDetail)
          <div class="col-md-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Adults</div>
            <div class="fw-bold">{{ $booking->bookingDetail->adults }}</div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small fw-bold text-uppercase mb-1">Children</div>
            <div class="fw-bold">{{ $booking->bookingDetail->children }}</div>
          </div>
          @endif
          @if($booking->stripe_session_id)
          <div class="col-12">
            <div class="text-muted small fw-bold text-uppercase mb-1">Stripe Session</div>
            <div class="font-monospace small text-muted">{{ $booking->stripe_session_id }}</div>
          </div>
          @endif
        </div>

        @if($booking->status === 'pending')
        <div class="mt-4 pt-3 border-top">
          <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button class="btn fw-bold px-4" style="background:#C9A84C;color:#000;">Confirm Booking</button>
          </form>
        </div>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header">Guest Information</div>
      <div class="card-body">
        <div class="fw-bold mb-1">{{ $booking->user->name }}</div>
        <div class="text-muted small">{{ $booking->user->email }}</div>
        <div class="text-muted small">{{ $booking->user->phone }}</div>
        <div class="text-muted small mt-1">Member since {{ $booking->user->created_at->format('M Y') }}</div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Room Information</div>
      <div class="card-body">
        <div class="fw-bold mb-1">{{ $booking->room->name }}</div>
        <div class="text-muted small">{{ ucfirst($booking->room->room_type) }}</div>
        @if($booking->room->weekday_price)
          <div class="text-muted small">${{ number_format($booking->room->weekday_price,0) }} weekday / ${{ number_format($booking->room->weekend_price,0) }} weekend</div>
        @elseif($booking->room->price_per_night)
          <div class="text-muted small">${{ number_format($booking->room->price_per_night,0) }}/night</div>
        @endif
      </div>
    </div>
  </div>
</div>

<a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary mt-2">← Back to Bookings</a>

@endsection
