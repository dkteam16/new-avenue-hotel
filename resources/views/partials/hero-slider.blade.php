{{-- resources/views/partials/hero-slider.blade.php --}}
{{-- Usage in any blade: @include('partials.hero-slider') --}}

@php
    $slides = \App\Models\HeroSlide::active()->get();
    $total  = $slides->count();
@endphp

<section class="hero-section position-relative overflow-hidden"
         style="  display:flex; align-items:center;">

    {{-- Slide backgrounds --}}
    <div aria-hidden="true" style="position:absolute;inset:0;z-index:0;">
        @if($total)
            @foreach($slides as $i => $slide)
                <div class="hero-bg-slide  dd {{ $i === 0 ? 'active' : '' }}"
                     data-index="{{ $i }}"
                     style="
                        position:absolute; inset:0;
                        background-size:cover; background-position:center;
                        {{ $slide->bg_image ? "background-image:url('{$slide->bg_image_url}');" : '' }}
                        background-color:{{ $slide->bg_color ?: '#1a1a2e' }};
                        opacity:{{ $i === 0 ? 1 : 0 }};
                        transition:opacity 0.9s ease;
                     "></div>
            @endforeach
        @else
            <div style="position:absolute;inset:0;background:#1a1a2e;"></div>
        @endif
        {{-- Overlay --}}
        <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(0,0,0,.65) 0%,rgba(0,0,0,.25) 100%);"></div>
    </div>

    {{-- Slide content --}}
    <div class="container-xl " style="z-index:2;">

        @if($total)
            @foreach($slides as $i => $slide)
                <div class="hero-slide-content {{ $i === 0 ? 'active' : '' }}"
                     data-index="{{ $i }}"
                     style="{{ $i !== 0 ? 'display:none;' : '' }}">

                    <!-- @if($slide->badge_text)
                        <div class="hero-badge  gf">{{ $slide->badge_text }}</div>
                    @endif -->

                    <div class="row  textwjffl">
                     <p class="brandtag">Newly Renovated</p> 
                          <h2>
                            Newly Renovated Hotel in The Pas
                          </h2>
                          <h3>
                             Best Value, Best Experience
                          </h3>
                          <ul class='firstst'>
                              <li><img src="{{ asset('storage/images/tick.png') }}">
                                <p>Better Rooms</p>
                              </li>
                              <li><img src="{{ asset('storage/images/tick.png') }}">
                                <p>Better Experience</p>
                              </li>
                              <li><img src="{{ asset('storage/images/tick.png') }}">
                                  <p>Better Prices than Premium Hotels  </p>
                              </li>
                          </ul>
                          <ul class='secondd'>
                              <li><img src="{{ asset('storage/images/wifi.png') }}">
                                <p>Free Wifi</p>
                              </li>
                              <li><img src="{{ asset('storage/images/par.png') }}">
                                <p>Free Parking</p>
                              </li>
                              <li><img src="{{ asset('storage/images/cross.png') }}">
                                  <p>No Cover Charge Events </p>
                              </li>
                          </ul>
                          <div class='two-btn'>
                                <a href=''>Book Your Stay Now</a>
                                <a href=''>View Rooms</a>
                          </div>
                          <p class="laststfd">Stay. Sip. Explore. — Rooms, Bar, VLT Slots, Events & Transportation All in One Place</p>
                        <!-- <div class="col-lg-8">

                            @if($slide->label_text)
                                <div class="section-label">{{ $slide->label_text }}</div>
                            @endif

                            @if($slide->title || $slide->title_highlight)
                                <h1 class="display-2 fw-black mb-3"
                                    style="font-family:'Playfair Display',serif;color:#fff;line-height:1.05;font-weight:900;">
                                    {!! nl2br(e($slide->title)) !!}
                                    @if($slide->title_highlight)
                                        <br><em class="text-gold">{{ $slide->title_highlight }}</em>
                                    @endif
                                </h1>
                            @endif

                            @if($slide->subtitle)
                                <p class="fs-5 mb-4 fw-light"
                                   style="color:rgba(255,255,255,0.85);max-width:560px;line-height:1.7;">
                                    {{ $slide->subtitle }}
                                </p>
                            @endif

                            @if(!empty($slide->pills))
                                <div class="mb-4">
                                    @foreach($slide->pills as $pill)
                                        <span class="hero-pill">{{ $pill }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="d-flex gap-3 flex-wrap">
                                @if($slide->primary_btn_text)
                                    <a href="{{ $slide->primary_btn_url ?: '#' }}"
                                       class="btn btn-gold btn-lg px-5 py-3 fw-bold"
                                       style="letter-spacing:1px;">
                                        {{ $slide->primary_btn_text }}
                                    </a>
                                @endif
                                @if($slide->secondary_btn_text)
                                    <a href="{{ $slide->secondary_btn_url ?: '#' }}"
                                       class="btn btn-outline-gold btn-lg px-5 py-3 fw-bold">
                                        {{ $slide->secondary_btn_text }}
                                    </a>
                                @endif
                            </div>

                        </div> -->
                    </div>
                </div>
            @endforeach
        @else
            {{-- Static fallback when DB has no slides --}}
            <div class="hero-badge">🍁 The Pas, Manitoba</div>
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-label">Newly Renovated · Best Value</div>
                    <h1 class="display-2 fw-black mb-3"
                        style="font-family:'Playfair Display',serif;color:#fff;line-height:1.05;font-weight:900;">
                        Stay. Sip.<br><em class="text-gold">Explore.</em>
                    </h1>
                    <p class="fs-5 mb-4 fw-light"
                       style="color:rgba(255,255,255,0.85);max-width:560px;line-height:1.7;">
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
                        <a href="#book" class="btn btn-gold btn-lg px-5 py-3 fw-bold"
                           style="letter-spacing:1px;">Book Your Stay</a>
                        <a href="{{ route('rooms.index') }}"
                           class="btn btn-outline-gold btn-lg px-5 py-3 fw-bold">View Rooms</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- Dots & arrows (only if more than 1 slide) --}}
        @if($total > 1)
            <div id="hero-dots" style="position:absolute;bottom:2rem;left:50%; display:flex;gap:.6rem;z-index:10;">
                @foreach($slides as $i => $slide)
                    <button class="hero-dot {{ $i === 0 ? 'active' : '' }}"
                            data-target="{{ $i }}"
                            aria-label="Go to slide {{ $i + 1 }}"
                            style="
                                width:10px;height:10px;border-radius:50%;padding:0;cursor:pointer;
                                border:2px solid rgba(255,255,255,.6);
                                background:{{ $i === 0 ? 'var(--gold,#c8a45a)' : 'transparent' }};
                                transition:all .3s;
                            "></button>
                @endforeach
            </div>
            <button id="hero-prev" aria-label="Previous slide"
                    style="position:absolute;top:50%;left:1.5rem;transform:translateY(-50%);z-index:10;
                           width:46px;height:46px;border-radius:50%;border:1px solid rgba(255,255,255,.25);
                           background:rgba(0,0,0,.35);color:#fff;font-size:1.2rem;cursor:pointer;
                           backdrop-filter:blur(6px);transition:background .25s;">&#8592;</button>
            <button id="hero-next" aria-label="Next slide"
                    style="position:absolute;top:50%;right:1.5rem;transform:translateY(-50%);z-index:10;
                           width:46px;height:46px;border-radius:50%;border:1px solid rgba(255,255,255,.25);
                           background:rgba(0,0,0,.35);color:#fff;font-size:1.2rem;cursor:pointer;
                           backdrop-filter:blur(6px);transition:background .25s;">&#8594;</button>
        @endif

    </div>
</section>

@push('styles')
<style>
.hero-slide-content { animation: heroFadeUp .7s ease forwards; }
@keyframes heroFadeUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
.hero-dot.active {
    background: var(--gold, #c8a45a) !important;
    border-color: var(--gold, #c8a45a) !important;
    transform: scale(1.3);
}
#hero-prev:hover, #hero-next:hover {
    background: var(--gold, #c8a45a) !important;
    border-color: var(--gold, #c8a45a) !important;
}
</style>
@endpush

@if($total > 1)
@push('scripts')
<script>
(function () {
    const total   = {{ $total }};
    let   current = 0;
    let   timer   = null;
    const DELAY   = 6000;

    const bgs      = document.querySelectorAll('.hero-bg-slide');
    const contents = document.querySelectorAll('.hero-slide-content');
    const dots     = document.querySelectorAll('.hero-dot');

    function goTo(n) {
        // hide current
        bgs[current].style.opacity      = '0';
        contents[current].style.display = 'none';
        dots[current].classList.remove('active');

        current = (n + total) % total;

        // show next
        bgs[current].style.opacity      = '1';
        contents[current].style.display = 'block';
        dots[current].classList.add('active');
    }

    function startAuto() {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), DELAY);
    }

    dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.target); startAuto(); }));
    document.getElementById('hero-prev')?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
    document.getElementById('hero-next')?.addEventListener('click', () => { goTo(current + 1); startAuto(); });

    const section = document.querySelector('.hero-section');
    section?.addEventListener('mouseenter', () => clearInterval(timer));
    section?.addEventListener('mouseleave', startAuto);

    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  { goTo(current - 1); startAuto(); }
        if (e.key === 'ArrowRight') { goTo(current + 1); startAuto(); }
    });

    startAuto();
})();
</script>
@endpush
@endif
