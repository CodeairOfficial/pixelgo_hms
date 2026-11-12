@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:900px; margin:0 auto;">
        <span class="sec-tag">STEP 1 OF 3 — PRE-KYC GUEST FORM</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.2rem; color:#fff; margin-bottom:10px;">Guest Details & Statutory KYC</h1>
        <p style="color:var(--text-muted); font-size:1.05rem; margin-bottom:32px;">Please complete mandatory guest identification requirements under MHA Bureau of Immigration guidelines.</p>

        <form action="{{ url('booking/checkout') }}" method="POST" style="background:#10141e; border:1px solid var(--border-gold); border-radius:14px; padding:40px;">
            @csrf
            {{-- Group 10 (W39): the stay the guest is actually booking.
            The old form sent identity data only, so the checkout step
            could not build a real booking and priced one night from a
            fallback room type. --}}
            <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">

            <div style="margin-bottom:28px;">
                <label style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:0.9rem; text-transform:uppercase; letter-spacing:0.12em; display:block; margin-bottom:12px;">Your Stay — {{ $roomType->name }} (₹ {{ number_format($roomType->daily_price ?? $roomType->base_price ?? 0, 2) }} / night)</label>
                <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:16px;">
                    <div>
                        <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Check-in Date</label>
                        <input type="date" name="checkin_date" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Check-out Date</label>
                        <input type="date" name="checkout_date" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Rooms</label>
                        <input type="number" name="rooms" value="1" min="1" max="10" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                    </div>
                </div>
            </div>
            
            <div style="margin-bottom:28px;">
                <label style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:0.9rem; text-transform:uppercase; letter-spacing:0.12em; display:block; margin-bottom:12px;">1. Nationality & Identity Classification</label>
                <div style="display:flex; gap:20px;">
                    <label style="flex:1; background:#080c14; border:1px solid var(--border-gold); border-radius:8px; padding:16px; cursor:pointer; display:flex; align-items:center; gap:12px;">
                        <input type="radio" name="nationality_type" value="DOMESTIC" checked onclick="toggleFRRO(false)">
                        <div>
                            <strong style="color:#fff; display:block;">🇮🇳 Domestic (Indian National)</strong>
                            <small style="color:var(--text-muted);">Aadhaar, Driving License, Voter ID</small>
                        </div>
                    </label>
                    <label style="flex:1; background:#080c14; border:1px solid var(--border-gold); border-radius:8px; padding:16px; cursor:pointer; display:flex; align-items:center; gap:12px;">
                        <input type="radio" name="nationality_type" value="INTERNATIONAL" onclick="toggleFRRO(true)">
                        <div>
                            <strong style="color:var(--accent-gold-bright); display:block;">🌐 International (Foreign National)</strong>
                            <small style="color:var(--text-muted);">FRRO Form C Mandatory Compliance</small>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Basic Guest Details -->
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom:28px;">
                <div>
                    <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Full Name (As per Passport/ID)</label>
                    <input type="text" name="guest_name" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                </div>
                <div>
                    <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Mobile Phone Number</label>
                    <input type="text" name="mobile" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                </div>
                <div style="grid-column: span 2;">
                    <label style="color:var(--text-muted); font-size:0.85rem; display:block; margin-bottom:6px;">Email Address (For Booking Confirmation & Email Summary)</label>
                    <input type="email" name="email" required style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:12px; border-radius:6px;">
                </div>
            </div>

            <!-- International FRRO Form C Compliance Fields (Dynamic) -->
            <div id="frroBox" style="display:none; background:rgba(197, 160, 89, 0.08); border:1px solid var(--accent-gold-bright); border-radius:10px; padding:24px; margin-bottom:28px;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;">
                    <h4 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.1rem; margin:0;"><i class="fa-solid fa-passport me-2"></i> MHA BUREAU OF IMMIGRATION — FRRO FORM C MANDATORY FIELDS</h4>
                    <span style="background:var(--accent-gold-bright); color:#000; font-weight:700; font-size:0.7rem; padding:3px 8px; border-radius:4px;">STATUTORY MANDATE</span>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Passport Number</label>
                        <input type="text" name="passport_number" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Passport Expiry Date</label>
                        <input type="date" name="passport_expiry_date" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Country of Citizenship</label>
                        <input type="text" name="country_of_citizenship" placeholder="e.g. United Kingdom" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Visa Number & Type</label>
                        <input type="text" name="visa_number" placeholder="Tourist / e-Visa #..." style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Port of Entry in India</label>
                        <input type="text" name="port_of_entry_in_india" placeholder="e.g. Mumbai CSMI Airport" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Date of Arrival in India</label>
                        <input type="date" name="date_of_arrival_in_india" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;">
                    </div>
                    <div style="grid-column: span 2;">
                        <label style="color:var(--text-muted); font-size:0.82rem; display:block; margin-bottom:6px;">Permanent Home Country Address</label>
                        <textarea name="address_in_home_country" rows="2" style="width:100%; background:#080c14; border:1px solid var(--border-gold); color:#fff; padding:10px; border-radius:6px;"></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-gold-luxury w-100" style="padding:16px 0;">PROCEED TO PAYMENT SETTLEMENT <i class="fa-solid fa-arrow-right ms-2"></i></button>
        </form>
    </div>
</section>

<script>
    function toggleFRRO(isInternational) {
        document.getElementById('frroBox').style.display = isInternational ? 'block' : 'none';
    }
</script>
@endsection
