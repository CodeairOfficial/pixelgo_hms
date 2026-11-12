@extends('vendor-sites.layout.app')

@section('content')
@php
    $owner = $vendorWebsite?->owner ?? authOwner();
    $ownerId = $owner?->id ?? 1;
    
    // Dynamic Sections from DB
    $heroSection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'hero')->first();
    $offersSection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'offers')->first();
    $legacySection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'legacy')->first();
    $roomsSection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'rooms')->first();
    $expSection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'experiences')->first();
    $outletsSection = \App\Models\VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'outlets')->first();
    
    // Dynamic Room Types from DB
    $roomTypes = \App\Models\RoomType::where('owner_id', $ownerId)->take(6)->get();

    // Dynamic Sliders, Testimonials, FAQs, Brands, Features from DB
    $sliders = \App\Models\Frontend::where('data_keys', 'slider.element')->get();
    $testimonials = \App\Models\Frontend::where('data_keys', 'testimonial.element')->get();
    $faqs = \App\Models\Frontend::where('data_keys', 'faq.element')->get();
    $brands = \App\Models\Frontend::where('data_keys', 'brand.element')->get();
    $features = \App\Models\Frontend::where('data_keys', 'feature.element')->get();

    if (!function_exists('parseDataVal')) {
        function parseDataVal($item) {
            if (!$item || !isset($item->data_values)) return [];
            if (is_array($item->data_values)) return $item->data_values;
            if (is_object($item->data_values)) return (array) $item->data_values;
            if (is_string($item->data_values)) return json_decode($item->data_values, true) ?? [];
            return [];
        }
    }
@endphp

<!-- 1. Hero Section & Dynamic Sliders -->
<section style="position:relative; min-height:88vh; background:linear-gradient(180deg, rgba(7,9,14,0.35) 0%, rgba(7,9,14,0.95) 100%), url('{{ asset($heroSection?->primary_image ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80') }}') center/cover no-repeat; display:flex; align-items:center; padding:0 80px;">
    <div style="max-width:850px;">
        <span class="sec-tag">{{ $heroSection?->badge_text ?? 'ROYAL HERITAGE RESIDENCES' }}</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:4.5rem; line-height:1.08; color:#ffffff; margin-bottom:24px;">
            {{ $heroSection?->title ?? 'Grand Luxury Redefined In The Heart of Heritage.' }}
        </h1>
        <p style="font-size:1.15rem; color:var(--text-muted); margin-bottom:36px; max-width:680px;">
            {{ $heroSection?->subtitle ?? 'Step into a world of timeless majesty, bespoke private butler services, and iconic sea view suites.' }}
        </p>
        <div style="display:flex; gap:20px;">
            <a href="#suites" class="btn-gold-luxury"><i class="fa-solid fa-bed me-2"></i> RESERVE YOUR SUITE</a>
            <a href="#experiences" class="btn-gold-luxury" style="background:transparent; border-color:var(--border-gold);"><i class="fa-solid fa-compass me-2"></i> EXPLORE EXPERIENCES</a>
        </div>
    </div>
</section>

<!-- 2. Offers Banner Section -->
@if($offersSection?->is_active ?? true)
<section class="sec-block" style="background:#090c14; border-bottom:1px solid var(--border-gold);">
    <span class="sec-tag">{{ $offersSection?->badge_text ?? 'EXCLUSIVE PRIVILEGES' }}</span>
    <h2 class="sec-title">{{ $offersSection?->title ?? 'Bespoke Curated Offers & Seasonal Packages' }}</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:30px; margin-top:40px;">
        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px;">
            <span style="color:var(--accent-gold-bright); font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.15em;">SUMMER ESCAPE</span>
            <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.8rem; color:#fff; margin:12px 0;">Royal Suite 25% Off Privileges</h3>
            <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:20px;">Includes royal airport transfer in Rolls Royce Phantom, complimentary breakfast, and spa access.</p>
            <a href="#suites" class="btn-gold-luxury" style="padding:10px 20px; font-size:0.75rem;">CLAIM OFFER</a>
        </div>
        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px;">
            <span style="color:var(--accent-gold-bright); font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.15em;">FINE DINING</span>
            <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.8rem; color:#fff; margin:12px 0;">Chef Table Michelin Experience</h3>
            <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:20px;">7-Course wine pairing menu crafted by Celebrity Chef at Bukhara Royal Outlet.</p>
            <a href="#suites" class="btn-gold-luxury" style="padding:10px 20px; font-size:0.75rem;">RESERVE TABLE</a>
        </div>
    </div>
</section>
@endif

<!-- 3. Legacy Story Section -->
@if($legacySection?->is_active ?? true)
<section class="sec-block" style="background:#07090e;">
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:60px; align-items:center;">
        <div>
            <span class="sec-tag">{{ $legacySection?->badge_text ?? 'A LEGACY SINCE 1903' }}</span>
            <h2 class="sec-title">{{ $legacySection?->title ?? 'Centuries of Unrivalled Hospitality & Royalty' }}</h2>
            <p style="color:var(--text-muted); font-size:1.05rem; margin-bottom:24px; line-height:1.8;">
                {{ $legacySection?->subtitle ?? 'Built in 1903 as India’s first luxury landmark, our estate has hosted monarchs, heads of state, and legendary icons.' }}
            </p>
            <div style="display:flex; gap:40px; margin-top:30px; border-top:1px solid var(--border-gold); padding-top:30px;">
                <div>
                    <h4 style="font-family:'Cinzel',serif; font-size:2.2rem; color:var(--accent-gold-bright);">120+</h4>
                    <span style="font-size:0.82rem; color:var(--text-muted);">Years of Royal Legacy</span>
                </div>
                <div>
                    <h4 style="font-family:'Cinzel',serif; font-size:2.2rem; color:var(--accent-gold-bright);">540</h4>
                    <span style="font-size:0.82rem; color:var(--text-muted);">Luxury Suites & Rooms</span>
                </div>
                <div>
                    <h4 style="font-family:'Cinzel',serif; font-size:2.2rem; color:var(--accent-gold-bright);">10</h4>
                    <span style="font-size:0.82rem; color:var(--text-muted);">Michelin Fine Outlets</span>
                </div>
            </div>
        </div>
        <div>
            <img src="{{ asset($legacySection?->primary_image ?? 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80') }}" alt="Legacy" style="width:100%; border-radius:12px; border:1px solid var(--border-gold); box-shadow:var(--glow-gold);">
        </div>
    </div>
</section>
@endif

<!-- 4. Room Types & Suites Section -->
<section id="suites" class="sec-block" style="background:#090c14;">
    <span class="sec-tag">{{ $roomsSection?->badge_text ?? 'ACCOMMODATIONS' }}</span>
    <h2 class="sec-title">{{ $roomsSection?->title ?? 'Palace Suites & Presidential Residences' }}</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap:36px; margin-top:40px;">
        @forelse($roomTypes as $room)
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; overflow:hidden;">
                <img src="{{ asset('storage/' . $room->image) }}" onerror="this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80'" style="width:100%; height:240px; object-fit:cover;">
                <div style="padding:28px;">
                    <span style="font-size:0.75rem; color:var(--accent-gold-bright); text-transform:uppercase; letter-spacing:0.15em; font-weight:700;">{{ $room->name }}</span>
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.9rem; color:#fff; margin:8px 0;">{{ $room->name }}</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:20px;">{{ Str::limit($room->description ?? 'Palatial ocean view suite with private balcony, Italian marble bath, and 24-hr butler service.', 100) }}</p>
                    <div style="display:flex; align-items:center; justify-content:space-between; border-top:1px solid rgba(255,255,255,0.08); padding-top:18px;">
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted);">Starting Tariff</span>
                            {{-- Group 5: real nightly rate (RoomType::fare = daily_price). No price set means "Price on request", never a made-up Rs 45,000 or Rs 0. --}}
                            @if($room->fare)
                                <h4 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.3rem;">₹ {{ number_format($room->fare) }} <span style="font-size:0.75rem; color:var(--text-muted);">/ night</span></h4>
                            @else
                                <h4 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.3rem;">Price on request</h4>
                            @endif
                        </div>
                        <a href="{{ url('booking?room_type_id=' . $room->id) }}" class="btn-gold-luxury" style="padding:10px 18px; font-size:0.75rem;">BOOK SUITE</a>
                    </div>
                </div>
            </div>
        @empty
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:32px;">
                <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.9rem; color:#fff;">Grand Tata Presidential Suite</h3>
                <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:20px;">Panoramic Arabian Sea views, private plunge pool, and dedicated royal butler team.</p>
                <h4 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright);">₹ 150,000 / night</h4>
            </div>
        @endforelse
    </div>
</section>

<!-- 5. Immersive Experiences Section -->
<section id="experiences" class="sec-block" style="background:#07090e;">
    <span class="sec-tag">{{ $expSection?->badge_text ?? 'PALACE EXPERIENCES' }}</span>
    <h2 class="sec-title">{{ $expSection?->title ?? 'Unforgettable Royal Moments' }}</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:24px; margin-top:40px;">
        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:24px;">
            <i class="fa-solid fa-spa" style="font-size:2.2rem; color:var(--accent-gold-bright); margin-bottom:16px;"></i>
            <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.5rem; color:#fff;">Jiva Royal Wellness Spa</h3>
            <p style="color:var(--text-muted); font-size:0.88rem;">Ayurvedic rituals, aromatherapies, and private outdoor Jacuzzi suites.</p>
        </div>
        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:24px;">
            <i class="fa-solid fa-ship" style="font-size:2.2rem; color:var(--accent-gold-bright); margin-bottom:16px;"></i>
            <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.5rem; color:#fff;">Private Sunset Yacht Cruise</h3>
            <p style="color:var(--text-muted); font-size:0.88rem;">Champagne and canapés served aboard our luxury 80ft private yacht.</p>
        </div>
        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:24px;">
            <i class="fa-solid fa-utensils" style="font-size:2.2rem; color:var(--accent-gold-bright); margin-bottom:16px;"></i>
            <h3 style="font-family:'Cormorant Garamond',serif; font-size:1.5rem; color:#fff;">Michelin Dining at Wasabi</h3>
            <p style="color:var(--text-muted); font-size:0.88rem;">Authentic Japanese omakase by Master Chef Morimoto.</p>
        </div>
    </div>
</section>

<!-- 6. Dynamic Testimonials / Guest Reviews Section -->
<section id="reviews" class="sec-block" style="background:#090c14; border-top:1px solid var(--border-gold);">
    <span class="sec-tag">GUEST TESTIMONIALS</span>
    <h2 class="sec-title">Words from Our Royal Patrons</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:28px; margin-top:40px;">
        @forelse($testimonials as $t)
            @php($val = parseDataVal($t))
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:28px;">
                <div style="color:var(--accent-gold-bright); font-size:1.1rem; margin-bottom:12px;">★ ★ ★ ★ ★</div>
                <p style="color:var(--text-muted); font-size:0.95rem; font-style:italic; margin-bottom:20px;">
                    "{{ $val['review'] ?? $val['quote'] ?? 'An unmatched royal experience! The heritage suites and personalized butler services exceed international benchmarks.' }}"
                </p>
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:44px; height:44px; border-radius:50%; background:var(--border-gold); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:bold;">
                        {{ substr($val['name'] ?? $val['author'] ?? 'R', 0, 1) }}
                    </div>
                    <div>
                        <h4 style="font-size:1rem; color:#fff; margin:0;">{{ $val['name'] ?? $val['author'] ?? 'His Highness Prince Alexander' }}</h4>
                        <span style="font-size:0.78rem; color:var(--text-muted);">{{ $val['designation'] ?? 'Monaco Royalty' }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:28px;">
                <div style="color:var(--accent-gold-bright); font-size:1.1rem; margin-bottom:12px;">★ ★ ★ ★ ★</div>
                <p style="color:var(--text-muted); font-size:0.95rem; font-style:italic; margin-bottom:20px;">
                    "The Tata Presidential Suite offers the finest luxury in Asia. Breathtaking sea views, flawless butler service, and exquisite cuisine."
                </p>
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:44px; height:44px; border-radius:50%; background:var(--border-gold); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:bold;">S</div>
                    <div>
                        <h4 style="font-size:1rem; color:#fff; margin:0;">Sir Reginald Sterling</h4>
                        <span style="font-size:0.78rem; color:var(--text-muted);">Diplomat & Heritage Traveler</span>
                    </div>
                </div>
            </div>
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:12px; padding:28px;">
                <div style="color:var(--accent-gold-bright); font-size:1.1rem; margin-bottom:12px;">★ ★ ★ ★ ★</div>
                <p style="color:var(--text-muted); font-size:0.95rem; font-style:italic; margin-bottom:20px;">
                    "From Rolls Royce airport transfers to private yacht cruises, PixelGo Royal Residences delivers 7-star perfection."
                </p>
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:44px; height:44px; border-radius:50%; background:var(--border-gold); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:bold;">V</div>
                    <div>
                        <h4 style="font-size:1rem; color:#fff; margin:0;">Victoria & David Sterling</h4>
                        <span style="font-size:0.78rem; color:var(--text-muted);">Royal Patrons</span>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>

<!-- 7. Dynamic FAQs Accordion Section -->
<section id="faqs" class="sec-block" style="background:#07090e; border-top:1px solid var(--border-gold);">
    <span class="sec-tag">FREQUENTLY ASKED QUESTIONS</span>
    <h2 class="sec-title">Everything You Need to Know</h2>
    <div style="max-width:900px; margin:40px auto 0;">
        @forelse($faqs as $f)
            @php($val = parseDataVal($f))
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:10px; margin-bottom:16px; padding:20px 24px;">
                <h4 style="font-family:'Cormorant Garamond',serif; font-size:1.35rem; color:#fff; margin-bottom:10px;">
                    <i class="fa-solid fa-circle-question me-2" style="color:var(--accent-gold-bright);"></i>
                    {{ $val['question'] ?? $val['title'] ?? 'What are the check-in and check-out timings?' }}
                </h4>
                <p style="color:var(--text-muted); font-size:0.92rem; margin:0; line-height:1.7;">
                    {{ $val['answer'] ?? $val['body'] ?? 'Standard check-in is 2:00 PM and check-out is 12:00 PM. Early check-in and late check-out privileges are complimentary for royal suite bookings.' }}
                </p>
            </div>
        @empty
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:10px; margin-bottom:16px; padding:20px 24px;">
                <h4 style="font-family:'Cormorant Garamond',serif; font-size:1.35rem; color:#fff; margin-bottom:10px;">
                    <i class="fa-solid fa-circle-question me-2" style="color:var(--accent-gold-bright);"></i>
                    What identification is required at check-in?
                </h4>
                <p style="color:var(--text-muted); font-size:0.92rem; margin:0; line-height:1.7;">
                    As per Indian Government MHA regulations, original Aadhaar, Passport, or Voter ID is mandatory for domestic guests. Foreign nationals must present a valid Passport and Visa for mandatory FRRO Form C compliance.
                </p>
            </div>
            <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:10px; margin-bottom:16px; padding:20px 24px;">
                <h4 style="font-family:'Cormorant Garamond',serif; font-size:1.35rem; color:#fff; margin-bottom:10px;">
                    <i class="fa-solid fa-circle-question me-2" style="color:var(--accent-gold-bright);"></i>
                    Are private airport transfers included with suite bookings?
                </h4>
                <p style="color:var(--text-muted); font-size:0.92rem; margin-bottom:10px; line-height:1.7;">
                    Yes, all Tata Presidential and Royal Suite reservations include roundtrip transfers in our private Rolls Royce Phantom fleet.
                </p>
            </div>
        @endforelse
    </div>
</section>

<!-- 8. Partner Brands Showcase Strip -->
<section id="brands" class="sec-block" style="background:#090c14; border-top:1px solid var(--border-gold); padding:50px 80px;">
    <div style="text-align:center; margin-bottom:30px;">
        <span class="sec-tag" style="font-size:0.75rem;">OFFICIAL GLOBAL PARTNERS & LUXURY AFFILIATIONS</span>
    </div>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:40px; opacity:0.85;">
        @forelse($brands as $b)
            @php($val = parseDataVal($b))
            <img src="{{ asset('storage/' . ($val['image'] ?? '')) }}" alt="Brand" style="height:36px; filter:brightness(0) invert(1); opacity:0.8;" onerror="this.style.display='none'">
        @empty
            <span style="font-family:'Cinzel',serif; font-size:1.2rem; color:var(--text-muted); letter-spacing:0.2em; text-transform:uppercase;">THE LEADING HOTELS OF THE WORLD</span>
            <span style="font-family:'Cinzel',serif; font-size:1.2rem; color:var(--text-muted); letter-spacing:0.2em; text-transform:uppercase;">VIRTUOSO LUXURY</span>
            <span style="font-family:'Cinzel',serif; font-size:1.2rem; color:var(--text-muted); letter-spacing:0.2em; text-transform:uppercase;">MICHELIN GUIDE 2026</span>
            <span style="font-family:'Cinzel',serif; font-size:1.2rem; color:var(--text-muted); letter-spacing:0.2em; text-transform:uppercase;">CONDE NAST TRAVELLER</span>
        @endforelse
    </div>
</section>
@endsection
