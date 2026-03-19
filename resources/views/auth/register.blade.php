@extends('layouts.app')
@section('title', 'Register – New Avenue Hotel')
@section('content')

<div class="auth-page py-5">
  <div class="container d-flex justify-content-center">
    <div class="auth-card" style="max-width:520px;">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-gold" style="font-family:'Playfair Display',serif;">Create Account</h2>
        <p class="text-muted-gold">Register to book and manage your stays</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="John" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Doe" required>
          </div>
          <div class="col-12">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
          </div>
          <div class="col-12">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+1 (204) 555-0000" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
          </div>
          <div class="col-12 mt-2">
            <button type="submit" class="btn btn-gold w-100 py-3 fw-bold fs-6">Create Account</button>
          </div>
        </div>
      </form>

      <hr style="border-color:rgba(255,255,255,0.1); margin:24px 0;">
      <p class="text-center text-muted-gold mb-0">
        Already have an account? <a href="{{ route('login') }}" class="text-gold fw-bold">Sign in</a>
      </p>
    </div>
  </div>
</div>

@endsection
