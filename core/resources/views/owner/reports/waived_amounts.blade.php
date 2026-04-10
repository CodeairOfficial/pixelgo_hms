@extends('owner.layouts.app')
@section('panel')
    {{-- Insights Cards --}}
    <div class="row mb-4">
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--primary">
                <div class="widget-two__icon">
                    <i class="las la-hand-holding-usd"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $insights['total_waivers'] }}</h3>
                    <p class="text-white">@lang('Total Waivers')</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--success">
                <div class="widget-two__icon">
                    <i class="las la-dollar-sign"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ showAmount($insights['total_waived_amount']) }}</h3>
                    <p class="text-white">@lang('Total Waived Amount')</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--info">
                <div class="widget-two__icon">
                    <i class="las la-calculator"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ showAmount($insights['avg_waiver_amount']) }}</h3>
                    <p class="text-white">@lang('Average Waiver')</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-end align-items-center flex-wrap gap-2">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn--primary action-btn" data-action="print">
                            <i class="las la-print"></i> @lang('Print')
                        </button>
                        <button class="btn btn-sm btn--info action-btn" data-action="pdf">
                            <i class="las la-file-pdf"></i> @lang('PDF')
                        </button>
                        <button class="btn btn-sm btn--success action-btn" data-action="excel">
                            <i class="las la-file-excel"></i> @lang('Excel')
                        </button>
                        <button class="btn btn-sm btn--warning action-btn" data-action="csv">
                            <i class="las la-file-csv"></i> @lang('CSV')
                        </button>
                        <button class="btn btn-sm btn--dark action-btn" data-action="email">
                            <i class="las la-envelope"></i> @lang('Email')
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two" id="reportTable">
                            <thead>
                                <tr>
                                    <th>@lang('S.N.')</th>
                                    <th>@lang('Booking Number')</th>
                                    <th>@lang('Guest')</th>
                                    <th>@lang('Room Type')</th>
                                    <th>@lang('Waived Amount')</th>
                                    <th>@lang('Applied By')</th>
                                    <th>@lang('Date Applied')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    @php
                                        $waiverAction = $booking->actionHistory->where('remark', 'Waiver Applied')->first();
                                    @endphp
                                    <tr>
                                        <td>{{ $bookings->firstItem() + $loop->index }}</td>
                                        <td>
                                            <span class="fw-bold">{{ $booking->booking_number }}</span>
                                        </td>
                                        <td>
                                            @if ($booking->user_id)
                                                <span class="small">{{ $booking->user->fullname }}</span>
                                                <br>
                                                <span class="small">{{ $booking->user->email }}</span>
                                            @else
                                                <span class="small">{{ $booking->guest->name }}</span>
                                                <br>
                                                <span class="small">{{ $booking->guest->email }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $roomTypes = $booking->bookedRooms->groupBy('room_type_id');
                                            @endphp
                                            @foreach ($roomTypes as $roomTypeId => $rooms)
                                                <span class="fw-bold">{{ $rooms->first()->roomType->name }}</span>
                                                @if($rooms->count() > 1)
                                                    <span class="text-muted">({{ $rooms->count() }})</span>
                                                @endif
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">{{ showAmount($booking->waived_off_amount) }}</span>
                                        </td>
                                        <td>
                                            @if($waiverAction && $waiverAction->actionBy)
                                        <span class="small">{{ $waiverAction->actionBy->fullname }}</span>
                                    @else
                                        <span class="text-muted">@lang('N/A')</span>
                                    @endif
                                        </td>
                                        <td>
                                            @if($waiverAction)
                                                {{ showDateTime($waiverAction->created_at, 'd M Y') }}
                                                <br>
                                                <span class="text-muted">{{ showDateTime($waiverAction->created_at, 'h:i A') }}</span>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('owner.booking.details', $booking->id) }}" class="btn btn-sm btn-outline--primary">
                                                <i class="las la-desktop"></i> @lang('Details')
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($bookings->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($bookings) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Filter Modal --}}
    <div id="filterModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Filter Waived Amounts')</h5>
                    <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <form action="" method="GET">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Guest')</label>
                            <input type="text" name="guest" value="{{ request()->guest }}" class="form-control" placeholder="@lang('Guest name or email')">
                        </div>
                        <div class="form-group">
                            <label>@lang('Staff Member')</label>
                            <select name="staff_id" class="form-control">
                                <option value="">@lang('All Staff')</option>
                                @foreach($staff as $staffMember)
                                    <option value="{{ $staffMember->id }}" @if(request()->staff_id == $staffMember->id) selected @endif>{{ $staffMember->fullname }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('Date Range')</label>
                            <input name="date" type="text" data-range="true" data-multiple-dates-separator=" - " data-language="en" class="datepicker-here form-control" data-position='bottom right' placeholder="@lang('Start Date - End Date')" autocomplete="off" value="{{ request()->date }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Filter')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search by booking number" />
    <button type="button" class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#filterModal">
        <i class="las la-filter"></i> @lang('Filter')
    </button>
@endpush

@push('script-lib')
    <script src="{{ asset('assets/owner/js/vendor/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/vendor/datepicker.en.js') }}"></script>
@endpush

@push('style')
<style>
    @media (max-width: 767px) {
        .card-header .d-flex {
            width: 100%;
            justify-content: center;
        }
        .action-btn {
            flex: 1 1 calc(33.333% - 0.5rem);
            margin-bottom: 0.25rem;
        }
    }
</style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            if (!$('.datepicker-here').val()) {
                $('.datepicker-here').datepicker();
            }

            $('.action-btn').on('click', function() {
                var action = $(this).data('action');
                if (action === 'print') {
                    window.print();
                } else {
                    notify('info', action.toUpperCase() + ' export feature will be available once data is populated.');
                }
            });
        })(jQuery);
    </script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/owner/css/vendor/datepicker.min.css') }}">
@endpush