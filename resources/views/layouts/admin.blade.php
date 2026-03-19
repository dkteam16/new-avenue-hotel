<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin – New Avenue Hotel')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- 
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   -->
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6fa; }
    .sidebar { width: 260px; min-height: 100vh; background: #0d0d0d; position: fixed; top: 0; left: 0; z-index: 100; padding-top: 20px; }
    .sidebar-brand { padding: 16px 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 16px; }
    .sidebar-brand h5 { color: #C9A84C; font-weight: 700; font-size: 20px; margin: 0; }
    .sidebar-brand small { color: rgba(255,255,255,0.4); font-size: 12px; }
    .sidebar .nav-link { color: rgba(255,255,255,0.65); padding: 11px 24px; display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 500; border-left: 3px solid transparent; transition: all 0.2s; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #C9A84C; background: rgba(201,168,76,0.08); border-left-color: #C9A84C; }
    .sidebar .nav-link i { font-size: 18px; width: 22px; }
    .main-content { margin-left: 260px; padding: 30px; min-height: 100vh; }
    .topbar { background: #fff; border-radius: 10px; padding: 16px 24px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    .stat-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid #C9A84C; }
    .stat-card .stat-value { font-size: 36px; font-weight: 700; color: #0d0d0d; line-height: 1; }
    .stat-card .stat-label { font-size: 13px; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-top: 6px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; font-weight: 700; padding: 18px 24px; }
    .table th { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #888; font-weight: 700; border-bottom: 2px solid #f0f0f0; }
    .badge-status-confirmed { background: #d4edda; color: #155724; }
    .badge-status-pending { background: #fff3cd; color: #856404; }
    .badge-status-cancelled { background: #f8d7da; color: #721c24; }
    .badge-status { padding: 5px 12px; border-radius: 100px; font-size: 12px; font-weight: 600; }
  </style>
  @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-brand">
    <h5>New Avenue</h5>
    <small>Hotel Admin Panel</small>
  </div>
  <nav>
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
  <a class="nav-link {{ request()->routeIs('admin.hero-slides*') ? 'active' : '' }}" 
   href="{{ route('admin.hero-slides.index') }}">
    <i class="bi bi-images"></i> Hero Slides
</a>  
    <a class="nav-link {{ request()->routeIs('admin.rooms*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}">
      <i class="bi bi-door-open"></i> Rooms
    </a>
    <a class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
      <i class="bi bi-calendar-check"></i> Bookings
    </a>
    <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
      <i class="bi bi-people"></i> Users
    </a>
    <hr style="border-color:rgba(255,255,255,0.08); margin: 12px 24px;">
    <a class="nav-link" href="{{ route('home') }}" target="_blank">
      <i class="bi bi-box-arrow-up-right"></i> View Website
    </a>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="nav-link border-0 bg-transparent w-100 text-start">
        <i class="bi bi-box-arrow-left"></i> Logout
      </button>
    </form>
  </nav>
</div>

<!-- MAIN -->
<div class="main-content">
  <div class="topbar">
    <div>
      <h6 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h6>
      <small class="text-muted">New Avenue Hotel Admin</small>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="text-muted small">{{ now()->format('D, M j Y') }}</span>
      <div class="d-flex align-items-center gap-2">
        <div style="width:34px;height:34px;background:#C9A84C;border-radius:50%;display:flex;align-items:center;justify-content:center;">
          <i class="bi bi-person-fill text-white small"></i>
        </div>
        <span class="fw-600 small">{{ Auth::user()->name ?? 'Admin' }}</span>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
