@extends('owner.layouts.app')
@section('panel')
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
                                    <th>@lang('Guest')</th>
                                    <th>@lang('Total Bookings')</th>
                                    <th>@lang('Total Waived Amount')</th>
                                    <th>@lang('Last Booking')</th>
                                    <th>@lang('Loyalty Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loyalGuests as $guest)
                                    <tr>
                                        <td>{{ $loyalGuests->firstItem() + $loop->index }}</td>
                                        <td>
                                            @if ($guest->user_id)
                                                <span class="fw-bold">{{ $guest->user->fullname }}</span>
                                                <br>
                                                <span class="small text-muted">{{ $guest->user->email }}</span>
                                            @else
                                                <span class="fw-bold">{{ $guest->guest->name }}</span>
                                                <br>
                                                <span class="small text-muted">{{ $guest->guest->email }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $guest->booking_count }}</span>
                                            <span class="small text-muted">@lang('bookings')</span>
                                        </td>
                                        <td>
                                            @if($guest->total_waived > 0)
                                                <span class="fw-bold text-success">{{ showAmount($guest->total_waived) }}</span>
                                            @else
                                                <span class="text-muted">{{ showAmount(0) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ showDateTime($guest->last_booking, 'd M Y') }}
                                            <br>
                                            <span class="text-muted">{{ showDateTime($guest->last_booking, 'h:i A') }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $loyaltyLevel = 'Regular';
                                                $badgeClass = 'badge--secondary';
                                                
                                                if ($guest->booking_count >= 10) {
                                                    $loyaltyLevel = 'VIP';
                                                    $badgeClass = 'badge--success';
                                                } elseif ($guest->booking_count >= 5) {
                                                    $loyaltyLevel = 'Premium';
                                                    $badgeClass = 'badge--warning';
                                                } elseif ($guest->total_waived > 0) {
                                                    $loyaltyLevel = 'Valued';
                                                    $badgeClass = 'badge--info';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $loyaltyLevel }}</span>
                                            @if($guest->total_waived > 0)
                                                <br>
                                                <small class="text-success">@lang('Waiver Recipient')</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($guest->user_id)
                                                <a href="{{ route('owner.users.detail', $guest->user_id) }}" class="btn btn-sm btn-outline--primary">
                                                    <i class="las la-user"></i> @lang('View Profile')
                                                </a>
                                            @else
                                                <span class="text-muted small">@lang('Guest User')</span>
                                            @endif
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
                @if ($loyalGuests->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($loyalGuests) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Loyalty Insights --}}
    <div class="row mt-4">
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--info">
                <div class="widget-two__icon">
                    <i class="las la-users"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $insights['total_loyal_guests'] }}</h3>
                    <p class="text-white">@lang('Loyal Guests')</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--success">
                <div class="widget-two__icon">
                    <i class="las la-calendar-check"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $insights['total_repeat_bookings'] }}</h3>
                    <p class="text-white">@lang('Total Repeat Bookings')</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--warning">
                <div class="widget-two__icon">
                    <i class="las la-hand-holding-usd"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ showAmount($insights['total_loyalty_waivers']) }}</h3>
                    <p class="text-white">@lang('Total Loyalty Waivers')</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Search by guest name or email" />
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