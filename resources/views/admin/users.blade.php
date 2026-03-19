@extends('layouts.admin')
@section('title', 'Users – Admin')
@section('page-title', 'Manage Users')
@section('content')

<div class="card">
  <div class="card-header">All Users ({{ $users->total() }})</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Bookings</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
          <tr>
            <td class="text-muted small">{{ $user->id }}</td>
            <td class="fw-600">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone ?? '—' }}</td>
            <td><span class="badge bg-light text-dark">{{ $user->bookings_count }}</span></td>
            <td class="text-muted small">{{ $user->created_at->format('M j, Y') }}</td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
  </div>
</div>

@endsection
