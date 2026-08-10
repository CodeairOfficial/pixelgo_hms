@extends('reseller.layouts.app')
@section('panel')
    <div class="row gy-4">
        <div class="col-xl-4 col-sm-6">
            <div class="widget-two box--shadow2 b-radius--5 bg--primary">
                <div class="widget-two__content">
                    <h2 class="text-white">{{ $reseller->referral_code }}</h2>
                    <p class="text-white">@lang('My Referral Code')</p>
                </div>
                <div class="widget-two__icon b-radius--5 bg--primary">
                    <i class="las la-fingerprint"></i>
                </div>
                <button class="btn btn-sm btn--light mt-2 copyBtn" data-copy="{{ $reseller->referral_code }}">
                    <i class="las la-copy"></i> @lang('Copy Code')
                </button>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-4 col-sm-6">
            <div class="widget-two box--shadow2 b-radius--5 bg--success">
                <div class="widget-two__content">
                    <h2 class="text-white">{{ gs('cur_sym') }}{{ showAmount($reseller->balance) }}</h2>
                    <p class="text-white">@lang('Current Balance')</p>
                </div>
                <div class="widget-two__icon b-radius--5 bg--success">
                    <i class="las la-wallet"></i>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
        <div class="col-xl-4 col-sm-6">
            <div class="widget-two box--shadow2 b-radius--5 bg--info">
                <div class="widget-two__content">
                    <h2 class="text-white">{{ $totalReferrals }}</h2>
                    <p class="text-white">@lang('Total Referrals')</p>
                </div>
                <div class="widget-two__icon b-radius--5 bg--info">
                    <i class="las la-users"></i>
                </div>
            </div>
        </div><!-- dashboard-w1 end -->
    </div>

    <div class="row mt-4 gy-4">
        <div class="col-lg-8">
            <div class="card box--shadow2 b-radius--10">
                <div class="card-header">
                    <h5 class="card-title">@lang('Referral Link')</h5>
                </div>
                <div class="card-body">
                    <div class="input-group">
                        <input type="text" id="referralLink" class="form--control" value="{{ route('vendor.request') }}?ref={{ $reseller->referral_code }}" readonly>
                        <button class="btn btn--primary input-group-text copyLinkBtn" data-copy="{{ route('vendor.request') }}?ref={{ $reseller->referral_code }}">
                            <i class="las la-copy"></i> @lang('Copy Link')
                        </button>
                    </div>
                    <p class="mt-2 text-muted fs-14">@lang('Share this link with potential vendors to earn commissions on every subscription payment they make.')</p>
                </div>
            </div>

            <div class="card box--shadow2 b-radius--10 mt-4">
                <div class="card-header">
                    <h5 class="card-title">@lang('Recent Referrals')</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Vendor')</th>
                                    <th>@lang('Joined At')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentReferrals as $referral)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $referral->fullname }}</span>
                                            <br>
                                            <small>{{ $referral->email }}</small>
                                        </td>
                                        <td>{{ showDateTime($referral->created_at) }}</td>
                                        <td>
                                            @if($referral->status == 1)
                                                <span class="badge badge--success">@lang('Active')</span>
                                            @elseif($referral->status == 0)
                                                <span class="badge badge--danger">@lang('Banned')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Pending')</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">@lang('No referrals found')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card box--shadow2 b-radius--10">
                <div class="card-header">
                    <h5 class="card-title">@lang('Income Summary')</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            @lang('Total Earnings')
                            <span class="fw-bold text--success">{{ gs('cur_sym') }}{{ showAmount($totalEarnings) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            @lang('Total Withdrawn')
                            <span class="fw-bold text--danger">{{ gs('cur_sym') }}{{ showAmount($totalWithdrawn) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            @lang('Pending Withdrawals')
                            <span class="fw-bold text--warning">{{ gs('cur_sym') }}{{ showAmount($reseller->withdrawals()->where('status', 2)->sum('amount')) }}</span>
                        </li>
                    </ul>
                    <a href="{{ route('reseller.withdraw') }}" class="btn btn--primary w-100 mt-3">@lang('Withdraw Now')</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('.copyBtn, .copyLinkBtn').on('click', function(){
            var copyText = $(this).data('copy');
            var temp = $("<input>");
            $("body").append(temp);
            temp.val(copyText).select();
            document.execCommand("copy");
            temp.remove();
            notify('success', 'Copied to clipboard');
        });
    })(jQuery);
</script>
@endpush
