@extends('owner.layouts.app')
@section('panel')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ $pageTitle }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Amount to Pay:</span>
                            <strong>₹{{ number_format($deposit->amount, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Transaction ID:</span>
                            <strong>{{ $deposit->trx }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Booking ID:</span>
                            <strong>#{{ $deposit->booking_id }}</strong>
                        </div>
                    </div>
                    
                    <button id="rzp-button" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-lock me-2"></i>Pay Securely with Razorpay
                    </button>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">Secure payment powered by Razorpay</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $(document).ready(function() {
        var razorpayKey = "{{ config('razorpay.key') ?? env('RAZORPAY_KEY') }}";
        
        if (!razorpayKey) {
            notify('error', 'Razorpay configuration error');
            console.error('Razorpay key not configured');
            return;
        }
        
        var options = {
            key: razorpayKey,
            amount: {{ $deposit->amount * 100 }},
            currency: "{{ $deposit->method_currency }}",
            name: "{{ config('app.name', 'Hotel Booking') }}",
            description: "Booking Payment",
            order_id: "{{ $deposit->btc_wallet }}",
            handler: function(response) {
                $('#rzp-button').prop('disabled', true).text('Verifying payment...');
                
                $.ajax({
                    type: "POST",
                    url: "{{ route('booking.payment.verify') }}",
                    data: {
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        if (data.success) {
                            notify('success', data.message || 'Payment successful!');
                            setTimeout(function() {
                                window.location.href = "{{ route('owner.bookings.index') }}";
                            }, 1500);
                        } else {
                            notify('error', data.error || 'Verification failed');
                            $('#rzp-button').prop('disabled', false).text('Pay Securely with Razorpay');
                        }
                    },
                    error: function(xhr) {
                        console.error('Verification error:', xhr);
                        
                        let errorMsg = 'Verification failed';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMsg = xhr.responseJSON.error;
                        }
                        
                        notify('error', errorMsg);
                        $('#rzp-button').prop('disabled', false).text('Pay Securely with Razorpay');
                    }
                });
            },
            prefill: {
                name: "{{ auth()->user()->fullname ?? auth()->user()->name ?? '' }}",
                email: "{{ auth()->user()->email ?? '' }}",
                contact: "{{ auth()->user()->mobile ?? '' }}"
            },
            theme: { 
                color: '#3399cc' 
            },
            modal: {
                ondismiss: function() {
                    notify('info', 'Payment cancelled by user');
                },
                escape: true,
                backdropclose: false
            }
        };

        $('#rzp-button').click(function(e) {
            e.preventDefault();
            
            try {
                var rzp = new Razorpay(options);
                rzp.on('payment.failed', function(response) {
                    console.error('Payment failed:', response.error);
                    notify('error', response.error.description || 'Payment failed');
                });
                rzp.open();
            } catch (error) {
                console.error('Razorpay initialization error:', error);
                notify('error', 'Failed to initialize payment gateway');
            }
        });
    });
</script>
@endsection