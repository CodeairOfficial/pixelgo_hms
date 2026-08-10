@extends('guest.layout.master')
@section('title', ($vendor->hotel_name ?? 'Hotel') . ' — Landing')
@section('content')
<section class="section" id="hero">
    <div class="container" style="padding:2rem 1.4rem 2rem;display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:2rem;align-items:center">
        <div>
            <div style="display:inline-flex;align-items:center;gap:.4rem;padding:.18rem .55rem;border-radius:999px;border:1px solid rgba(56,189,248,.5);background:rgba(15,23,42,.9);font-size:.7rem;color:#a5b4fc;margin-bottom:1rem">Guest Site</div>
            <div style="font-size:2.1rem;line-height:1.12;font-weight:700;letter-spacing:-.03em;margin-bottom:.6rem">{{ $vendor->hotel_name ?? 'Hotel' }}</div>
            <div style="font-size:.95rem;color:#cbd5f5;max-width:28rem;margin-bottom:1rem">{{ $setting->description }}</div>
            <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1rem">
                <div style="padding:.24rem .65rem;border-radius:999px;font-size:.72rem;background:rgba(15,23,42,.95);border:1px solid rgba(148,163,184,.5)">Daily / Hourly / Monthly</div>
                <div style="padding:.24rem .65rem;border-radius:999px;font-size:.72rem;background:rgba(15,23,42,.95);border:1px solid rgba(148,163,184,.5)">In-room Dining</div>
            </div>
            <div style="font-size:.82rem;color:#9ca3af">Check-in {{ showDateTime($setting->checkin_time,'H:i') }} · Check-out {{ showDateTime($setting->checkout_time,'H:i') }}</div>
        </div>
        <div style="border-radius:1.2rem;padding:1rem;background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border:1px solid rgba(148,163,184,.35);box-shadow:0 20px 40px rgba(15,23,42,.95)">
            <div style="display:flex;gap:.5rem;align-items:center;justify-content:flex-end;margin-bottom:.8rem">
                <a href="{{ route('guest.booking') }}" style="border-radius:999px;padding:.5rem 1rem;font-size:.82rem;background:linear-gradient(135deg,#0ea5e9,#22c55e);color:#020617">Book Room</a>
                <a href="{{ route('guest.restaurant.menu') }}" style="border-radius:999px;padding:.5rem 1rem;font-size:.82rem;border:1px solid rgba(148,163,184,.7);color:#e5e7eb">Browse Menu</a>
                @php
                    $mapLink = $setting->google_place_id 
                        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($vendor->hotel_name ?? 'Hotel') . '&query_place_id=' . $setting->google_place_id 
                        : ($setting->hotel_address ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($setting->hotel_address) : null);
                @endphp
                @if ($mapLink)
                    <a href="{{ $mapLink }}" target="_blank" style="border-radius:999px;padding:.5rem 1rem;font-size:.82rem;border:1px solid rgba(148,163,184,.7);color:#e5e7eb">View on Map</a>
                @endif
            </div>
            <div style="border-radius:.9rem;background:linear-gradient(135deg,#0ea5e9,#22c55e);height:200px;display:flex;align-items:center;justify-content:center;color:#020617">Cover Photo</div>
        </div>
    </div>
 </section>
<section class="section" id="features" style="max-width:1120px;margin:0 auto;padding:1rem 1.4rem 2rem">
    <div class="section-header" style="text-align:center;margin-bottom:1.2rem">
        <div style="font-size:.72rem;color:#38bdf8;text-transform:uppercase;letter-spacing:.16em;margin-bottom:.35rem">Features</div>
        <div style="font-size:1.3rem;font-weight:600;margin-bottom:.25rem">Why Stay at {{ $vendor->hotel_name }}</div>
        <div style="font-size:.86rem;color:#9ca3af;max-width:36rem;margin:0 auto">Smart booking and dining powered by PixelGO HMS.</div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem">
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">
            <div style="font-size:.7rem;color:#a5b4fc;margin-bottom:.25rem">Booking</div>
            <div style="font-weight:600;margin-bottom:.25rem">Smart Booking</div>
            <div style="color:#9ca3af;font-size:.8rem">Daily, hourly, monthly options.</div>
        </div>
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">
            <div style="font-size:.7rem;color:#a5b4fc;margin-bottom:.25rem">Dining</div>
            <div style="font-weight:600;margin-bottom:.25rem">In-Room Dining</div>
            <div style="color:#9ca3af;font-size:.8rem">Order and charge to room.</div>
        </div>
        <div style="background:radial-gradient(circle at top,rgba(15,23,42,.9),#020617);border-radius:1rem;border:1px solid rgba(148,163,184,.35);padding:.9rem .95rem;font-size:.82rem;box-shadow:0 16px 32px rgba(15,23,42,.95)">
            <div style="font-size:.7rem;color:#a5b4fc;margin-bottom:.25rem">Security</div>
            <div style="font-weight:600;margin-bottom:.25rem">KYC</div>
            <div style="color:#9ca3af;font-size:.8rem">Optional or mandatory as per hotel policy.</div>
        </div>
    </div>
</section>
@endsection
