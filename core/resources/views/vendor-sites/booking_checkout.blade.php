@extends('vendor-sites.layout.app')

@section('content')
{{-- S12 checkout, Mistral v4: light bg #fbfbf8, ink #18181b, orange #ff8204.
     Payment stays the real Razorpay flow (UPI / Card via Razorpay).
     shortcut: no Pay at Property option — it was removed in Group 5
     because it confirmed bookings that were never saved; re-adding it
     needs a real offline-payment design, not a button. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:40px 0;">
    <div class="container" style="max-width:900px;">
        <span class="badge mb-2" style="background:#fff7ed; color:#c2410c; border:1px solid #ff8204;">Step 2 of 3 — Payment</span>
        <h1 class="fw-bold mb-2" style="color:#18181b;">Checkout</h1>
        <p style="color:#52525b; margin-bottom:24px;">Review your booking and pay securely with UPI or Card via Razorpay.</p>

        <div style="background:#fff; border:1px solid #e7e5e4; border-radius:16px; padding:32px; box-shadow:0 8px 30px rgba(24,24,27,.06);">
            <div style="border-bottom:1px solid #e7e5e4; padding-bottom:20px; margin-bottom:24px;">
                <p class="mb-1" style="color:#52525b; font-size:.9rem;">Booking #{{ $booking->booking_number }} &middot; {{ $roomType?->name ?? 'Room Reservation' }}</p>
                <h3 class="fw-bold mb-0" style="color:#18181b;">
                    {{ showAmount($totalAmount) }}
                </h3>
            </div>

            <h5 class="fw-bold mb-3" style="color:#18181b;">Price breakup</h5>
            <table class="table mb-4">
                <tbody>
                    <tr><th style="color:#52525b;">Room fare</th><td class="text-end">{{ showAmount($basePrice) }}</td></tr>
                    @if(($booking->total_discount ?? 0) > 0)
                    <tr><th style="color:#52525b;">Discount</th><td class="text-end text-success">&minus;{{ showAmount($booking->total_discount) }}</td></tr>
                    @endif
                    <tr><th style="color:#52525b;">GST ({{ $gstRate }}%)</th><td class="text-end">{{ showAmount($gstAmount) }}</td></tr>
                    <tr><th style="color:#18181b;">Total payable</th><td class="text-end fw-bold" style="color:#18181b;">{{ showAmount($totalAmount) }}</td></tr>
                </tbody>
            </table>

            <h5 class="fw-bold mb-3" style="color:#18181b;">Guest details</h5>
            <table class="table mb-4">
                <tbody>
                    <tr><th style="color:#52525b;">Name</th><td>{{ $guestData['guest_name'] ?? 'Valued Guest' }}</td></tr>
                    @if(!empty($guestData['email']))<tr><th style="color:#52525b;">Email</th><td>{{ $guestData['email'] }}</td></tr>@endif
                    @if(!empty($guestData['mobile']))<tr><th style="color:#52525b;">Phone</th><td>{{ $guestData['mobile'] }}</td></tr>@endif
                </tbody>
            </table>

            <div style="background:#fbfbf8; border:1px solid #e7e5e4; border-radius:12px; padding:24px; text-align:center;">
                <h4 class="fw-bold mb-2" style="color:#18181b;">Pay Online — UPI / Card</h4>
                <p style="color:#52525b; font-size:.9rem; margin-bottom:20px;">UPI, QR Code, Credit/Debit Cards, Netbanking via Razorpay</p>
                <button type="button" onclick="triggerRazorpay()" class="btn btn-lg fw-bold border-0 w-100" style="background:#ff8204; color:#fff; border-radius:10px; padding:12px;">Pay and Confirm Booking</button>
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
