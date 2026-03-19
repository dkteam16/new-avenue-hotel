@extends('layouts.admin')
@section('title', 'Bookings – Admin')
@section('page-title', 'Manage Bookings')
@section('content')

<!-- FILTER -->
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-600 small">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">All Statuses</option>
          <option value="pending"   {{ request('status') === 'pending'    ? 'selected' : '' }}>Pending</option>
          <option value="confirmed" {{ request('status') === 'confirmed'  ? 'selected' : '' }}>Confirmed</option>
          <option value="cancelled" {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-600 small">Date From</label>
        <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-600 small">Date To</label>
        <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}">
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm fw-bold px-4" style="background:#C9A84C;color:#000;">Filter</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary px-3">Clear</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">All Bookings ({{ $bookings->total() }})</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Guest</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Nights</th>
            <th>Total</th>
            <th>Rate</th>
            <th>Status</th>
            <th>Payment</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $b)
          <tr>
            <td class="text-muted small">{{ $b->id }}</td>
            <td>
              <div class="fw-600 small">{{ $b->user->name }}</div>
              <div class="text-muted" style="font-size:12px;">{{ $b->user->phone }}</div>
            </td>
            <td class="small fw-600">{{ $b->room->name }}</td>
            <td class="small">{{ \Carbon\Carbon::parse($b->check_in)->format('M j, Y') }}</td>
            <td class="small">{{ \Carbon\Carbon::parse($b->check_out)->format('M j, Y') }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($b->check_in)->diffInDays($b->check_out) }}</td>
            <td class="fw-bold">${{ number_format($b->total_price, 2) }}</td>
            <td>
              @if($b->rate_type === 'non_refundable')
                <span class="badge" style="background:#fff3cd;color:#856404;font-size:11px;">NR</span>
              @else
                <span class="badge bg-light text-muted" style="font-size:11px;">Flex</span>
              @endif
            </td>
            <td><span class="badge-status badge-status-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
            <td>
              @if($b->payment_status === 'paid')
                <span class="badge-status badge-status-confirmed">Paid</span>
              @elseif($b->payment_status === 'refunded')
                <span class="badge-status badge-status-cancelled">Refunded</span>
              @elseif($b->payment_status === 'partially_refunded')
                <span class="badge-status badge-status-pending">Partial</span>
              @else
                <span class="badge-status badge-status-pending">{{ ucfirst($b->payment_status) }}</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1">
                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">View</a>
                @if($b->status === 'pending')
                  <form action="{{ route('admin.bookings.confirm', $b) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-success py-0 px-2">Confirm</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="11" class="text-center text-muted py-4">No bookings found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">{{ $bookings->withQueryString()->links() }}</div>
  </div>
</div>

@endsection
