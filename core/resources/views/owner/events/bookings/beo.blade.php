@extends('owner.layouts.app')
@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card b-radius--10" id="print-area">
            <div class="card-body p-5">
                <div class="row align-items-center mb-4">
                    <div class="col-sm-6">
                        <h4 class="fw-bold">BANQUET EVENT ORDER (BEO)</h4>
                        <p class="mb-0">Booking #: {{ $booking->booking_number }}</p>
                        <p class="mb-0">Invoice #: {{ $booking->invoice_number }}</p>
                        <p class="mb-0">Status: <span class="text-uppercase text--info">{{ $booking->status }}</span></p>
                    </div>
                    <div class="col-sm-6 text-sm-right mt-sm-0 mt-3">
                        @if(isset($moduleSetting) && $moduleSetting->business_name)
                            <h5 class="fw-bold">{{ $moduleSetting->business_name }}</h5>
                        @else
                            <h5 class="fw-bold">{{ authOwner()->hotelSetting->hotel_name ?? authOwner()->business_name ?? 'Hotel / Banquet' }}</h5>
                        @endif
                        
                        @if(isset($moduleSetting) && $moduleSetting->address)
                            <p class="mb-0">{{ $moduleSetting->address }}</p>
                        @elseif(isset(authOwner()->address) && is_object(authOwner()->address))
                            <p class="mb-0">{{ authOwner()->address->address ?? '' }} {{ authOwner()->address->city ?? '' }}</p>
                        @else
                            <p class="mb-0">{{ authOwner()->address ?? 'Address Not Provided' }}</p>
                        @endif
                        
                        @if(isset($moduleSetting) && $moduleSetting->phone)
                            <p class="mb-0">Phone: {{ $moduleSetting->phone }}</p>
                        @else
                            <p class="mb-0">Phone: {{ authOwner()->mobile ?? authOwner()->phone ?? 'N/A' }}</p>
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
                        <h5 class="mb-2">Event Information</h5>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="40%">Event Name:</th>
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
                        <h5 class="mb-2">Venue & Package</h5>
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
                        <h5 class="mb-2">Financial Breakdown</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Hall / Venue Rental</td>
                                    <td class="text-right">{{ getAmount($booking->hall_price) }}</td>
                                </tr>
                                @if($booking->catering_price > 0)
                                <tr>
                                    <td>Catering Services</td>
                                    <td class="text-right">{{ getAmount($booking->catering_price) }}</td>
                                </tr>
                                @endif
                                @if($booking->decoration_price > 0)
                                <tr>
                                    <td>Decoration & Setup</td>
                                    <td class="text-right">{{ getAmount($booking->decoration_price) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th class="text-right">Subtotal:</th>
                                    <th class="text-right">{{ getAmount($booking->subtotal) }}</th>
                                </tr>
                                @if($booking->discount > 0)
                                <tr>
                                    <td class="text-right text-danger">Discount:</td>
                                    <td class="text-right text-danger">- {{ getAmount($booking->discount) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="text-right">Tax (GST):</td>
                                    <td class="text-right">{{ getAmount($booking->tax) }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <th class="text-right" style="font-size: 18px;">Grand Total:</th>
                                    <th class="text-right text--primary" style="font-size: 18px;">{{ getAmount($booking->total_amount) }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Payment Recording Section --}}
                @php $eventDue = $booking->total_amount - $booking->paid_amount; @endphp
                <hr class="mt-5 no-print">
                <div class="row mt-4 no-print">
                    <div class="col-md-6">
                        <h5 class="mb-2">@lang('Payment Summary')</h5>
                        <table class="table table-sm table-borderless">
                            <tr><th>@lang('Total Amount'):</th><td class="text-right">{{ getAmount($booking->total_amount) }}</td></tr>
                            <tr><th>@lang('Paid Amount'):</th><td class="text-right text--success">{{ getAmount($booking->paid_amount) }}</td></tr>
                            <tr><th>@lang('Due Amount'):</th><td class="text-right text--danger">{{ getAmount($eventDue) }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        @if($eventDue > 0)
                        <h5 class="mb-2">@lang('Record Payment')</h5>
                        <form action="{{ route('owner.features.events.bookings.payment', $booking->id) }}" method="POST" id="eventPaymentForm">
                            @csrf
                            <div class="form-group mb-2">
                                <input type="number" name="amount" class="form-control form-control-sm" value="{{ $eventDue }}" min="0.01" step="0.01" required id="eventPaymentAmount">
                            </div>
                            <div class="form-group mb-2">
                                <select name="payment_method" class="form-control form-control-sm" id="eventPaymentMethod">
                                    <option value="cash">@lang('Cash')</option>
                                    <option value="upi">@lang('UPI (Dynamic QR)')</option>
                                    <option value="bank_transfer">@lang('Bank Transfer')</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn--success w-100">
                                <i class="las la-money-bill"></i> @lang('Record Payment')
                            </button>
                            <button type="button" class="btn btn-sm btn-outline--success w-100 mt-1" id="eventUpiBtn" style="display:none;">
                                <i class="las la-qrcode"></i> @lang('Show UPI QR Code')
                            </button>
                        </form>
                        @else
                        <div class="alert alert-success mt-3"><i class="las la-check-circle"></i> @lang('Fully Paid')</div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- UPI Dynamic QR Payment Modal --}}
<div class="modal fade" id="eventUpiModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg--success text-white">
        <h5 class="modal-title text-white"><i class="las la-qrcode"></i> @lang('UPI Dynamic QR Payment')</h5>
        <button type="button" class="close text-white" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body text-center p-4">
        <h4 class="mb-3 text--success" style="font-weight:600;">@lang('Amount'): ₹<span id="eventUpiAmount">0.00</span></h4>
        <p class="text-muted mb-4" style="font-size:0.9rem;">@lang('Scan the QR code below using any UPI App (GPay, PhonePe, Paytm, BHIM) to pay.')</p>
        <div class="qr-container mb-4 p-3 bg-light rounded d-inline-block shadow-sm">
          <img id="eventUpiQrImg" src="" alt="UPI QR" style="max-width:220px;height:220px;">
        </div>
        <div class="mb-3"><a id="eventUpiDeepLink" href="#" class="btn btn-outline--success btn-sm d-md-none w-100"><i class="las la-mobile"></i> @lang('Open in UPI App')</a></div>
        <div class="alert alert-info py-2" style="font-size:0.85rem;"><i class="las la-info-circle"></i> @lang('Ask guest to scan and pay, then confirm below.')</div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
        <button type="button" class="btn btn--success" id="eventUpiConfirmBtn"><i class="las la-check-circle"></i> @lang('Confirm Payment Received')</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.bookings.index') }}" class="btn btn-sm btn-outline--dark mr-2">
        <i class="las la-undo"></i>Back
    </a>
    
    <button class="btn btn-sm btn-outline--info print-btn" onclick="printBEO()">
        <i class="las la-print"></i> Print Internal BEO
    </button>
    
    <a href="{{ route('event.quotation', $booking->booking_number) }}" target="_blank" class="btn btn-sm btn--success mr-2">
        <i class="las la-share"></i> Share Public Quotation Link
    </a>
@endpush

@push('script')
<script>
    function printBEO() {
        var printContents = document.getElementById('print-area').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
    }

    (function($){
        "use strict";
        var upiVpa = @json(authOwner()->upi_id ?? 'pixelgo@upi');
        var upiName = @json(authOwner()->upi_name ?? (trim((authOwner()->firstname ?? '') . ' ' . (authOwner()->lastname ?? '')) ?: 'PixelGo HMS'));
        var bookingId = {{ $booking->id }};

        // Toggle UPI button visibility
        $('#eventPaymentMethod').on('change', function(){
            if ($(this).val() === 'upi') {
                $('#eventUpiBtn').show();
            } else {
                $('#eventUpiBtn').hide();
            }
        });

        // Show UPI QR modal
        $('#eventUpiBtn').on('click', function(){
            var amount = parseFloat($('#eventPaymentAmount').val());
            if (!amount || amount <= 0) {
                alert('Please enter a valid amount first.');
                return;
            }
            var upiString = 'upi://pay?pa=' + encodeURIComponent(upiVpa)
                + '&pn=' + encodeURIComponent(upiName)
                + '&am=' + amount.toFixed(2)
                + '&tr=EVENT' + bookingId
                + '&tn=EventBooking' + bookingId
                + '&cu=INR';
            var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(upiString);
            $('#eventUpiAmount').text(amount.toFixed(2));
            $('#eventUpiQrImg').attr('src', qrUrl);
            $('#eventUpiDeepLink').attr('href', upiString);
            $('#eventUpiModal').modal('show');
        });

        // Confirm and submit form
        $('#eventUpiConfirmBtn').on('click', function(){
            $('#eventUpiModal').modal('hide');
            $('#eventPaymentForm').submit();
        });
    })(jQuery);
</script>
@endpush

@push('style')
<style>
    @media print { .no-print { display: none !important; } }
</style>
@endpush