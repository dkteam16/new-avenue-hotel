<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'New Avenue Hotel – The Pas')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet"> -->
  <link href="{{ asset('css/hotel.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
  <div class="container-xl">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">
      <!-- New Avenue <span class="text-gold fst-italic fw-normal">Hotel</span> -->
      <img src="{{ asset('storage/images/White-Logo-1.png') }}" alt="Logo">
    </a>
    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <i class="bi bi-list fs-2"></i>
    </button>
    <!-- <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('rooms.index') }}">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#entertainment">Entertainment</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#transport">Transport</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#policies">Policies</a></li>
        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('my.bookings') }}">My Bookings</a></li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
              @csrf
              <button class="btn btn-outline-gold btn-sm px-3">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="btn btn-gold btn-sm px-4" href="{{ route('register') }}">Register</a></li>
        @endauth
      </ul>
    </div> -->
   <button id="openDrawer"> 
     <a href='tel:(123) 456-7890'>(123) 456-7890</a>
    <img src="{{ asset('storage/images/drawer.png') }}" alt="Logo"></button>

<div id="overlay" class="overlay"></div>

<div id="drawer" class="drawer">
  <button id="closeDrawer" class="close-btn">✖</button>
  <h2>Drawer Content</h2>
  <p>Yahan tum apna content daal sakte ho</p>
</div>
</nav>

<!-- ALERTS -->
<div   >
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
      <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
      <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
</div>

@yield('content')

<!-- FOOTER -->
<footer class="footer-newe">
     <div class='topper-footer'     >
            <img width="290px" src="{{ asset('storage/images/blacklogo.png')}}">
            <div class="facebook">
            <a  href=''><img width="53px" src="{{ asset('storage/images/facebook.png') }}"></a>
         </div>
            <p class='fotermap'><img width="29px" src="{{ asset('storage/images/map.png') }}"> Lorem ipsum is a dummy textLorem ipsum is a dummy text</p>
     </div>
     <div class="footer-last">
         <p class="copsy-right">Copyright © Company Name 2026</p>
         <div class='linksd'>
              <p>
                  <a href=''>Privacy Policy</a>   <span>|</span>    <a href=''>Terms & Conditions</a>  <span>|</span>    <a href=''>Refund Policy</a>
              </p>
         </div>
         <p class="dklink">
           Powered By <a href=''>Digital Kangaroos</a>
         </p>
     </div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/hotel.js') }}"></script>
@stack('scripts')
 
<script>
document.addEventListener("DOMContentLoaded", function () {
  const openBtn = document.getElementById("openDrawer");
  const closeBtn = document.getElementById("closeDrawer");
  const drawer = document.getElementById("drawer");
  const overlay = document.getElementById("overlay");

  // safety check (no error)
  if (!openBtn || !closeBtn || !drawer || !overlay) return;

  // open
  openBtn.addEventListener("click", function () {
    drawer.classList.add("active");
    overlay.classList.add("active");
  });

  // close button
  closeBtn.addEventListener("click", function () {
    drawer.classList.remove("active");
    overlay.classList.remove("active");
  });

  // click outside
  overlay.addEventListener("click", function () {
    drawer.classList.remove("active");
    overlay.classList.remove("active");
  });
});
 
</script>
</body>
</html>
