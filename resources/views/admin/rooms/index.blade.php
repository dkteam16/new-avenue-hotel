@extends('layouts.admin')
@section('title', 'Rooms – Admin')
@section('page-title', 'Manage Rooms')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <p class="text-muted mb-0">{{ $rooms->count() }} rooms configured</p>
  <a href="{{ route('admin.rooms.create') }}" class="btn" style="background:#C9A84C;color:#000;font-weight:700;">
    <i class="bi bi-plus-lg me-2"></i>Add Room
  </a>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Room</th>
            <th>Type</th>
            <th>Weekday</th>
            <th>Weekend</th>
            <th>Weekly</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rooms as $room)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                @if($room->image)
                  <img src="{{ asset('storage/'.$room->image) }}" style="width:50px;height:50px;object-fit:cover;border-radius:6px;" alt="">
                @else
                  <div style="width:50px;height:50px;background:#f0f0f0;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-door-open text-muted"></i>
                  </div>
                @endif
                <div>
                  <div class="fw-bold">{{ $room->name }}</div>
                  <div class="text-muted small">{{ $room->room_number }}</div>
                </div>
              </div>
            </td>
            <td><span class="badge bg-secondary">{{ ucfirst($room->room_type) }}</span></td>
            <td>${{ number_format($room->weekday_price ?? $room->price_per_night, 0) }}</td>
            <td>{{ $room->weekend_price ? '$'.number_format($room->weekend_price,0) : '—' }}</td>
            <td>{{ $room->weekly_price ? '$'.number_format($room->weekly_price,0) : '—' }}</td>
            <td>
              <span class="badge-status badge-status-{{ $room->status === 'available' ? 'confirmed' : 'cancelled' }}">
                {{ ucfirst($room->status) }}
              </span>
            </td>
            <td>
              <div class="d-flex gap-2">
                <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                      onsubmit="return confirm('Delete this room?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
