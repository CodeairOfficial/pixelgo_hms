@extends('owner.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card b-radius--10">
                <div class="card-header text-center">
                    <h5 class="card-title mb-0">@lang('Complete Payment')</h5>
                    <p class="text-muted mb-0">@lang('Booking') #{{ $booking->booking_number }}</p>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <h3>{{ showAmount($rzpData['amount']) }}</h3>
                        <p class="text-muted">@lang('Amount to be paid via Razorpay')</p>
                    </div>

                    <button id="payBtn" class="btn btn--primary btn-lg w-100">
                        <i class="las la-credit-card"></i> @lang('Pay Now')
                    </button>

                    <a href="{{ route('owner.resort.booking.detail', $booking->id) }}" class="btn btn--dark mt-3 w-100">
                        @lang('Pay Later / Skip')
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    'use strict';
    var options = {
        "key": "{{ $rzpData['razorpay_key'] }}",
        "amount": "{{ round($rzpData['amount'] * 100) }}",
        "currency": "{{ $rzpData['currency'] }}",
        "name": "{{ gs('site_name') }}",
        "description": "Resort Booking #{{ $booking->booking_number }}",
        "order_id": "{{ $rzpData['order_id'] }}",
        "handler": function (response) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('owner.resort.booking.razorpay.verify') }}";

            var fields = {
                '_token': '{{ csrf_token() }}',
                'resort_booking_id': '{{ $booking->id }}',
                'razorpay_order_id': response.razorpay_order_id,
                'razorpay_payment_id': response.razorpay_payment_id,
                'razorpay_signature': response.razorpay_signature,
            };

            for (var key in fields) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        },
        "theme": {
            "color": "#4634ff"
        }
    };

    document.getElementById('payBtn').onclick = function () {
        var rzp = new Razorpay(options);
        rzp.open();
    };
</script>
@endpush
