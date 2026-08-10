@extends('owner.layouts.app')
@section('panel')
    @php
        $totalFare         = $booking->bookedRooms->where('status', '!=', Status::ROOM_CANCELED)->sum('fare');
        $totalTaxCharge    = $booking->bookedRooms->where('status', '!=', Status::ROOM_CANCELED)->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        
        // Calculate the correct total amount excluding cancelled rooms
        $calculatedTotalAmount = $totalFare + $totalTaxCharge + $booking->service_cost + $booking->extraCharge() + $booking->cancellation_fee - $booking->total_discount - $booking->waived_off_amount;
        
        $due               = $calculatedTotalAmount - $booking->paid_amount;
    @endphp

    <div class="row gy-4">
        <div class="col-md-4 ">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <small class="fw-500"> <i class="las la-user-edit"></i> @lang('Guest Type')</small><br>
                            @if ($booking->user_id)
                                <span class="d-bock">@lang('Registered Guest')</span>
                            @else
                                <span class="d-bock">@lang('Walk In Guest')</span>
                            @endif
                        </div>

                        <div>

                            <small class="fw-500"> <i class="la la-user"></i> @lang('Name')</small><br>
                            @if ($booking->user_id && $booking->user)
                                <span class="d-block">{{ $booking->user->fullname }}</span>
                            @else
                                <span class="d-block">{{ @$booking->guest->name ?? __('N/A') }}</span>
                            @endif
                        </div>

                        <div>
                            <small class="fw-500"><i class="la la-envelope"></i> @lang('Email')</small><br>
                            @if ($booking->user_id)
                                <span class="d-block">{{ $booking->user->email }}</span>
                            @else
                                <span class="d-block">{{ @$booking->guest->email }}</span>
                            @endif
                        </div>

                        <div>
                            <small class="fw-500"><i class="la la-mobile"></i> @lang('Mobile')</small>

                            <span class="d-block">
                                @if ($booking->user_id)
                                    {{ $booking->user->mobile }}
                                @else
                                    {{ @$booking->guest->mobile }}
                                @endif
                            </span>
                        </div>

                        @php
                            $address = ($booking->user_id && $booking->user) ? $booking->user->address : @$booking->guest->address;
                        @endphp

                        <div>
                            <small class="fw-500"><i class="la la-map"></i> @lang('Address')</small> <br>
                            <span>
                                {{ $address ?? __('N/A') }}
                            </span>
                        </div>

                        @if (!$booking->user_id && $booking->guest && $booking->guest->hasIdProof())
                            <div>
                                <small class="fw-500"><i class="las la-id-card"></i> @lang('ID Proof')</small><br>
                                <div class="mt-2">
                                    @if ($booking->guest->id_proof_type)
                                        <div class="mb-2">
                                            <strong>@lang('Type'):</strong> {{ ucfirst($booking->guest->id_proof_type) }}
                                        </div>
                                    @endif
                                    @if ($booking->guest->id_proof_number)
                                        <div class="mb-2">
                                            <strong>@lang('Number'):</strong> {{ $booking->guest->id_proof_number }}
                                        </div>
                                    @endif
                                    @if ($booking->guest->id_proof_scanned_at)
                                        <div class="mb-2">
                                            <strong>@lang('Scanned At'):</strong> {{ showDateTime($booking->guest->id_proof_scanned_at, 'd M, Y h:i A') }}
                                        </div>
                                    @endif
                                    <div class="row">
                                        @if ($booking->guest->id_proof_front_image)
                                            <div class="col-6">
                                                <small class="text-muted">@lang('Front Side')</small><br>
                                                <img src="{{ $booking->guest->frontImageUrl }}" alt="ID Proof Front" class="img-thumbnail" style="max-width: 100px; max-height: 80px; cursor: pointer;" onclick="showImageModal('{{ $booking->guest->frontImageUrl }}', 'ID Proof - Front Side')">
                                            </div>
                                        @endif
                                        @if ($booking->guest->id_proof_back_image)
                                            <div class="col-6">
                                                <small class="text-muted">@lang('Back Side')</small><br>
                                                <img src="{{ $booking->guest->backImageUrl }}" alt="ID Proof Back" class="img-thumbnail" style="max-width: 100px; max-height: 80px; cursor: pointer;" onclick="showImageModal('{{ $booking->guest->backImageUrl }}', 'ID Proof - Back Side')">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booking No.')</small> <br>
                                <span>#{{ $booking->booking_number }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Room')</small> <br>
                                <span>{{ $booking->bookedRooms->count() }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Booking Type')</small> <br>
                                @if($booking->booking_type)
                                    <span class="badge badge--{{ $booking->booking_type == 'hourly' ? 'info' : ($booking->booking_type == 'monthly' ? 'warning' : 'primary') }}">
                                        {{ ucfirst($booking->booking_type) }}
                                    </span>
                                    @if($booking->booking_type == 'hourly' && $booking->duration_hours)
                                        <br><small class="text-muted">Duration: {{ $booking->duration_hours }} hours</small>
                                    @elseif($booking->booking_type == 'monthly' && $booking->duration_months)
                                        <br><small class="text-muted">Duration: {{ $booking->duration_months }} months</small>
                                    @endif
                                @else
                                    <span class="badge badge--primary">Daily</span>
                                @endif
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Charge')</small> <br>
                                <span>{{ showAmount($calculatedTotalAmount) }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Paid Amount')</small> <br>
                                <span>{{ showAmount($booking->paid_amount) }}</span>
                            </div>

                            <div>
                                @if ($due < 0)
                                    <small class="fw-500">@lang('Refundable') </small> <br>
                                    <span class="text--warning">{{ showAmount(abs($due)) }}</span>
                                @else
                                    <small class="fw-500">@lang('Receivable from User')</small><br>
                                    <span class="@if ($due > 0) text--danger @else text--success @endif"> {{ showAmount(abs($due)) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booked At')</small> <br>
                                <small> <em class="text-muted">{{ showDateTime($booking->created_at, 'd M, Y h:i A') }}</em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Check-In')</small> <br>
                                <small><em>
                                    @if ($booking->check_in_time)
                                        {{ showDateTime($booking->check_in, 'd M, Y') }} {{ $booking->check_in_time }}
                                    @else
                                        {{ showDateTime($booking->check_in, 'd M, Y') }}
                                    @endif
                                </em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Checkout')</small> <br>
                                <small><em>
                                    @if ($booking->check_out_time)
                                        {{ showDateTime($booking->check_out, 'd M, Y') }} {{ $booking->check_out_time }}
                                    @else
                                        {{ showDateTime($booking->check_out, 'd M, Y') }}
                                    @endif
                                </em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Checked-In At')</small> <br>
                                <small> <em class="text-muted">
                                        @if ($booking->checked_in_at)
                                            {{ showDateTime($booking->checked_in_at, 'd M, Y h:i A') }}
                                        @else
                                            @lang('N/A')
                                        @endif
                                    </em>
                                </small>
                            </div>
                            <div>
                                <small class="fw-500">@lang('Checked Out At')</small> <br>
                                <small> <em class="text-muted">
                                        @if ($booking->checked_out_at)
                                            {{ showDateTime($booking->checked_out_at, 'd M, Y h:i A') }}
                                        @else
                                            @lang('N/A')
                                        @endif
                                    </em>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="accordion d-flex flex-column gap-4">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="bookedRoomsHeading">
                        <button aria-controls="bookedRooms" aria-expanded="true" class="accordion-button" data-bs-target="#bookedRooms" data-bs-toggle="collapse" type="button">@lang('Booked Rooms')</button>
                    </h2>
                    <div aria-labelledby="bookedRoomsHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="bookedRooms">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center">@lang('Booked For')</th>
                                            <th>@lang('Room Type')</th>
                                            <th>@lang('Room No.')</th>
                                            <th class="text-end">@lang('Fare') / @if($booking->check_in_time) @lang('Hour') @else @lang('Night') @endif</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($booking->bookedRooms->groupBy('booked_for') as $bookedRoom)
                                            @foreach ($bookedRoom as $booked)
                                                <tr>
                                                    @if ($loop->first)
                                                        <td class="bg--date text-center" rowspan="{{ count($bookedRoom) }}">
                                                            {{ showDateTime($booked->booked_for, 'd M, Y') }}
                                                        </td>
                                                    @endif

                                                    <td class="text-center" data-label="@lang('Room Type')">
                                                        {{ __($booked->room->roomType->name) }}
                                                    </td>
                                                    <td data-label="@lang('Room No.')" style="vertical-align: top; padding-bottom: 15px;">
                                                        <div>{{ __($booked->room->room_number) }}</div>
                                                        @if ($booked->status == Status::ROOM_CANCELED)
                                                            <div class="mt-1">
                                                                <span class="badge bg-danger text-white small">@lang('Canceled')</span>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="text-end" data-label="@lang('Fare')">
                                                        {{ showAmount($booked->fare) }}
                                                    </td>

                                                </tr>
                                            @endforeach
                                        @endforeach
                                        <tr>
                                            <td class="text-end" colspan="3">
                                                <span class="fw-bold">@lang('Total Fare')</span>
                                            </td>

                                            <td class="fw-bold text-end">
                                                {{ showAmount($totalFare) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="extraServiceHeading">
                        <button aria-controls="extraServices" aria-expanded="false" class="accordion-button" data-bs-target="#extraServices" data-bs-toggle="collapse" type="button">
                            @lang('Extra Services')
                        </button>
                    </h2>
                    <div aria-labelledby="extraServiceHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="extraServices">
                        <div class="accordion-body p-0">
                            @if ($booking->usedExtraService->count())
                                <div class="table-responsive--sm">
                                    <table class="custom--table head--base table table-striped">
                                        <thead>
                                            <tr>
                                                <th>@lang('Date')</th>
                                                <th>@lang('Room No.')</th>
                                                <th>@lang('Service')</th>
                                                <th>@lang('Total')</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($booking->usedExtraService->groupBy('service_date') as $services)
                                                @foreach ($services as $service)
                                                    <tr>
                                                        @if ($loop->first)
                                                            <td class="bg--date text-center" data-label="@lang('Date')" rowspan="{{ count($services) }}">
                                                                {{ showDateTime($service->service_date, 'd M, Y') }}
                                                            </td>
                                                        @endif

                                                        <td data-label="@lang('Room No.')">
                                                            <span class="fw-bold">{{ __($service->room->room_number) }}</span>
                                                        </td>
                                                        <td data-label="@lang('Service')">
                                                            <span class="fw-bold">
                                                                {{ __($service->extraService->name) }}
                                                            </span>
                                                            <br>
                                                            {{ showAmount($service->unit_price) }} x {{ $service->qty }}
                                                        </td>
                                                        <td data-label="@lang('Total')">
                                                            <span class="fw-bold text-end">
                                                                {{ showAmount($service->total_amount) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach

                                            <tr>
                                                <td class="text-end" colspan="3">
                                                    <span class="fw-bold">@lang('Total')</span>
                                                </td>
                                                <td class="fw-bold text-end">
                                                    {{ showAmount($booking->service_cost) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center">
                                    <h6 class="p-3">@lang('No extra service used')</h6>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @php
                    $receivedPayments = $booking->payments->where('type', 'BOOKING_PAYMENT_RECEIVED');
                    $returnedPayments = $booking->payments->where('type', 'BOOKING_PAYMENT_RETURNED');
                @endphp

                <div class="accordion-item">
                    <h2 class="accordion-header" id="paymentReceived">
                        <button aria-controls="paymentsReceived" aria-expanded="false" class="accordion-button" data-bs-target="#paymentsReceived" data-bs-toggle="collapse" type="button">
                            @lang('Payments Recevied')
                        </button>
                    </h2>
                    <div aria-labelledby="paymentReceived" class="accordion-collapse collapse show" data-bs-parent="#s" id="paymentsReceived">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table head--base table table-striped">
                                    <thead>
                                        <tr>
                                            <th>@lang('Time')</th>
                                            <th>@lang('Payment Type')</th>
                                            <th>@lang('Amount')</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($receivedPayments as $payment)
                                            <tr>
                                                <td class="text-start">{{ __(showDateTime($payment->created_at, 'd M, Y H:i A')) }}</td>
                                                <td>{{ __($payment->payment_system) }}</td>
                                                <td>{{ showAmount($payment->amount) }}</td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <td class="text-end fw-bold" colspan="2">
                                                @lang('Total')
                                            </td>
                                            <td class="fw-bold">
                                                {{ showAmount($receivedPayments->sum('amount')) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="paymentReturned">
                        <button aria-controls="paymentsReturned" aria-expanded="false" class="accordion-button" data-bs-target="#paymentsReturned" data-bs-toggle="collapse" type="button">
                            @lang('Payments Returned')
                        </button>
                    </h2>
                    <div aria-labelledby="paymentReturned" class="accordion-collapse collapse show" data-bs-parent="#s" id="paymentsReturned">
                        <div class="accordion-body p-0">
                            <table class="custom--table head--base table table-striped">
                                <thead>
                                    <tr>
                                        <th>@lang('Time')</th>
                                        <th>@lang('Payment Type')</th>
                                        <th>@lang('Amount')</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($returnedPayments as $payment)
                                        <tr>
                                            <td class="text-start">{{ __(showDateTime($payment->created_at, 'd M, Y H:i A')) }}</td>
                                            <td>
                                                @lang('Cash Payment')
                                            </td>
                                            <td>{{ showAmount($payment->amount) }}</td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <td class="text-end" colspan="2">
                                            <span class="fw-bold">@lang('Total')</span>
                                        </td>
                                        <td class="fw-bold">
                                            {{ showAmount($returnedPayments->sum('amount')) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if($booking->grace_period_minutes || $booking->late_checkout_type || $booking->waived_off_amount)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="gracePeriodHeading">
                        <button aria-controls="gracePeriodBody" aria-expanded="false" class="accordion-button" data-bs-target="#gracePeriodBody" data-bs-toggle="collapse" type="button">
                            @lang('Grace Period & Waiver Details')
                        </button>
                    </h2>
                    <div aria-labelledby="gracePeriodHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="gracePeriodBody">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush">
                                @if($booking->grace_period_minutes)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span><i class="las la-clock text-info"></i> @lang('Grace Period Applied')</span>
                                        <span class="badge badge--info">{{ $booking->grace_period_minutes }} @lang('minutes')</span>
                                    </li>
                                @endif
                                
                                @if($booking->late_checkout_type)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span><i class="las la-clock text-warning"></i> @lang('Late Checkout Type')</span>
                                        <span class="badge badge--{{ $booking->late_checkout_type == 'hourly' ? 'warning' : 'danger' }}">{{ ucfirst($booking->late_checkout_type) }}</span>
                                    </li>
                                @endif
                                
                                @if($booking->waived_off_amount > 0)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span><i class="las la-gift text-success"></i> @lang('Waived Off Amount')</span>
                                        <span class="text-success fw-bold">-{{ showAmount($booking->waived_off_amount) }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <div class="accordion-item">
                    <h2 class="accordion-header" id="summaryHeading">
                        <button aria-controls="summaryBody" aria-expanded="false" class="accordion-button" data-bs-target="#summaryBody" data-bs-toggle="collapse" type="button">
                            @lang('Payment Info')
                        </button>
                    </h2>
                    <div aria-labelledby="summaryHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="summaryBody">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush">

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Total Fare')</span>
                                    <span>{{ showAmount($totalFare) }}</span>
                                </li>
                                @if ($booking->total_discount > 0)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span>@lang('Discount')</span>
                                        <span> -{{ showAmount($booking->total_discount) }}</span>
                                    </li>

                                    <li class="d-flex justify-content-between list-group-item align-items-start fw-bold">
                                        <span>@lang('Subtotal')</span>
                                        <span> ={{ showAmount($totalFare - $booking->total_discount) }}</span>
                                    </li>
                                @endif
                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>{{ __(hotelSetting('tax_name')) }} @lang('Charge') <small>({{ getAmount($booking->taxPercentage()) }}%)</small></span>
                                    <span>{{ showAmount($totalTaxCharge) }}</span>
                                </li>

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Canceled Fare')</span>
                                    <span> -{{ showAmount($canceledFare) }}</span>
                                </li>

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Canceled') {{ __(hotelSetting('tax_name')) }} @lang('Charge')</span>
                                    <span> -{{ showAmount($canceledTaxCharge) }}</span>
                                </li>

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Extra Service Charge')</span>
                                    <span>{{ showAmount($booking->service_cost) }}</span>
                                </li>

                                @if ($booking->extraCharge() > 0)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span>@lang('Other Charges')</span>
                                        <span>{{ showAmount($booking->extraCharge()) }}</span>
                                    </li>
                                @endif

                                @if ($booking->cancellation_fee > 0)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span>@lang('Cancellation Fee')</span>
                                        <span>{{ showAmount($booking->cancellation_fee) }}</span>
                                    </li>
                                @endif

                                @if ($booking->waived_off_amount > 0)
                                    <li class="d-flex justify-content-between list-group-item align-items-start">
                                        <span>@lang('Waived Off Amount')</span>
                                        <span class="text-success"> -{{ showAmount($booking->waived_off_amount) }}</span>
                                    </li>
                                @endif

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span class="fw-bold">@lang('Total Amount')</span>
                                    <span class="fw-bold"> = {{ showAmount($calculatedTotalAmount) }}</span>
                                </li>

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Payment Received')</span>
                                    <span>{{ showAmount($receivedPayments->sum('amount')) }}</span>
                                </li>

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    <span>@lang('Refunded')</span>
                                    <span>{{ showAmount($returnedPayments->sum('amount')) }}</span>
                                </li>

                                @php $due = $booking->due_amount; @endphp

                                <li class="d-flex justify-content-between list-group-item align-items-start">
                                    @if ($due < 0)
                                        <span class="text--warning fw-bold">@lang('Refundable') </span>
                                        <span class="text--warning fw-bold">{{ showAmount(abs($due)) }}</span>
                                    @else
                                        <span class="@if ($due > 0) text--danger @else text--success @endif fw-bold">@lang('Receivable from User')</span>
                                        <span class="@if ($due > 0) text--danger @else text--success @endif fw-bold"> {{ showAmount(abs($due)) }}</span>
                                    @endif
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('owner.booking.partials.modals')
    @endsection

    @can(['owner.booking.details', 'owner.booking.booked.rooms', 'owner.booking.service.details', 'owner.booking.payment', 'owner.booking.key.handover', 'owner.booking.merge', 'owner.booking.cancel', 'owner.booking.extra.charge', 'owner.booking.checkout', 'owner.booking.invoice', 'owner.booking.all'])

        @push('breadcrumb-plugins')
            <div class="d-flex align-items-center gap-2">
                <div class="booking-status-badge">
                    @php
                        echo $booking->status_badge;
                    @endphp
                </div>
                
                @can('owner.booking.all')
                    <a class="btn btn-sm btn--primary" href="{{ route('owner.booking.all') }}">
                        <i class="la la-list"></i>@lang('All Bookings')
                    </a>
                @endcan

                @can(['owner.booking.booked.rooms', 'owner.booking.service.details', 'owner.booking.payment', 'owner.booking.key.handover', 'owner.booking.merge', 'owner.booking.cancel', 'owner.booking.checkout', 'owner.booking.invoice'])
                <button aria-expanded="false" class="btn btn-sm btn--info dropdown-toggle" data-bs-toggle="dropdown" type="button">
                    <i class="la la-ellipsis-v"></i>@lang('More')
                </button>

                <div class="dropdown-menu">
                    @can('owner.booking.booked.rooms')
                        <a class="dropdown-item" href="{{ route('owner.booking.booked.rooms', $booking->id) }}">
                            <i class="las la-desktop"></i> @lang('Booked Rooms')
                        </a>
                    @endcan

                    @can('owner.booking.service.details')
                        <a class="dropdown-item" href="{{ route('owner.booking.service.details', $booking->id) }}">
                            <i class="las la-server"></i> @lang('Extra Services')
                        </a>
                    @endcan

                    @can('owner.booking.payment')
                        <a class="dropdown-item" href="{{ route('owner.booking.payment', $booking->id) }}">
                            <i class="la la-money-bill"></i> @lang('Payment')
                        </a>
                    @endcan

                    @if ($booking->status == Status::BOOKING_ACTIVE)
                        @can('owner.booking.key.handover')
                            @if (now()->format('Y-m-d') >= $booking->check_in && now()->format('Y-m-d') < $booking->check_out && $booking->key_status == Status::DISABLE)
                                <a class="dropdown-item handoverKeyBtn" data-booked_rooms="{{ $booking->activeBookedRooms->unique('room_id') }}" data-id="{{ $booking->id }}" href="javascript:void(0)">
                                    <i class="las la-key"></i> @lang('Handover Keys')
                                </a>
                            @endif
                        @endcan
                        @can('owner.booking.checkout')
                            @if ($booking->key_status == Status::ENABLE)
                                <a class="dropdown-item" href="{{ route('owner.booking.checkout', $booking->id) }}">
                                    <i class="la la-sign-out"></i> @lang('Check Out')
                                </a>
                            @endif
                        @endcan

                        @can('owner.booking.merge')
                            <a class="dropdown-item mergeBookingBtn" data-booking_number="{{ $booking->booking_number }}" data-id="{{ $booking->id }}" href="javascript:void(0)">
                                <i class="las la-object-group"></i> @lang('Merge Booking')
                            </a>
                        @endcan

                        @can('owner.booking.cancel')
                            <a class="dropdown-item" href="{{ route('owner.booking.cancel', $booking->id) }}">
                                <i class="las la-times-circle"></i> @lang('Cancel Booking')
                            </a>
                        @endcan

                        <a class="dropdown-item applyWaiverBtn" data-id="{{ $booking->id }}" href="javascript:void(0)">
                            <i class="las la-gift"></i> @lang('Apply Waiver')
                        </a>


                    @elseif ($booking->status == Status::BOOKING_CHECKOUT)
                        @php
                            $hotelSetting = authOwner()->hotelSetting;
                            $roomExtensionLimit = $hotelSetting->room_extension_time_limit ?? 3;
                            $checkoutTime = \Carbon\Carbon::parse($booking->check_out);
                            $currentTime = \Carbon\Carbon::now();
                            $hoursAfterCheckout = $currentTime->diffInHours($checkoutTime, false);
                            $extensionAllowed = $hoursAfterCheckout <= $roomExtensionLimit;
                        @endphp
                        @if($extensionAllowed)
                            <a class="dropdown-item" href="{{ route('owner.booking.extend', $booking->id) }}">
                                <i class="las la-plus-circle"></i> @lang('Extend Room')
                            </a>
                        @else
                            <span class="dropdown-item text-muted" title="@lang('Extension not allowed after') {{ $roomExtensionLimit }} @lang('hours from checkout')">
                                <i class="las la-times-circle"></i> @lang('Extension Expired')
                            </span>
                        @endif
                    @endif

                    @can('owner.booking.invoice')
                        <a class="dropdown-item" href="{{ route('owner.booking.invoice', $booking->id) }}" target="_blank"><i class="las la-print"></i> @lang('Print Invoice')</a>
                    @endcan
                </div>
                @endcan
            </div>
        @endpush
    @endcan

    @push('style')
        <style>
            .booking-status-badge .badge {
                font-size: 0.875rem !important;
                font-weight: 500;
                padding: 0.5rem 1rem;
                border-radius: 0.375rem;
            }

            .table-striped>tbody>tr:nth-of-type(odd)>* {
                --bs-table-accent-bg: rgb(255 255 255 / 37%);
            }

            .custom--table thead th {
                background-color: #d9d9d9;
            }

            .custom--table th,
            .custom--table td {
                border: 1px solid #e8e8e8;
            }

            .custom--table {
                border: 1px solid #e8e8e8;
                border-collapse: collapse;
            }

            .custom--table tbody td:first-child {
                text-align: center;
            }

            .custom--table tbody td,
            .custom--table thead th {
                color: #5b6e88 !important;
            }

            @media (min-width: 768px) {
                .custom--table tbody td {
                    padding: 0.5rem 1rem !important;
                }

                .custom--table thead th {
                    padding: 1rem !important;
                }
            }

            .accordion-button:focus {
                box-shadow: none;
            }

            .accordion-button:not(.collapsed) {
                color: #fff;
                background-color: #071251;
                font-weight: bold;
            }

            .list-group-item:nth-of-type(odd) {
                background-color: #f9f9f9f2;
            }

            .accordion-button:not(.collapsed)::after {
                filter: brightness(0) invert(1);
            }

            table thead th:first-child {
                border-radius: 0;
            }

            .accordion-item:first-of-type .accordion-button {
                border-radius: unset;
            }

            .accordion-item:has(table) {
                border: 0;
            }
        </style>
    @endpush

    @push('script')
        <script>
            function showImageModal(imageSrc, title) {
                // Create modal HTML
                const modalHtml = `
                    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="imageModalLabel">${title}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="${imageSrc}" alt="${title}" class="img-fluid" style="max-height: 70vh;">
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Remove existing modal if any
                const existingModal = document.getElementById('imageModal');
                if (existingModal) {
                    existingModal.remove();
                }
                
                // Add modal to body
                document.body.insertAdjacentHTML('beforeend', modalHtml);
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
                
                // Clean up modal after it's hidden
                document.getElementById('imageModal').addEventListener('hidden.bs.modal', function () {
                    this.remove();
                });
            }
        </script>
    @endpush
