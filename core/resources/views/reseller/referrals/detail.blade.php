@extends('reseller.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-xl-3 col-lg-5 col-md-5 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body p-0">
                    <div class="p-3 bg--white">
                        <div class="customer-info-area text-center">
                            <h4 class="mb-1 text-primary">{{ $referral->fullname }}</h4>
                            <span class="text--secondary">@lang('Joined') {{ showDateTime($referral->created_at, 'd M, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 overflow-hidden mt-30 box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted border-bottom pb-2">@lang('Vendor Information')</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Email')
                            <span class="fw-bold">{{ $referral->email }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Mobile')
                            <span class="fw-bold">{{ $referral->mobile }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @php echo $referral->statusBadge; @endphp
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card b-radius--10 overflow-hidden mt-30 box--shadow1">
                <div class="card-body text-center">
                    <h5 class="mb-20 text-muted border-bottom pb-2">@lang('Current Plan')</h5>
                    @if($referral->plan)
                        <h3 class="text--primary">{{ __($referral->plan->name) }}</h3>
                        <p class="text-muted mt-2">@lang('Expires at'): {{ showDateTime($referral->expire_at, 'd M, Y') }}</p>
                    @else
                        <span class="badge badge--dark p-2">@lang('No Active Plan')</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-7 col-md-7 mb-30">
            <div class="row gy-4 mb-4">
                <div class="col-xxl-6 col-md-6">
                    <div class="card bg--primary has-link box--shadow2">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <i class="la la-wallet f-size--56 text-white"></i>
                                </div>
                                <div class="col-8 text-end">
                                    <span class="text-white text--small">@lang('Total Payments')</span>
                                    <h2 class="text-white">{{ showAmount($referral->deposits->sum('amount')) }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-md-6">
                    <div class="card bg--success has-link box--shadow2">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-4">
                                    <i class="la la-check-circle f-size--56 text-white"></i>
                                </div>
                                <div class="col-8 text-end">
                                    <span class="text-white text--small">@lang('Successful Payments')</span>
                                    <h2 class="text-white">{{ $referral->deposits->where('status', 1)->count() }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--secondary">
                    <h5 class="text-white">@lang('Recent Payment History')</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Gateway | Transaction')</th>
                                <th>@lang('Initiated')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Status')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($referral->deposits()->with('gateway')->orderBy('id', 'desc')->limit(10)->get() as $deposit)
                                <tr>
                                    <td>
                                        <span class="fw-bold"> <span class="text-primary">{{ __($deposit->gateway?->name ?? 'Direct Payment') }}</span> </span>
                                        <br>
                                        <small> {{ $deposit->trx }} </small>
                                    </td>
                                    <td>
                                        {{ showDateTime($deposit->created_at) }}<br>{{ diffForHumans($deposit->created_at) }}
                                    </td>
                                    <td>
                                        {{ showAmount($deposit->amount ) }} + <span class="text-danger" title="@lang('charge')">{{ showAmount($deposit->charge)}} </span>
                                        <br>
                                        <strong title="@lang('Amount with charge')">
                                            {{ showAmount($deposit->amount + $deposit->charge) }} {{ __($deposit->method_currency) }}
                                        </strong>
                                    </td>
                                    <td>
                                        @php echo $deposit->statusBadge; @endphp
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No payments found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
