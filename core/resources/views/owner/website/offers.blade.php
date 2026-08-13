@extends('owner.layouts.app')

@section('panel')
@php
    $owner = authOwner();
    $coupons = \App\Models\Coupon::where('owner_id', $owner->id)->get();
@endphp
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-tags me-2"></i> @lang('Offers & Curated Privileges Setup Manager')</h5>
                <a href="{{ route('owner.bar.coupons.index') }}" class="btn btn-sm btn-light"><i class="la la-plus"></i> @lang('Manage Coupons')</a>
            </div>
            <div class="card-body">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Offer Name / Coupon Code')</th>
                                <th>@lang('Discount Percentage / Value')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Created At')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($coupons as $coupon)
                                <tr>
                                    <td><strong>{{ $coupon->code }}</strong></td>
                                    <td><span class="badge bg--warning">{{ $coupon->discount_amount }}% OFF</span></td>
                                    <td>
                                        @if($coupon->is_active)
                                            <span class="badge bg--success">@lang('Active')</span>
                                        @else
                                            <span class="badge bg--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>{{ showDateTime($coupon->created_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">@lang('No promotional coupons or offers configured in database.')</td>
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
