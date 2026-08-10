@extends('owner.layouts.app')
@section('panel')
    @php $due = $booking->due_amount @endphp

    <div class="row gy-4">
        <div class="col-xxl-6 col-lg-12 col-md-6">
            <div class="row gy-4">
                <div class="col-12">
                    @include('owner.booking.partials.guest_info')
                </div>
                <div class="col-12">
                    @include('owner.booking.partials.billing_info')
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-lg-12 col-md-6">
            <div class="row gy-4">
                <div class="col-12">
                    @include('owner.booking.partials.payment_summary')
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @if ($due < 0)
                                <h5 class="card-title">@lang('Refund Amount')</h5>
                                <h5 class="text--danger text-center">@lang('Refundable Amount'): {{ showAmount(abs($due)) }}</h5>
                            @else
                                <h5 class="card-title"> @lang('Receive Payment')</h5>
                                <h5 class="text-center text--success"> @lang('Receivable Amount'): {{ showAmount(abs($due)) }}</h5>
                            @endif

                            <form action="{{ route('owner.booking.payment', $booking->id) }}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label>@lang('Enter Amount')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="amount" required step="any" type="number">
                                        <span class="input-group-text">{{ __(gs()->cur_text) }}</span>
                                    </div>
                                </div>
                                @can('owner.booking.payment')
                                    <button @disabled(abs($due) == 0) class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                                    @if($due > 0)
                                        <button type="button" class="btn btn--success w-100 h-45 mt-2" id="upiPayBtn"><i class="las la-qrcode"></i> @lang('Pay via UPI QR')</button>
                                    @endif
                                @endcan
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Waiver and Loyalty Management Section -->
        <div class="col-12">
            <div class="row gy-4">
                <!-- Waived Amounts Section -->
                @can('owner.booking.waiver.apply')
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">@lang('Apply Waiver')</h5>
                                @if($booking->waived_off_amount > 0)
                                    <div class="alert alert-info">
                                        <i class="las la-info-circle me-2"></i>
                                        <span class="d-inline-block">
                                            @lang('Current Waiver Applied'): <strong>{{ showAmount($booking->waived_off_amount) }}</strong>
                                        </span>
                                    </div>
                                @endif
                                
                                <form action="{{ route('owner.booking.waiver.apply', $booking->id) }}" method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label>@lang('Waiver Amount')</label>
                                        <div class="input-group">
                                            @php $receivableAmount = $booking->total_amount - $booking->paid_amount @endphp
                                            <input class="form-control" min="0" max="{{ $receivableAmount }}" name="waiver_amount" step="any" type="number" value="{{ $booking->waived_off_amount }}">
                                            <span class="input-group-text">{{ __(gs()->cur_text) }}</span>
                                        </div>
                                        <small class="text-muted">@lang('Maximum'): {{ showAmount($receivableAmount) }}</small>
                                    </div>
                                    <div class="form-group">
                                        <label>@lang('Waiver Reason')</label>
                                        <textarea class="form-control" name="waiver_reason" rows="3" placeholder="@lang('Enter reason for waiver (optional)')"></textarea>
                                    </div>
                                    <button class="btn btn--warning w-100 h-45" type="submit">
                                        <i class="las la-percentage"></i> @lang('Apply Waiver')
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endcan

                <!-- Loyalty Tracking Section -->
                @can('owner.booking.loyalty.track')
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">@lang('Loyalty Tracking')</h5>
                                
                                @php
                                    $guestBookings = \App\Models\Booking::where('user_id', $booking->user_id)
                                        ->where('status', \App\Constants\Status::BOOKING_CHECKOUT)
                                        ->count();
                                    $totalSpent = \App\Models\Booking::where('user_id', $booking->user_id)
                                        ->where('status', \App\Constants\Status::BOOKING_CHECKOUT)
                                        ->sum('paid_amount');
                                    $totalWaivers = \App\Models\Booking::where('user_id', $booking->user_id)
                                        ->sum('waived_off_amount');
                                @endphp
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-sm-4">
                                        <div class="loyalty-stat">
                                            <h6 class="text-primary mb-1">@lang('Total Bookings')</h6>
                                            <h5 class="text-primary mb-1">{{ $guestBookings + 1 }}</h5>
                                            <small class="text-muted">@lang('Including current')</small>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="loyalty-stat">
                                            <h6 class="text-success mb-1">@lang('Total Spent')</h6>
                                            <h5 class="text-success mb-1">{{ showAmount($totalSpent) }}</h5>
                                            <small class="text-muted">@lang('Completed bookings')</small>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="loyalty-stat">
                                            <h6 class="text-warning mb-1">@lang('Total Waivers')</h6>
                                            <h5 class="text-warning mb-1">{{ showAmount($totalWaivers) }}</h5>
                                            <small class="text-muted">@lang('Lifetime waivers')</small>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($guestBookings >= 3)
                                    <div class="alert alert-success d-flex align-items-center">
                                        <i class="las la-star me-2 flex-shrink-0"></i>
                                        <div class="flex-grow-1">
                                            <strong>@lang('Loyal Customer!')</strong><br>
                                            <small>@lang('This guest has') {{ $guestBookings }} @lang('completed bookings. Consider offering a loyalty discount.')</small>
                                        </div>
                                    </div>
                                @elseif($guestBookings >= 1)
                                    <div class="alert alert-info d-flex align-items-center">
                                        <i class="las la-user-check me-2 flex-shrink-0"></i>
                                        <div class="flex-grow-1">
                                            <strong>@lang('Returning Customer!')</strong><br>
                                            <small>@lang('This guest has') {{ $guestBookings }} @lang('previous booking(s).')</small>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-light d-flex align-items-center">
                                        <i class="las la-user-plus me-2 flex-shrink-0"></i>
                                        <div class="flex-grow-1">
                                            <strong>@lang('New Customer!')</strong><br>
                                            <small>@lang('This is the guest\'s first booking.')</small>
                                        </div>
                                    </div>
                                @endif
                                
                                <form action="{{ route('owner.booking.loyalty.note', $booking->id) }}" method="post" class="mt-3">
                                    @csrf
                                    <div class="form-group">
                                        <label>@lang('Loyalty Notes')</label>
                                        <textarea class="form-control" name="loyalty_notes" rows="2" placeholder="@lang('Add notes about this guest\'s loyalty status or special considerations')">{{ $booking->loyalty_notes ?? '' }}</textarea>
                                    </div>
                                    <button class="btn btn--info w-100 h-45" type="submit">
                                        <i class="las la-save"></i> @lang('Save Loyalty Notes')
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>

        </div>

        @can('owner.booking.extra.charge')
            <div class="modal fade" id="extraChargeModal" role="dialog" tabindex="-1">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"></h5>
                            <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                                <i class="las la-times"></i>
                            </button>
                        </div>
                        <form action="" method="post">
                            @csrf
                            <input name="type" type="hidden">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>@lang('Amount')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="amount" required step="any" type="number">
                                        <span class="input-group-text">{{ __(gs()->cur_text) }}</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>@lang('Reason')</label>
                                    <textarea class="form-control" name="reason" required rows="4"></textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn--primary h-45 w-100" type="submit">@lang('Submit')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endcan

        {{-- UPI Dynamic QR Payment Modal --}}
        <div class="modal fade" id="upiPaymentModal" tabindex="-1" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg--success text-white">
                        <h5 class="modal-title text-white"><i class="las la-qrcode"></i> @lang('UPI Dynamic QR Payment')</h5>
                        <button type="button" class="close text-white" data-bs-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body text-center p-4">
                        <h4 class="mb-3 text--success" style="font-weight:600;">@lang('Amount'): {{ gs()->cur_sym }}<span id="upiModalAmount">0.00</span></h4>
                        <p class="text-muted mb-4" style="font-size:0.9rem;">@lang('Scan the QR code below using any UPI App (GPay, PhonePe, Paytm, BHIM) to pay.')</p>
                        <div class="qr-container mb-4 p-3 bg-light rounded d-inline-block shadow-sm">
                            <img id="upiModalQrImg" src="" alt="UPI QR" style="max-width:220px;height:220px;">
                        </div>
                        <div class="mb-3"><a id="upiModalDeepLink" href="#" class="btn btn-outline--success btn-sm d-md-none w-100 mb-2"><i class="las la-mobile"></i> @lang('Open in UPI App')</a></div>
                        <div class="alert alert-info py-2" style="font-size:0.85rem;"><i class="las la-info-circle"></i> @lang('Ask guest to scan and pay, then confirm below.')</div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="button" class="btn btn--success" id="upiModalConfirmBtn"><i class="las la-check-circle"></i> @lang('Confirm Payment Received')</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('breadcrumb-plugins')
        @can('owner.booking.extra.charge.add')
            <button class="btn btn--success extraChargeBtn" data-id="{{ $booking->id }}" data-type="add">
                <i class="las la-plus-circle"></i>@lang('Add Extra Charge')
            </button>
        @endcan

        @can('owner.booking.extra.charge.subtract')
            <button class="btn btn--danger extraChargeBtn" data-id="{{ $booking->id }}" data-type="subtract"><i class="las la-minus-circle"></i>@lang('Subtract Extra Charge')</button>
        @endcan
    @endpush

    @push('script')
        <script>
            (function($) {
                "use strict";
                $('.extraChargeBtn').on('click', function() {
                    let data = $(this).data();
                    let modal = $('#extraChargeModal');
                    modal.find('.modal-title').text($(this).text());
                    if (data.type == 'add') {
                        modal.find('form').attr('action', `{{ route('owner.booking.extra.charge.add', '') }}/${data.id}`);
                        modal.find('[name=type]').val('add');
                    } else {
                        modal.find('form').attr('action', `{{ route('owner.booking.extra.charge.subtract', '') }}/${data.id}`);
                        modal.find('[name=type]').val('subtract');
                    }
                    modal.modal('show');
                });

                // UPI Dynamic QR Payment
                var upiVpa = @json(authOwner()->upi_id ?? 'pixelgo@upi');
                var upiName = @json(authOwner()->upi_name ?? authOwner()->name);
                var bookingId = {{ $booking->id }};

                $('#upiPayBtn').on('click', function() {
                    var amountInput = $('form [name="amount"]').first();
                    var amount = parseFloat(amountInput.val());
                    if (!amount || amount <= 0) {
                        notify('error', 'Please enter a valid amount first.');
                        return;
                    }
                    var upiString = 'upi://pay?pa=' + encodeURIComponent(upiVpa)
                        + '&pn=' + encodeURIComponent(upiName)
                        + '&am=' + amount.toFixed(2)
                        + '&tr=HOTEL' + bookingId
                        + '&tn=HotelBooking' + bookingId
                        + '&cu=INR';
                    var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(upiString);
                    $('#upiModalAmount').text(amount.toFixed(2));
                    $('#upiModalQrImg').attr('src', qrUrl);
                    $('#upiModalDeepLink').attr('href', upiString);
                    $('#upiPaymentModal').modal('show');
                });

                $('#upiModalConfirmBtn').on('click', function() {
                    $('#upiPaymentModal').modal('hide');
                    $('form [name="amount"]').first().closest('form').submit();
                });
            })(jQuery);
        </script>
    @endpush

    @push('style')
        <style>
            .list .list-item {
                border: 1px solid #f1f1f1;
                border-bottom: 0;
                display: flex;
                justify-content: space-between;
                padding: 0.6rem;
            }

            .list .list-item span:first-child {
                font-weight: 500;
                border-radius: 7px 7px 0 0;
            }

            .list .list-item:first-child {
                border-radius: 7px 7px 0 0;
            }

            .list .list-item:last-child {
                border-bottom: 1px solid #f1f1f1;
                border-radius: 0 0 7px 7px;
            }

            .loyalty-stat {
                text-align: center;
                padding: 1rem;
                border-radius: 8px;
                background: #f8f9fa;
                margin-bottom: 1rem;
            }

            .loyalty-stat h6 {
                margin-bottom: 0.5rem;
                font-weight: 600;
            }

            .loyalty-stat h4 {
                margin-bottom: 0.25rem;
                font-weight: bold;
            }

            .loyalty-stat small {
                font-size: 0.75rem;
            }
        </style>
    @endpush
