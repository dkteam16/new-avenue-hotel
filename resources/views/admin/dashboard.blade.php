@extends('layouts.admin')
@section('title', 'Dashboard – New Avenue Hotel Admin')
@section('page-title', 'Dashboard')
@section('content')

<!-- STATS -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-value">{{ $stats['total_bookings'] }}</div>
      <div class="stat-label">Total Bookings</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left-color:#28a745;">
      <div class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</div>
      <div class="stat-label">Total Revenue</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left-color:#17a2b8;">
      <div class="stat-value">{{ $stats['total_rooms'] }}</div>
      <div class="stat-label">Total Rooms</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card" style="border-left-color:#ffc107;">
      <div class="stat-value">{{ $stats['pending_bookings'] }}</div>
      <div class="stat-label">Pending Bookings</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- RECENT BOOKINGS -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Bookings</span>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm" style="background:#C9A84C;color:#000;font-weight:600;">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Guest</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentBookings as $b)
              <tr>
                <td class="text-muted small">{{ $b->id }}</td>
                <td>
                  <div class="fw-600">{{ $b->user->name }}</div>
                  <div class="text-muted small">{{ $b->user->email }}</div>
                </td>
                <td class="small">{{ $b->room->name }}</td>
                <td class="small">{{ \Carbon\Carbon::parse($b->check_in)->format('M j, Y') }}</td>
                <td class="fw-bold">${{ number_format($b->total_price, 2) }}</td>
                <td>
                  <span class="badge-status badge-status-{{ $b->status }}">{{ ucfirst($b->status) }}</span>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ROOM STATUS -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Room Status</span>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-sm btn-outline-secondary btn-sm">Manage</a>
      </div>
      <div class="card-body p-0">
        @foreach($rooms as $room)
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
          <div>
            <div class="fw-600 small">{{ $room->name }}</div>
            <div class="text-muted" style="font-size:12px;">${{ $room->display_price }}/night</div>
          </div>
          <span class="badge-status badge-status-{{ $room->status === 'available' ? 'confirmed' : 'cancelled' }}">
            {{ ucfirst($room->status) }}
          </span>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

@endsection
