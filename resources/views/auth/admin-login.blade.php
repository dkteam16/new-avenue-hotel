<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login – New Avenue Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&display=swap" rel="stylesheet"> -->
  <style>
    body { font-family: Poppins, sans-serif; background: #0d0d0d; min-height: 100vh; display: flex; align-items: center; }
    .admin-login-card { background: #1a1a1a; border: 1px solid rgba(201,168,76,0.2); border-radius: 12px; padding: 48px 40px; width: 100%; max-width: 420px; }
    .form-control { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); color: #f0ede8; padding: 12px 16px; border-radius: 6px; }
    .form-control:focus { background: rgba(255,255,255,0.09); border-color: #C9A84C; box-shadow: 0 0 0 3px rgba(201,168,76,0.12); color: #f0ede8; }
    .form-control::placeholder { color: rgba(255,255,255,0.3); }
    .form-label { color: rgba(255,255,255,0.8); font-weight: 500; }
    .btn-gold { background: #C9A84C; color: #0d0d0d; font-weight: 700; border: none; letter-spacing: 1px; }
    .btn-gold:hover { background: #E8C97A; color: #0d0d0d; }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center">
    <div class="admin-login-card">
      <div class="text-center mb-4">
        <h4 style="color:#C9A84C; font-weight:700; font-size:22px;">New Avenue Hotel</h4>
        <p style="color:rgba(255,255,255,0.4); font-size:14px; margin:4px 0 0;">Admin Panel Login</p>
      </div>

      @if($errors->any())
        <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@hotel.com" required autofocus>
        </div>
        <div class="mb-4">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Admin password" required>
        </div>
        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold">Sign In to Admin Panel</button>
      </form>

      <div class="text-center mt-4">
        <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.35); font-size:13px; text-decoration:none;">← Back to Website</a>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
