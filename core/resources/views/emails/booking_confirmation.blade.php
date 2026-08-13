<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Confirmation — {{ $booking->hotel?->name ?? 'The Taj Palace' }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #07090e; color: #e2e8f0; margin: 0; padding: 40px 20px; }
        .email-container { max-width: 680px; margin: 0 auto; background-color: #0d111a; border: 1px solid rgba(197, 160, 89, 0.4); border-radius: 12px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.8); }
        .email-header { padding: 32px; background: linear-gradient(180deg, #121824 0%, #0d111a 100%); border-bottom: 1px solid rgba(197, 160, 89, 0.3); display: flex; justify-content: space-between; align-items: center; }
        .email-body { padding: 36px 32px; }
        .hotel-title { font-size: 22px; font-weight: 700; color: #f0ce88; text-transform: uppercase; letter-spacing: 2px; margin: 0; }
        .booking-ref-badge { background: rgba(197, 160, 89, 0.15); border: 1px solid #c5a059; color: #f0ce88; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th, .data-table td { padding: 12px 14px; border-bottom: 1px solid rgba(255,255,255,0.08); text-align: left; font-size: 14px; }
        .data-table th { color: #94a3b8; font-weight: 600; }
        .data-table td { color: #ffffff; }
        .instruction-box { background: rgba(197, 160, 89, 0.08); border-left: 4px solid #c5a059; padding: 18px; margin-top: 28px; border-radius: 4px; }
        .email-footer { padding: 24px 32px; background: #05070c; border-top: 1px solid rgba(197, 160, 89, 0.2); font-size: 12px; color: #64748b; text-align: center; }
        .email-footer a { color: #f0ce88; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div>
                <h1 class="hotel-title">{{ $booking->hotel?->name ?? 'THE TAJ MAHAL PALACE' }}</h1>
                <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">Apollo Bunder, Colaba, Mumbai, Maharashtra 400001</p>
            </div>
            <span class="booking-ref-badge">CONFIRMED</span>
        </div>

        <div class="email-body">
            <h2 style="color: #ffffff; font-size: 20px; margin-top: 0;">Royal Stay Reservation Folio</h2>
            <p style="color: #94a3b8; font-size: 14px;">Dear {{ $booking->guest_name ?? 'Valued Guest' }}, thank you for choosing our heritage residences. Your booking is confirmed.</p>

            <table class="data-table">
                <tr><th>Booking Reference</th><td><strong>{{ $booking->booking_number ?? 'BK-TAJ-8812' }}</strong></td></tr>
                <tr><th>Guest Name</th><td>{{ $booking->guest_name }} ({{ $booking->mobile }})</td></tr>
                <tr><th>Identity Status</th><td><span style="color:#4ade80; font-weight:700;">VERIFIED {{ $frro?->nationality_type == 'INTERNATIONAL' ? 'FRRO FORM C COMPLIANT' : 'DOMESTIC ID' }}</span></td></tr>
                <tr><th>Stay Schedule</th><td>{{ $booking->check_in }} to {{ $booking->check_out }}</td></tr>
                <tr><th>Payment Mode</th><td>{{ strtoupper($booking->payment_mode ?? 'ONLINE RAZORPAY SDK') }}</td></tr>
                <tr><th>Total Amount Paid</th><td><strong>₹ {{ number_format($booking->total_amount ?? 53100) }}</strong> (Includes 18% GST HSN 996311)</td></tr>
            </table>

            <!-- Hotel Custom Stay Instructions -->
            @if(!empty($settings?->hotel_stay_instructions))
            <div class="instruction-box">
                <h4 style="margin: 0 0 10px 0; color: #f0ce88; font-size: 14px; text-transform: uppercase;">🏨 Hotel Custom Stay Instructions</h4>
                <ul style="margin: 0; padding-left: 20px; color: #cbd5e1; font-size: 13px;">
                    @foreach($settings->hotel_stay_instructions as $instruction)
                        <li style="margin-bottom: 6px;">{{ $instruction }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <!-- Mandatory Bottom Platform Attribution -->
        <div class="email-footer">
            <p style="margin: 0 0 8px 0;">Designed & Engineered by <a href="https://pixelgo.live" target="_blank">PixelGo HMS OS</a></p>
            <p style="margin: 0;">This email confirmation was dispatched automatically via PixelGo HMS Engine.</p>
        </div>
    </div>
</body>
</html>
