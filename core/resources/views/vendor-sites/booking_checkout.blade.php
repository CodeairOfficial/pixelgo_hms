@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:900px; margin:0 auto;">
        <span class="sec-tag">STEP 2 OF 3 — PAYMENT SETTLEMENT</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.2rem; color:#fff; margin-bottom:10px;">Select Settlement Mode</h1>
        <p style="color:var(--text-muted); font-size:1.05rem; margin-bottom:32px;">Choose online Razorpay checkout or offline Pay at Hotel cash payment.</p>

        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:14px; padding:40px;">
            <div style="border-bottom:1px solid var(--border-gold); padding-bottom:20px; margin-bottom:28px;">
                <span style="font-size:0.8rem; color:var(--text-muted);">GUEST NAME: {{ $guestData['guest_name'] ?? 'Valued Guest' }} | SUITE: {{ $roomType?->name ?? 'Room Reservation' }} | BOOKING: #{{ $booking->booking_number }}</span>
                <h3 style="font-family:'Cinzel',serif; color:var(--accent-gold-bright); font-size:2rem; margin-top:6px;">
                    ₹ {{ number_format($totalAmount, 2) }} <span style="font-size:0.85rem; color:var(--text-muted);">(Base ₹ {{ number_format($basePrice, 2) }} + {{ $gstRate }}% GST ₹ {{ number_format($gstAmount, 2) }})</span>
                </h3>
            </div>

            <div style="display:grid; grid-template-columns: 1fr; gap:24px; margin-bottom:30px;">
                <!-- Option 1: Real Razorpay SDK -->
                <div style="background:#080c14; border:1px solid var(--accent-gold-bright); border-radius:12px; padding:24px; text-align:center;">
                    <i class="fa-solid fa-credit-card" style="font-size:2.5rem; color:var(--accent-gold-bright); margin-bottom:14px;"></i>
                    <h4 style="font-family:'Cinzel',serif; color:#fff; font-size:1.2rem; margin-bottom:8px;">ONLINE RAZORPAY SDK</h4>
                    <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:20px;">UPI, QR Code, Credit/Debit Cards, Netbanking</p>
                    <button type="button" onclick="triggerRazorpay()" class="btn-gold-luxury w-100" style="padding:12px 0;">LAUNCH RAZORPAY <i class="fa-solid fa-bolt ms-1"></i></button>
                </div>
                <!-- Group 5 (2026-11-12): the Pay at Hotel offline option is
                     removed with the deleted create-offline-booking endpoint.
                     It confirmed bookings that were never saved. -->
            </div>
        </div>
    </div>
</section>

<script>
    // Group 10 (W39/W34): the REAL payment flow. The old script posted a
    // client-chosen amount to /api/v1/bookings/create-razorpay-order,
    // fell back to a mock key ("rzp_test_mockkey") and a fake hotel
    // name, then redirected to the summary with the Razorpay payment id
    // (or the fabricated 'BK-TAJ-8812') as the booking ref — and did
    // the same redirect even when Razorpay failed to load, so a failed
    // payment still showed "Booking Confirmed!". Now: initiate the
    // payment for THIS pending booking, confirm it, open Razorpay with
    // the real key, verify the signature server-side, and only then
    // go to the summary with the real booking number. A failed verify
    // stays on this page with the error.
    const BOOKING_ID = {{ $booking->id }};
    const BOOKING_NUMBER = "{{ $booking->booking_number }}";
    const CSRF_TOKEN = '{{ csrf_token() }}';

    async function triggerRazorpay() {
        const initRes = await fetch("{{ url('/booking/payment/public/initiate') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: JSON.stringify({ booking_id: BOOKING_ID, gateway: 'razorpay', currency: 'INR' })
        });
        const init = await initRes.json();
        if (!init.success) { alert(init.error || 'Could not start payment. Please try again.'); return; }

        const confirmRes = await fetch(init.redirect_url, { headers: { 'Accept': 'application/json' } });
        const confirm = await confirmRes.json();
        if (!confirm.success) { alert(confirm.error || 'Could not confirm payment. Please try again.'); return; }

        if (!window.Razorpay) { alert('Payment gateway failed to load. Please check your connection and try again.'); return; }

        var options = {
            "key": confirm.razorpay_key,
            "amount": Math.round(confirm.amount * 100),
            "currency": confirm.currency || "INR",
            "name": confirm.business_name || "Hotel Booking",
            "description": "Suite Reservation Payment — Booking #" + BOOKING_NUMBER,
            "order_id": confirm.order_id,
            "handler": async function (response) {
                const vRes = await fetch("{{ url('/booking/payment/public/verify') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature
                    })
                });
                const vJson = await vRes.json();
                if (vJson.success) {
                    window.location.href = "{{ url('booking/summary?ref=') }}" + (vJson.booking_number || BOOKING_NUMBER);
                } else {
                    alert(vJson.error || 'Payment verification failed. Your card was not charged for this booking; please try again.');
                }
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
</script>
@endsection
