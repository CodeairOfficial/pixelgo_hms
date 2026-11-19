@extends('vendor-sites.layout.app')

@section('content')
@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block summary-folio-section">
    <div class="summary-folio-container">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="sec-tag">STEP 3 OF 3 &bull; CONFIRMATION FOLIO</span>
            <span class="badge-status-pill {{ $isConfirmed ? 'status-confirmed' : 'status-pending' }}">
                <span class="dot"></span> {{ $isConfirmed ? 'RESERVATION CONFIRMED' : 'PAYMENT PENDING' }}
            </span>
        </div>

        <h1 class="summary-hero-heading">{{ $isConfirmed ? 'Booking Confirmed!' : 'Reservation Recorded' }}</h1>
        <p class="summary-hero-sub">{{ $isConfirmed ? 'Your stay has been confirmed and registered in our hotel property management system. Summary details are provided below.' : 'Your booking is recorded in our system and awaiting payment settlement. Please complete the transaction to guarantee your room.' }}</p>

        <div class="folio-card-gold">
            <div class="folio-meta-header">
                <div>
                    <span class="meta-label">BOOKING REFERENCE CODE</span>
                    <h2 class="meta-booking-code">{{ $bookingNumber }}</h2>
                </div>
                <div>
                    <span class="frro-compliance-badge">
                        <i class="las la-shield-alt"></i>
                        {{ $frro?->nationality_type == 'INTERNATIONAL' ? ($frro?->passport_number ? 'FRRO FORM C COMPLIANT' : 'FRRO DETAILS PENDING') : 'ID DETAILS RECORDED' }}
                    </span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="folio-summary-table">
                    <tbody>
                        <tr>
                            <td class="col-lbl"><i class="las la-user text-gold me-2"></i> Guest Name</td>
                            <td class="col-val">{{ $booking?->contact_info?->name ?? ($frro?->full_name ?? 'Guest') }}</td>
                        </tr>
                        <tr>
                            <td class="col-lbl"><i class="las la-phone text-gold me-2"></i> Contact Info</td>
                            <td class="col-val">{{ $booking?->contact_info?->phone ?? $frro?->mobile_phone }} &bull; {{ $booking?->contact_info?->email ?? $frro?->email_address }}</td>
                        </tr>
                        <tr>
                            <td class="col-lbl"><i class="las la-id-card text-gold me-2"></i> Statutory Verification</td>
                            <td class="col-val">
                                {{ $frro?->nationality_type == 'INTERNATIONAL' ? ($frro?->passport_number ? ('Passport: ' . $frro->passport_number) : 'Passport details pending') : ('Domestic ID: ' . ($frro?->domestic_id_number ?? 'Recorded on File')) }}
                            </td>
                        </tr>
                        <tr class="total-row">
                            <td class="col-lbl"><i class="las la-receipt text-gold me-2"></i> Total Tariff</td>
                            <td class="col-val text-gold-highlight">
                                ₹ {{ number_format($booking?->total_amount ?? $totalAmount, 2) }}
                                <span class="gst-subtext d-block">(Includes {{ $gstRate }}% GST under SAC 9963)</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Action Ribbon -->
            <div class="folio-actions-ribbon mt-4">
                <button type="button" onclick="toggleEmailPreview()" class="btn-gold-action">
                    <i class="fa-solid fa-envelope me-2"></i> Preview Confirmation Email
                </button>
                <button type="button" onclick="window.print()" class="btn-gold-outline">
                    <i class="fa-solid fa-print me-2"></i> Print Folio / Receipt
                </button>
                <a href="{{ url('/') }}" class="btn-gold-outline">
                    Return to Hotel Home
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Astryx-Aligned Responsive Folio Styles */
.summary-folio-section {
    background: #07090e;
    padding: clamp(24px, 5vw, 48px) 16px;
    min-height: 80vh;
}
.summary-folio-container {
    max-width: 880px;
    margin: 0 auto;
}
.summary-hero-heading {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    color: #ffffff;
    margin: 4px 0 8px;
    font-weight: 700;
}
.summary-hero-sub {
    color: var(--text-muted, #94a3b8);
    font-size: clamp(0.9rem, 2vw, 1.05rem);
    margin-bottom: 28px;
}
.badge-status-pill {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.badge-status-pill .dot { width: 6px; height: 6px; border-radius: 50%; }
.status-confirmed { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.3); }
.status-confirmed .dot { background: #4ade80; }
.status-pending { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
.status-pending .dot { background: #fbbf24; }

.folio-card-gold {
    background: #10141e;
    border: 1px solid var(--border-gold, #c5a059);
    border-radius: 12px;
    padding: clamp(20px, 4vw, 36px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
}
.folio-meta-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(197, 160, 89, 0.3);
    padding-bottom: 18px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
}
.meta-label {
    font-size: 0.75rem;
    letter-spacing: 0.06em;
    color: var(--text-muted, #94a3b8);
    display: block;
}
.meta-booking-code {
    font-family: 'Cinzel', serif;
    color: var(--accent-gold-bright, #f1c40f);
    font-size: clamp(1.3rem, 3vw, 1.8rem);
    margin: 2px 0 0;
    font-variant-numeric: tabular-nums;
}
.frro-compliance-badge {
    background: rgba(197, 160, 89, 0.15);
    border: 1px solid var(--accent-gold-bright, #c5a059);
    color: var(--accent-gold-bright, #c5a059);
    font-weight: 700;
    font-size: 0.8rem;
    padding: 6px 12px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.folio-summary-table {
    width: 100%;
    border-collapse: collapse;
}
.folio-summary-table tr {
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.folio-summary-table td {
    padding: 12px 6px;
    font-size: 0.92rem;
}
.col-lbl {
    color: var(--text-muted, #94a3b8);
    width: 35%;
}
.col-val {
    color: #ffffff;
    font-weight: 600;
    text-align: right;
}
.text-gold-highlight {
    color: var(--accent-gold-bright, #f1c40f) !important;
    font-size: 1.3rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}
.gst-subtext {
    font-size: 0.72rem;
    color: var(--text-muted, #94a3b8);
    font-weight: 400;
    margin-top: 2px;
}

.folio-actions-ribbon {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.btn-gold-action {
    background: var(--accent-gold-bright, #c5a059);
    color: #07090e;
    font-weight: 700;
    font-size: 0.88rem;
    padding: 12px 20px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    flex: 1;
    min-width: 200px;
    transition: opacity 0.15s ease;
}
.btn-gold-action:hover { opacity: 0.9; }
.btn-gold-outline {
    background: transparent;
    border: 1px solid var(--border-gold, #c5a059);
    color: var(--accent-gold-bright, #c5a059);
    font-weight: 600;
    font-size: 0.88rem;
    padding: 12px 18px;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    transition: background 0.15s ease;
}
.btn-gold-outline:hover {
    background: rgba(197, 160, 89, 0.1);
    color: var(--accent-gold-bright, #c5a059);
}
</style>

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
