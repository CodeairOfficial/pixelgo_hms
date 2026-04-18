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

                <div class="row mt-5">
                    <div class="col-md-6 text-center">
                        <p>_______________________</p>
                        <p class="fw-bold">Client Signature</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <p>_______________________</p>
                        <p class="fw-bold">Authorized Signatory</p>
                    </div>
                </div>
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
</script>
@endpush