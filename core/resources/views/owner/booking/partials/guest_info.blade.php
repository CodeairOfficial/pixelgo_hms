<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">@lang('Guest Info')</h5>
            @if ($booking->guest)
                <a href="{{ route('owner.kyc.show', $booking->guest->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="las la-eye"></i> @lang('View KYC')
                </a>
            @endif
        </div>
        <div class="list">
            <div class="list-item">
                <span>@lang('Name')</span>
                <span>
                    @if ($booking->user_id)
                        {{ __($booking->user->fullname) }}
                    @else
                        {{ $booking->guest->name }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Email')</span>
                <span>
                    @if ($booking->user_id)
                        {{ $booking->user->email }}
                    @else
                        {{ $booking->guest->email }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Phone')</span>
                <span>
                    @if ($booking->user_id)
                        +{{ $booking->user->mobile }}
                    @else
                        +{{ $booking->guest->mobile }}
                    @endif
                </span>
            </div>
            <div class="list-item">
                <span>@lang('Address')</span>
                <span>
                    @if ($booking->user_id)
                        {{ $booking->user->address->address ?? 'N/A' }}
                    @else
                        {{ $booking->guest->address ?? 'N/A' }}
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>
