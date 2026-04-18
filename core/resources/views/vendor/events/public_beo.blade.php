<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation | {{ $booking->booking_number }}</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; color: #333; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; padding-top: 40px; padding-bottom: 40px; }
        .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 12px; }
        .table-borderless th, .table-borderless td { padding: 0.3rem; }
        .print-btn-container { text-align: center; margin-bottom: 30px; }
        .text--info { color: #17a2b8; }
        .text--primary { color: #007bff; }
        
        @media print {
            body { background-color: #fff; padding-top: 0; padding-bottom: 0; }
            .card { box-shadow: none; }
            .print-btn-container { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="print-btn-container">
        <button class="btn btn-dark mr-2" onclick="window.print()">
            📄 Download / Print PDF
        </button>
        
        @if($booking->status !== 'confirmed' && $booking->status !== 'paid')
            <form action="{{ route('event.payment.initiate') }}" method="POST" class="d-inline-block">
                @csrf
                <input type="hidden" name="booking_number" value="{{ $booking->booking_number }}">
                <button type="submit" class="btn btn-success">
                    💳 Pay via Razorpay
                </button>
            </form>
        @else
            <button class="btn btn-success disabled" disabled>
                ✅ Booking Confirmed & Paid
            </button>
        @endif
    </div>

    <div class="card" id="print-area">
        <div class="card-body p-5">
            <div class="row align-items-center mb-4">
                <div class="col-sm-6">
                    <h4 class="font-weight-bold">BANQUET EVENT ORDER (BEO)</h4>
                    <p class="mb-0">Booking #: {{ $booking->booking_number }}</p>
                    <p class="mb-0">Invoice #: {{ $booking->invoice_number }}</p>
                    <p class="mb-0">Status: <span class="text-uppercase text--info font-weight-bold">{{ $booking->status }}</span></p>
                </div>
                <div class="col-sm-6 text-sm-right mt-sm-0 mt-3">
                    @if(isset($moduleSetting) && $moduleSetting->business_name)
                        <h5 class="font-weight-bold">{{ $moduleSetting->business_name }}</h5>
                    @else
                        <h5 class="font-weight-bold">{{ $booking->owner->hotelSetting->hotel_name ?? $booking->owner->business_name ?? 'Hotel / Banquet' }}</h5>
                    @endif
                    
                    @if(isset($moduleSetting) && $moduleSetting->address)
                        <p class="mb-0">{{ $moduleSetting->address }}</p>
                    @endif
                    
                    @if(isset($moduleSetting) && $moduleSetting->phone)
                        <p class="mb-0">Phone: {{ $moduleSetting->phone }}</p>
                    @endif
                    
                    @if(isset($moduleSetting) && $moduleSetting->email)
                        <p class="mb-0">Email: {{ $moduleSetting->email }}</p>
                    @endif
                    @if(isset($moduleSetting) && $moduleSetting->gst_number)
                        <p class="mb-0">GST No: {{ $moduleSetting->gst_number }}</p>
                    @endif
                </div>
            </div>
            
            <hr>

            <div class="row mb-4 mt-4">
                <div class="col-md-6">
                    <h5 class="mb-2 font-weight-bold">Client Information</h5>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Name:</th>
                            <td>{{ $booking->guest_name }}</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>{{ $booking->guest_phone }}</td>
                        </tr>
                        <tr>
                            <th>Event Name:</th>
                            <td>{{ $booking->event_name }}</td>
                        </tr>
                        <tr>
                            <th>Date:</th>
                            <td>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Time:</th>
                            <td>{{ $booking->start_time }} to {{ $booking->end_time }}</td>
                        </tr>
                        <tr>
                            <th>Expected Guests:</th>
                            <td>{{ $booking->guest_count }} Pax</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-2 font-weight-bold">Venue & Package</h5>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th width="40%">Venue:</th>
                            <td>{{ $booking->venue->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Package:</th>
                            <td>{{ $booking->package->name ?? 'Custom Package' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <h5 class="mb-2 font-weight-bold">Financial Breakdown</h5>
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Hall / Venue Rental</td>
                                <td class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->hall_price, 2) }}</td>
                            </tr>
                            @if($booking->catering_price > 0)
                            <tr>
                                <td>Catering Services</td>
                                <td class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->catering_price, 2) }}</td>
                            </tr>
                            @endif
                            @if($booking->decoration_price > 0)
                            <tr>
                                <td>Decoration & Setup</td>
                                <td class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->decoration_price, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th class="text-right">Subtotal:</th>
                                <th class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->subtotal, 2) }}</th>
                            </tr>
                            @if($booking->discount > 0)
                            <tr>
                                <td class="text-right text-danger">Discount:</td>
                                <td class="text-right text-danger">- {{ config('app.currency_symbol', '₹') }} {{ number_format($booking->discount, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="text-right">Tax (GST):</td>
                                <td class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->tax, 2) }}</td>
                            </tr>
                            <tr class="bg-light">
                                <th class="text-right" style="font-size: 18px;">Grand Total:</th>
                                <th class="text-right text-primary" style="font-size: 18px;">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->total_amount, 2) }}</th>
                            </tr>
                            
                            @if($booking->paid_amount > 0)
                            <tr>
                                <th class="text-right text-success">Amount Paid:</th>
                                <th class="text-right text-success">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->paid_amount, 2) }}</th>
                            </tr>
                            <tr class="bg-light">
                                <th class="text-right">Balance Due:</th>
                                <th class="text-right">{{ config('app.currency_symbol', '₹') }} {{ number_format($booking->total_amount - $booking->paid_amount, 2) }}</th>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-6 text-center mt-5">
                    <p>_______________________</p>
                    <p class="font-weight-bold">Client Signature</p>
                </div>
                <div class="col-md-6 text-center mt-5">
                    <p>_______________________</p>
                    <p class="font-weight-bold">Authorized Signatory</p>
                </div>
            </div>

            @if($booking->status == 'confirmed' || $booking->status == 'paid')
            <div class="text-center mt-4">
                <h3 class="text-success border border-success d-inline-block py-2 px-4 rounded" style="transform: rotate(-5deg);">PAID IN FULL</h3>
            </div>
            @endif

        </div>
    </div>
</div>

</body>
</html>
