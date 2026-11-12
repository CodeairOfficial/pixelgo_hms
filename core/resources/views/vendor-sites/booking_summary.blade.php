@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:900px; margin:0 auto;">
        <span class="sec-tag">STEP 3 OF 3 — CONFIRMATION FOLIO</span>
        {{-- Group 10 (W40): the heading follows the real payment state.
        The old page printed "Booking Confirmed!" for every visit —
        including unpaid pending bookings and the fabricated
        'BK-TAJ-8812' ref. --}}
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.2rem; color:#fff; margin-bottom:10px;">{{ $isConfirmed ? 'Booking Confirmed!' : 'Payment Pending' }}</h1>
        <p style="color:var(--text-muted); font-size:1.05rem; margin-bottom:32px;">{{ $isConfirmed ? 'Your reservation has been processed successfully. Summary details are provided below.' : 'Your booking is recorded but not yet paid. Please complete the payment to confirm your stay.' }}</p>

        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:14px; padding:40px;">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-gold); padding-bottom:20px; margin-bottom:24px;">
                <div>
                    <span style="font-size:0.8rem; color:var(--text-muted);">BOOKING REFERENCE CODE</span>
                    <h2 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.8rem; margin:4px 0;">{{ $bookingNumber }}</h2>
                </div>
                {{-- Group 10 (W40): the old badge claimed 'DOMESTIC ID
                VERIFIED' for every domestic guest, but the KYC form
                never collects a domestic ID number — nothing was ever
                verified. The badge now says only what the FRRO record
                actually shows. --}}
                <span style="background:rgba(197, 160, 89, 0.15); border:1px solid var(--accent-gold-bright); color:var(--accent-gold-bright); font-weight:700; font-size:0.85rem; padding:6px 14px; border-radius:20px;">
                    {{ $frro?->nationality_type == 'INTERNATIONAL' ? ($frro?->passport_number ? 'FRRO FORM C COMPLIANT' : 'FRRO DETAILS INCOMPLETE') : 'DETAILS RECORDED' }}
                </span>
            </div>

            <table style="width:100%; border-collapse:collapse; margin-bottom:30px;">
                <tr style="border-bottom:1px solid rgba(255,255,255,0.08);">
                    <td style="padding:12px 0; color:var(--text-muted);">Guest Name</td>
                    {{-- Group 10 (W40): Booking has no guest_name column
                    — the old read always fell through to the FRRO name.
                    The guest's name lives in contact_info. --}}
                    <td style="padding:12px 0; color:#fff; font-weight:600; text-align:right;">{{ $booking?->contact_info?->name ?? ($frro?->full_name ?? 'Guest') }}</td>
                </tr>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.08);">
                    <td style="padding:12px 0; color:var(--text-muted);">Guest Phone / Email</td>
                    <td style="padding:12px 0; color:#fff; font-weight:600; text-align:right;">{{ $booking?->contact_info?->phone ?? $frro?->mobile_phone }} ({{ $booking?->contact_info?->email ?? $frro?->email_address }})</td>
                </tr>
                <tr style="border-bottom:1px solid rgba(255,255,255,0.08);">
                    <td style="padding:12px 0; color:var(--text-muted);">Statutory Identification</td>
                    <td style="padding:12px 0; color:#4ade80; font-weight:700; text-align:right;">
                        {{-- Group 10 (W40): never claim 'Aadhaar Verified'
                        when no domestic ID number was ever collected. --}}
                        {{ $frro?->nationality_type == 'INTERNATIONAL' ? ($frro?->passport_number ? ('Passport # ' . $frro->passport_number) : 'Passport details not provided') : ('Domestic ID: ' . ($frro?->domestic_id_number ?? 'Not provided')) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 0; color:var(--text-muted);">Total Amount</td>
                    <td style="padding:12px 0; color:var(--accent-gold-bright); font-weight:700; font-size:1.3rem; text-align:right;">
                        ₹ {{ number_format($booking?->total_amount ?? $totalAmount, 2) }} (Inc. {{ $gstRate }}% GST)
                    </td>
                </tr>
            </table>

            <div style="display:flex; gap:16px;">
                <button type="button" onclick="toggleEmailPreview()" class="btn-gold-luxury flex-grow-1" style="padding:14px 0;"><i class="fa-solid fa-envelope me-2"></i> PREVIEW SENT CONFIRMATION EMAIL</button>
                <a href="{{ url('/') }}" class="btn-gold-luxury" style="background:transparent; border-color:var(--border-gold); padding:14px 24px;">RETURN HOME</a>
            </div>
        </div>
    </div>
</section>

<!-- Luxury Confirmation Email Preview Modal -->
<div id="emailModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); backdrop-filter:blur(10px); z-index:99999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#0d111a; border:1px solid var(--border-gold); border-radius:12px; max-width:640px; width:100%; max-height:90vh; overflow-y:auto; padding:32px;">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-gold); padding-bottom:16px; margin-bottom:20px;">
            <h3 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:1.2rem; margin:0;">📧 HTML CONFIRMATION EMAIL PREVIEW</h3>
            <button onclick="toggleEmailPreview()" style="background:none; border:none; color:#fff; font-size:1.4rem; cursor:pointer;">✕</button>
        </div>

        <div style="background:#040508; border:1px solid var(--border-gold); border-radius:8px; padding:24px;">
            <h2 style="font-family:'Cinzel',serif; color:#fff; font-size:1.4rem; margin-top:0;">{{ $vendorWebsite?->hotel?->name ?? '' }}</h2>
            @if($settings?->utility_address)
            <p style="color:var(--text-muted); font-size:0.85rem;">{{ $settings->utility_address }}</p>
            @endif
            <hr style="border-color:var(--border-gold); margin:16px 0;">

            <p style="color:#fff; font-size:0.95rem;">Dear <strong>{{ $booking?->contact_info?->name ?? ($frro?->full_name ?? 'Valued Guest') }}</strong>,</p>
            <p style="color:var(--text-muted); font-size:0.88rem;">Thank you for reserving with us. Your booking <strong>{{ $bookingNumber }}</strong> {{ $isConfirmed ? 'is confirmed and paid.' : 'is recorded and awaiting payment.' }}</p>

            @if(!empty($settings?->hotel_stay_instructions))
            <div style="background:rgba(197, 160, 89, 0.08); border-left:4px solid var(--accent-gold-bright); padding:14px; margin:18px 0;">
                <strong style="color:var(--accent-gold-bright); font-size:0.82rem; text-transform:uppercase;">🏨 Hotel Custom Stay Instructions:</strong>
                <ul style="margin:8px 0 0 0; padding-left:18px; color:var(--text-muted); font-size:0.82rem;">
                    @foreach($settings->hotel_stay_instructions as $ins)
                        <li>{{ $ins }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <p style="color:var(--accent-gold-bright); font-weight:700; font-size:1.1rem;">
                Total Amount: ₹ {{ number_format($booking?->total_amount ?? $totalAmount, 2) }}
            </p>
            <hr style="border-color:var(--border-gold); margin:16px 0;">
            
            <p style="text-align:center; font-size:0.75rem; color:var(--text-muted); margin:0;">
                Designed & Engineered by <a href="https://pixelgo.live" target="_blank" style="color:var(--accent-gold-bright); text-decoration:none; font-weight:700;">PixelGo HMS OS</a>
            </p>
        </div>
    </div>
</div>

<script>
    function toggleEmailPreview() {
        let modal = document.getElementById('emailModal');
        modal.style.display = (modal.style.display === 'flex') ? 'none' : 'flex';
    }
</script>
@endsection
