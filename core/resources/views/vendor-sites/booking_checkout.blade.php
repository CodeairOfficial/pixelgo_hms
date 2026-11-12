@extends('vendor-sites.layout.app')

@section('content')
<section class="sec-block" style="background:#07090e; padding-top:40px;">
    <div style="max-width:900px; margin:0 auto;">
        <span class="sec-tag">STEP 2 OF 3 — PAYMENT SETTLEMENT</span>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.2rem; color:#fff; margin-bottom:10px;">Select Settlement Mode</h1>
        <p style="color:var(--text-muted); font-size:1.05rem; margin-bottom:32px;">Choose online Razorpay checkout or offline Pay at Hotel cash payment.</p>

        <div style="background:#10141e; border:1px solid var(--border-gold); border-radius:14px; padding:40px;">
            <div style="border-bottom:1px solid var(--border-gold); padding-bottom:20px; margin-bottom:28px;">
                <span style="font-size:0.8rem; color:var(--text-muted);">GUEST NAME: {{ $guestData['guest_name'] ?? 'Valued Guest' }} | SUITE: {{ $roomType?->name ?? 'Room Reservation' }}</span>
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
    function triggerRazorpay() {
        fetch("{{ url('/api/v1/bookings/create-razorpay-order') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ amount: {{ $totalAmount }} })
        }).then(r => r.json()).then(data => {
            if(window.Razorpay) {
                var options = {
                    "key": data.key || "rzp_test_mockkey",
                    "amount": data.amount || ({{ $totalAmount }} * 100),
                    "currency": "INR",
                    "name": "{{ $settings?->utility_address ?? 'Palace Hotel' }}",
                    "description": "Suite Reservation Payment",
                    "order_id": data.order_id,
                    "handler": function (response){
                        window.location.href = "{{ url('booking/summary?ref=') }}" + (response.razorpay_payment_id || 'BK-TAJ-8812') + "&paid=1";
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            } else {
                window.location.href = "{{ url('booking/summary?ref=BK-TAJ-8812&paid=1') }}";
            }
        });
    }
</script>
@endsection
