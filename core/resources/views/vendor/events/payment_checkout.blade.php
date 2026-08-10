<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | {{ $booking->booking_number }}</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            
            <h3 class="mb-4">Secure Payment for Banquet</h3>
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="text-muted mb-3">Booking Details</h5>
                    
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Event Name:</span>
                        <span class="font-weight-bold">{{ $booking->event_name }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Event Date:</span>
                        <span class="font-weight-bold">{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Amount Due:</span>
                        <span class="font-weight-bold text-primary" style="font-size: 1.2rem;">{{ config('app.currency_symbol', '₹') }} {{ number_format($due, 2) }}</span>
                    </div>

                    <button id="rzp-button1" class="btn btn-success btn-lg btn-block mt-4">Pay Now securely via Razorpay</button>
                    
                    <p class="text-muted mt-3 small">Please do not close this window until payment is fully processed.</p>
                </div>
            </div>

            <form action="{{ route('event.payment.verify') }}" method="POST" id="verify-form" class="d-none">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">
            </form>

        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ config('razorpay.key', env('RAZORPAY_KEY')) }}",
        "amount": "{{ round($due * 100) }}", 
        "currency": "INR",
        "name": "{{ $booking->owner->hotelSetting->hotel_name ?? $booking->owner->business_name ?? 'Banquet Pay' }}",
        "description": "Payment for Booking {{ $booking->booking_number }}",
        "order_id": "{{ $rzpOrder->id }}",
        "handler": function (response){
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            
            // Automatically submit verification form
            document.getElementById('verify-form').submit();
        },
        "prefill": {
            "name": "{{ $booking->guest_name ?? '' }}",
            "contact": "{{ $booking->guest_phone ?? '' }}"
        },
        "theme": {
            "color": "#3399cc"
        }
    };
    var rzp1 = new Razorpay(options);
    
    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
</script>

</body>
</html>
