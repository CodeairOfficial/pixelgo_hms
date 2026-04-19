@extends('reseller.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Vendor')</th>
                                <th>@lang('Email-Mobile')</th>
                                <th>@lang('Joined At')</th>
                                <th>@lang('Plan')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($referrals as $referral)
                                <tr>
                                    <td>
                                        <span class="fw-bold text--primary">{{ $referral->fullname }}</span>
                                    </td>
                                    <td>
                                        {{ $referral->email }}<br>
                                        {{ $referral->mobile }}
                                    </td>
                                    <td>
                                        {{ showDateTime($referral->created_at) }} <br> {{ diffForHumans($referral->created_at) }}
                                    </td>
                                    <td>
                                        @if($referral->plan)
                                            <span class="badge badge--info">{{ __($referral->plan->name) }}</span>
                                        @else
                                            <span class="badge badge--dark">@lang('No Plan')</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($referral->status == 1)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @elseif($referral->status == 0)
                                            <span class="badge badge--danger">@lang('Banned')</span>
                                        @else
                                            <span class="badge badge--warning">@lang('Pending')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('reseller.referral.detail', $referral->id) }}" class="btn btn-sm btn-outline--primary">
                                            <i class="la la-desktop"></i> @lang('Details')
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No vendors found') }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($referrals->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($referrals) }}
                </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>
@endsection
