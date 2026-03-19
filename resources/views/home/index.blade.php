@extends('layouts.app')
@section('title', 'New Avenue Hotel – The Pas | Stay. Sip. Explore.')
@section('content')

<!-- HERO -->

@include('partials.hero-slider')

<!-- <section class="hero-section">
  <div class="hero-bg"></div>
  <div class="hero-badge">🍁 The Pas, Manitoba</div>
  <div class="container-xl position-relative">
    <div class="row">
      <div class="col-lg-8">
        <div class="section-label">Newly Renovated · Best Value</div>
        <h1 class="display-2 fw-black mb-3" style="font-family:'Playfair Display',serif; color:#fff; line-height:1.05; font-weight:900;">
          Stay. Sip.<br><em class="text-gold">Explore.</em>
        </h1>
        <p class="fs-5 mb-4 fw-light" style="color:rgba(255,255,255,0.85); max-width:560px; line-height:1.7;">
          Rooms, Bar, VLT Slots, Events & Transportation — all under one roof in The Pas.
        </p>
        <div class="mb-4">
          <span class="hero-pill">🍸 35+ Cocktails</span>
          <span class="hero-pill">🎤 Karaoke Fridays</span>
          <span class="hero-pill">🎰 VLT Slots</span>
          <span class="hero-pill">✈️ Airport Pickup</span>
          <span class="hero-pill">🅿️ Free Parking</span>
          <span class="hero-pill">📶 Free WiFi</span>
        </div>
        <div class="d-flex gap-3 flex-wrap">
          <a href="#book" class="btn btn-gold btn-lg px-5 py-3 fw-bold" style="letter-spacing:1px;">Book Your Stay</a>
          <a href="{{ route('rooms.index') }}" class="btn btn-outline-gold btn-lg px-5 py-3 fw-bold">View Rooms</a>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- QUICK BOOKING STRIP -->
  <!-- <div class="booking-strip" id="book">
    <div class="container-xl">
      <form action="{{ route('rooms.index') }}" method="GET">
        <div class="row g-2 align-items-end">
          <div class="col-md-3 col-lg-2">
            <label class="fw-bold small" style="color:var(--dark);">Check-in</label>
            <input type="date" name="check_in" id="check_in_quick" class="form-control w-100">
          </div>
          <div class="col-md-3 col-lg-2">
            <label class="fw-bold small" style="color:var(--dark);">Check-out</label>
            <input type="date" name="check_out" id="check_out_quick" class="form-control w-100">
          </div>
          <div class="col-md-2 col-lg-2">
            <label class="fw-bold small" style="color:var(--dark);">Guests</label>
            <select name="guests" class="form-select w-100">
              <option value="1">1 Guest</option>
              <option value="2">2 Guests</option>
              <option value="3">3 Guests</option>
              <option value="4">4+ Guests</option>
            </select>
          </div>
          <div class="col-md-2 col-lg-2">
            <label class="fw-bold small" style="color:var(--dark);">Room Type</label>
            <select name="room_type" class="form-select w-100">
              <option value="">All Rooms</option>
              <option value="standard">Standard Rooms</option>
              <option value="suite">Suites</option>
            </select>
          </div>
          <div class="col-md-2 col-lg-2">
            <button type="submit" class="btn w-100 fw-bold py-2" style="background:var(--dark);color:var(--gold);letter-spacing:1px;">
              Check Availability
            </button>
          </div>
          <div class="col-lg-2 text-center">
            <small class="fw-bold" style="color:var(--dark); opacity:0.7;">Best rates guaranteed<br>No third-party fees</small>
          </div>
        </div>
      </form>
    </div>
  </div> -->

<!-- SAVINGS BANNER -->
 <div class='savings--image'>
     <img width="100%" class='desktop-view' src="{{ asset('storage/images/book.png') }}">
     <img width="100%" class='mobile-view' src="{{ asset('storage/images/book-mobile.png') }}">
</div>

<!-- SAVINGS BANNER -->
 <div class='Roomg'>
    <div class="room-inner">
      <h2>Rooms & Suites</h2>
      <p>Newly renovated with modern amenities for your comfort Recently Fully Renovated</p>
      <img width="100%" class='desktop-view' src="{{ asset('storage/images/Recently.png') }}">
      <img width="100%" class='mobile-view' src="{{ asset('storage/images/Recently-mobile.png') }}">
    </div>
</div>
<!-- <div class="section-charcoal py-5">
  <div class="container-xl">
    <div class="savings-banner reveal">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h3 class="text-gold fw-bold mb-2" style="font-family:'Playfair Display',serif; font-size:32px;">Save 15% — Book Direct & Non-Refundable</h3>
          <p class="text-muted-gold mb-0 fs-6">Skip the third-party fees. Book directly with us and save up to 15% with our non-refundable rate. Best price guaranteed.</p>
        </div>
        <div class="col-lg-5">
          <div class="d-flex flex-column gap-2">
            <div class="s-badge">Best Rates Guaranteed</div>
            <div class="s-badge">No Third-Party Fees</div>
            <div class="s-badge">High Weekend Demand – Book Early</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->

<!-- ROOMS -->
<section class="section-charcoal  hotell" id="rooms">
  <div class="container-xl p-0">
    <div class=" d-flex hotelroom-tag-main justify-content-center flex-wrap">
      @foreach($rooms as $index => $room)
      <div class="hotelroom-tag">
        <div class="room-card h-100">
          <div class="room-img-wrap">
            @if($room->image)
              <img src="{{ asset('storage/' . $room->frontend_image ) }}" alt="{{ $room->name }}">
            @else
              <img src="{{ $room->frontend_image }}" alt="{{ $room->name }}">
            @endif
            @if($room->is_popular)
              <div class="room-tag"> Most Popular</div>
            @endif
          </div>
          <div class="p-4   infdsfr">
            <h5 class="   mb-1"  >{{ $room->name }}</h5>
            <p class="geffs"  >{{ $room->tagline }}</p>
            <div class="mb-3">
              @foreach($room->feature_list as $feature)
                <span class="room-feature-badge text-black">{{ $feature }}</span>
              @endforeach
            </div>
            <div class="  border-top border-secondary   ">
              <div>
                <div class="hotelroom-tag-pri1 d-flex justify-content-between">
                    <div class="price-per"  >FROM</div>
                    <div class="price-amount">${{ $room->display_price }}</div>
                </div>
                <div class="hotelroom-tag-pri2 d-flex justify-content-between">
                    <div class="price-per"> Weekday Night</div>
                    @if($room->weekday_price && $room->weekend_price)
                      <div class="price-weekend">${{ number_format($room->weekend_price,0) }}  </div>
                    @elseif($room->has_weekly_pricing && $room->weekly_price)
                      <div class="price-weekend"> ${{ number_format($room->weekly_price,0) }}</div>
                    @endif
                </div>
              </div>
              <a href="{{ route('booking.create', $room) }}" class="btn btn-outline-gold btn-sm px-3">Book Now</a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- RENOVATION -->
<section class="bar-drikk">
    <div class="bar-drik-top">
      <h3>Bar, Drinks & Entertainment</h3>
      <p>One of the most exciting spots in The Pas — enjoy everything in one place</p>
    </div>
    <ul class='d-flex justify-content-between '>
          <li>
              <img src="{{ asset('storage/images/bar1.png') }}">
          </li>
           <li>
              <img src="{{ asset('storage/images/bar2.png') }}">
          </li>
           <li>
              <img src="{{ asset('storage/images/bar3.png') }}">
          </li>
           <li>
              <img src="{{ asset('storage/images/bar4.png') }}">
          </li>
           <li>
              <img src="{{ asset('storage/images/bar5.png') }}">
          </li>
    </ul>
</section>


<section class='Weekend'>
  <div class="container-xl">
      <div class="Weekend-top">
          <h3>Weekend Experience</h3>
          <p class="text-black">No Cover Charge</p>
      </div>
      <ul class='d-flex justify-content-between '>
            <li>
                <img src="{{ asset('storage/images/Entertainment1.png') }}">
            </li>
            <li>
                <img src="{{ asset('storage/images/Entertainment2.png') }}">
            </li>
            <li>
                <img src="{{ asset('storage/images/Entertainment3.png') }}">
            </li>
      </ul>
      <div class="Weekend-bottom">
          <h3><span class="text-black">All Events with</span> NO COVER CHARGE</h3>
          <p class="text-black p-0 m-0">Come for the rooms, stay for the entertainment!</p>
      </div>
   </div>
</section>

<section class="Transportation">
    <img class="desktop-view" src="{{ asset('storage/images/Transportation.png') }}">
    <img class="mobile-view" src="{{ asset('storage/images/Transportation-mobile.png') }}">
</section>


<section class="Booking">
     <div class="Booking-top">
          <h3 class="">Booking & Guest Policies</h3>
          <p class="text-black">Everything you need to know for a smooth stay</p>
     </div>
    <ul class="d-flex">
        <li>
             <h2 class="text-black">Flexible Pricing Options</h2>
             <div class="d-flex justify-content-between"> 
                 <p class="text-black">Non-Refundable Rate</p>
                 <p class="text-black text-end"><span>Save 15%</span> · Best value for confirmed bookings<br> ⚠ No cancellations or refunds</p>
             </div>
              <div class="d-flex justify-content-between">  
                 <p class="text-black">Standard Rate — Rooms</p>
                 <p class="text-black text-end">Free cancellation up to 24hr before check-in (3 PM)<br> Late cancellation: 1 night charge</p>
             </div>
             <div class="d-flex justify-content-between"> 
                 <p class="text-black">Standard Rate — Suites</p>
                 <p class="text-black text-end">72-hour cancellation required<br> Late cancellation: 1–2 nights charge</p>
             </div>
        </li>
         <li>
             <h2 class="text-black">Payment & Security Deposit</h2>
             <div class="d-flex justify-content-between"> 
                 <p class="text-black">Accepted Paymente</p>
                 <p class="text-black text-end">Credit Card · Debit Card · Cash (with valid ID)</p>
             </div>
              <div class="d-flex justify-content-between">  
                 <p class="text-black"><span>Security Deposit</span> Standard Rooms <br> Suites <br> Cash Bookings</p>
                 <p class="text-black text-end">Free cancellation up to 24hr before check-in (3 PM)<br> Late cancellation: 1 night charge</p>
             </div>
             <div class="d-flex justify-content-between"> 
                 <p class="text-black">*Based on discretion</p>
                  
             </div>
        </li> 
        
    </ul>
<div class="rhx-policies-box">
  <div class="rhx-policy-card">
    <div class="rhx-policy-toggle">
      <span class="rhx-policy-title">Guest Policies</span>
      <span class="rhx-policy-plus">+</span>
    </div>
    <div class="rhx-policy-body">
      <div>
          <p>Valid ID required at check-in</p>
          <p>Quiet hours enforced</p>
          <p>No smoking inside rooms</p>
          <p>No parties or disturbances</p>
          <p>Only registered guests allowed after hours</p>
        </div>
    </div>
  </div>

  <div class="rhx-policy-card">
    <div class="rhx-policy-toggle">
      <span class="rhx-policy-title">Damage & Cleaning Policy</span>
      <span class="rhx-policy-plus">+</span>
    </div>
    <div class="rhx-policy-body">
      <p>Charges may apply for:</p>
 <p>Smoking violations - $200-$300</p>
 <p>Excessive cleaning - $50-$300</p>
 <p>Damages or missing items - Based on cost</p>
 <p>Charges will be deducted from deposit or charged to the card on file</p>
    </div>
  </div>
</div>
</section>

<!-- ENTERTAINMENT -->
<!-- <section class="section-charcoal py-5" id="entertainment">
  <div class="container-xl">
    <div class="section-label reveal">On-Site Fun</div>
    <h2 class="section-title reveal mb-2">Bar, Events & <em>Entertainment</em></h2>
    <p class="section-sub reveal mb-5">No cover charge. Real prizes. The most exciting spot in The Pas — and you're already staying here.</p>
    <div class="row g-4">
      <div class="col-lg-6 reveal">
        <div class="ent-card" style="min-height:450px;">
          <img src="https://images.unsplash.com/photo-1572116469696-31de0f17cc34?w=900&q=80" alt="Bar">
          <div class="ent-overlay"></div>
          <div class="ent-content">
            <div class="ent-tag">Bar & Drinks</div>
            <div class="ent-title">35+ Cocktails & Mocktails</div>
            <p class="text-white-50 mb-0" style="font-size:15px;">On-site bar, beer vendor, and VLT slots. Enjoy everything in one place — no need to leave.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 reveal reveal-d2">
        <div class="ent-card h-100" style="min-height:200px;">
          <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=700&q=80" alt="Karaoke">
          <div class="ent-overlay"></div>
          <div class="ent-content">
            <span class="no-cover">No Cover Charge</span>
            <div class="ent-tag">Every Friday</div>
            <div class="ent-title">Karaoke Night</div>
            <div class="d-flex gap-2 flex-wrap mb-2">
              <span class="prize-badge">🥇 $150</span>
              <span class="prize-badge">🥈 $100</span>
              <span class="prize-badge">🥉 $50</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 reveal reveal-d3">
        <div class="ent-card h-100" style="min-height:200px;">
          <img src="https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=700&q=80" alt="Live Music">
          <div class="ent-overlay"></div>
          <div class="ent-content">
            <span class="no-cover">No Cover Charge</span>
            <div class="ent-tag">Every Saturday</div>
            <div class="ent-title">Spin the Wheel</div>
            <span class="prize-badge">Win up to $1,000</span>
            <p class="text-white-50 mb-0 mt-2" style="font-size:14px;">Cash & bar certificates + Live band performances</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- TRANSPORT -->
<!-- <section class="section-gradient-dark py-5" id="transport">
  <div class="container-xl">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal">
        <div class="section-label">Getting Around</div>
        <h2 class="section-title mb-3">Transport<br><em>Services</em></h2>
        <p class="section-sub mb-4">We've got you covered from the moment you land. Convenient, reliable, and available when you need it.</p>
        <a href="{{ route('booking.create', $rooms->first() ?? 1) }}" class="btn btn-gold px-5 py-3 fw-bold">Request Transport</a>
      </div>
      <div class="col-lg-7">
        <div class="d-flex flex-column gap-3">
          @foreach([
            ['✈️','Airport Pickup & Drop-off','Seamless transfers to and from The Pas Airport. No hassle, no waiting.'],
            ['🚐','7-Seater Taxi Service','Comfortable group transport around The Pas. Perfect for families and groups.'],
            ['🏞️','Sightseeing Rides','Explore the natural beauty of Northern Manitoba with our guided sightseeing tours.'],
          ] as $i => [$icon,$title,$desc])
          <div class="t-card d-flex align-items-start gap-4 reveal reveal-d{{ $i+1 }}">
            <div class="t-icon flex-shrink-0">{{ $icon }}</div>
            <div>
              <h5 class="fw-bold text-white mb-1">{{ $title }}</h5>
              <p class="text-muted-gold mb-0" style="font-size:15px;">{{ $desc }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- PRICING PLANS -->
<!-- <section class="section-charcoal py-5" id="pricing">
  <div class="container-xl">
    <div class="section-label reveal">Flexible Options</div>
    <h2 class="section-title reveal mb-2">Choose Your <em>Rate</em></h2>
    <p class="section-sub reveal mb-5">Whether you need flexibility or the best savings, we have a rate that works for you.</p>
    <div class="row g-4">
      <div class="col-lg-4 reveal">
        <div class="price-plan-card highlight">
          <div class="price-plan-tag">Save 15%</div>
          <h4 class="text-white fw-bold mb-2" style="font-family:'Playfair Display',serif;">Non-Refundable Rate</h4>
          <div class="text-gold fw-black mb-3" style="font-size:52px; line-height:1;">-15%</div>
          <p class="text-muted-gold mb-4">Commit upfront and save big. Best price guaranteed with no third-party fees.</p>
          <div class="plan-feature">15% off all room types</div>
          <div class="plan-feature">Best rate guaranteed</div>
          <div class="plan-feature">Paid upfront at booking</div>
          <div class="plan-feature no">No cancellations</div>
          <div class="plan-feature no">No refunds</div>
        </div>
      </div>
      <div class="col-lg-4 reveal reveal-d2">
        <div class="price-plan-card">
          <h4 class="text-white fw-bold mb-2" style="font-family:'Playfair Display',serif;">Standard Rate</h4>
          <div class="text-white fw-black mb-3" style="font-size:36px; line-height:1.2;">Flexible</div>
          <p class="text-muted-gold mb-4">Free cancellation up to 24 hours before check-in at 3 PM. Perfect for uncertain plans.</p>
          <div class="plan-feature">Free cancellation (24hrs)</div>
          <div class="plan-feature">Standard pricing</div>
          <div class="plan-feature">Flexible scheduling</div>
          <div class="plan-feature no">Late cancellation: 1 night fee</div>
        </div>
      </div>
      <div class="col-lg-4 reveal reveal-d3">
        <div class="price-plan-card">
          <h4 class="text-white fw-bold mb-2" style="font-family:'Playfair Display',serif;">Suite Policy</h4>
          <div class="text-white fw-black mb-3" style="font-size:36px; line-height:1.2;">72 Hours</div>
          <p class="text-muted-gold mb-4">Suite bookings require 72-hour notice. Plan ahead for best flexibility.</p>
          <div class="plan-feature">Free cancellation (72hrs)</div>
          <div class="plan-feature">Suite exclusive pricing</div>
          <div class="plan-feature no">&lt; 72hrs: 1 night charge</div>
          <div class="plan-feature no">&lt; 24hrs: 2 nights charge</div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- WHY CHOOSE US -->
<section class="section-dark Avenue  ">
  <div class="conttoatot"> 
    <div class='section-dark-top'>
      <h2  >Why Choose New Avenue Hotel</h2>
      <p >Experience comfort, entertainment, and value — all in one place</p>
   </div>
    <div class="row g-4">
      @foreach([
        ['🏨','Newly Revovated','Modern rooms with brand new interiors'],
        ['💰','Best Value Pricing','Better prices than premium hotels'],
        ['🎉','Events & Cash Prizes','Only hotel with weekly cash prize events'],
        ['🍸','Bar & VLT On-Site','35+ cocktails, bar, VLT slots and beer vendor '],
        ['🎟','No Cover Charge','All entertainment events are free to enter'],
        ['✈️','Airport Pickup','Transportation services available'],
        ['🏠','Short & Extended Stays','Rooms and suites for any length of stay'],
        ['📶','Free WiFi','High-speed internet in all rooms'],
        ['🅿️','Free Parking','Complimentary parking for all guests'],
      ] as $i => [$icon,$title,$desc])
      <div class="col-md-6 col-lg-4 reveal reveal-d{{ ($i % 4) + 1 }}">
        <div class="why-card">
          <span class="why-icon">{{ $icon }}</span>
          <h5 class="fw-bold text-white mb-2">{{ $title }}</h5>
          <p >{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- POLICIES -->
<!-- <section class="section-charcoal py-5" id="policies">
  <div class="container-xl">
    <div class="section-label reveal">What to Know</div>
    <h2 class="section-title reveal mb-2">Policies & <em>Information</em></h2>
    <p class="section-sub reveal mb-5">Clear and straightforward so your stay is hassle-free from booking to checkout.</p>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <div class="policy-card">
          <h5>💳 Payment Options</h5>
          <div class="policy-item">Credit Card accepted</div>
          <div class="policy-item">Debit Card accepted</div>
          <div class="policy-item">Cash with valid ID and refundable deposit</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal reveal-d2">
        <div class="policy-card">
          <h5>🔐 Security Deposit</h5>
          <div class="policy-item">Standard Rooms: $100 deposit</div>
          <div class="policy-item">Suites: $200 deposit</div>
          <div class="policy-item">Cash bookings: $150–$300 based on discretion</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal reveal-d3">
        <div class="policy-card">
          <h5>📋 Guest Policies</h5>
          <div class="policy-item">Valid ID required at check-in</div>
          <div class="policy-item">Quiet hours enforced</div>
          <div class="policy-item">No smoking inside rooms</div>
          <div class="policy-item">No parties or disturbances</div>
          <div class="policy-item">Registered guests only after hours</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="policy-card">
          <h5>🧹 Damage & Cleaning</h5>
          <div class="policy-item">Smoking violation: $200–$300 charge</div>
          <div class="policy-item">Excessive cleaning: $50–$300</div>
          <div class="policy-item">Damages billed at cost</div>
          <div class="policy-item">Deducted from deposit or card on file</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal reveal-d2">
        <div class="policy-card">
          <h5>🕒 Check-in & Out</h5>
          <div class="policy-item">Check-in time: 3:00 PM</div>
          <div class="policy-item">Late cancellation charged after 3 PM</div>
          <div class="policy-item">Early check-in subject to availability</div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal reveal-d3">
        <div class="policy-card">
          <h5>📞 Contact & Support</h5>
          <div class="policy-item">Front desk available daily</div>
          <div class="policy-item">Airport transport on request</div>
          <div class="policy-item">Group bookings welcome</div>
          <div class="policy-item">Extended stay discounts available</div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- CTA -->
<div class="Limited">
 
  <div class="position-relative text-center px-4">
       <h2>Limited Availability</h2>
       <p>Rooms fill quickly on weekends — book early to secure best rates</p>
       <a href=''>(123) 456-7890</a>
  </div>
</div>


<script>
  document.querySelectorAll(".rhx-policy-toggle").forEach(btn => {
    btn.addEventListener("click", () => {
      const parent = btn.parentElement;
      const icon = btn.querySelector(".rhx-policy-plus");

      parent.classList.toggle("rhx-active");

      // Change + to -
      if (parent.classList.contains("rhx-active")) {
        icon.textContent = "−";
      } else {
        icon.textContent = "+";
      }
    });
  });
</script>
 


@endsection
