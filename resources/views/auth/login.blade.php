@extends('layouts.app')
@section('title', 'Login – New Avenue Hotel')
@section('content')

<div class="auth-page py-5">
  <div class="container d-flex justify-content-center">
    <div class="auth-card">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-gold" style="font-family:'Playfair Display',serif;">Welcome Back</h2>
        <p class="text-muted-gold">Sign in to manage your bookings</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Your password" required>
        </div>
        <div class="mb-4 d-flex justify-content-between align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-muted-gold" for="remember">Remember me</label>
          </div>
        </div>
        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold fs-6">Sign In</button>
      </form>

      <hr style="border-color:rgba(255,255,255,0.1); margin:24px 0;">
      <p class="text-center text-muted-gold mb-0">
        Don't have an account? <a href="{{ route('register') }}" class="text-gold fw-bold">Register here</a>
      </p>
    </div>
  </div>
</div>

@endsection
