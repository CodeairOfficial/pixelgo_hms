@extends('owner.layouts.master')

@section('content')
<div class="page-wrapper default-version">
    @include('owner.partials.topnav')
    @include('owner.partials.sidenav')
    
    <div class="body-wrapper">
        <div class="bodywrapper__inner">

            <div class="d-flex mb-30 flex-wrap gap-3 justify-content-between align-items-center">
                <h6 class="page-title">{{ __($pageTitle) }}</h6>
                
                <div class="d-flex flex-wrap gap-2 align-items-center filter-container">
                    <form action="" method="GET" class="d-flex gap-2" id="filterForm">
                        <select name="mode" class="form-select bg--white" onchange="document.getElementById('filterForm').submit()">
                            @foreach($modes as $mode)
                                <option value="{{ strtolower($mode) }}" {{ $activeMode === strtolower($mode) ? 'selected' : '' }}>
                                    {{ ucfirst($mode) }}
                                </option>
                            @endforeach
                        </select>
                        
                        <select name="hotel_id" class="form-select bg--white" onchange="document.getElementById('filterForm').submit()">
                            @foreach($hotels as $hotel)
                                <option value="{{ $hotel->id }}" {{ $activeHotel == $hotel->id ? 'selected' : '' }}>
                                    {{ $hotel->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <!-- Dashboard Analytics -->
            <div class="row gy-4 mb-4">
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-money-bill-wave overlay-icon text--success"></i>
                        <div class="widget-two__icon b-radius--5 bg--success">
                            <i class="las la-money-bill-wave"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{ gs()->cur_sym }}{{ getAmount($widget['total_revenue']) }}</h3>
                            <p class="text-white">@lang('Total Revenue')</p>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-wallet overlay-icon text--warning"></i>
                        <div class="widget-two__icon b-radius--5 bg--warning">
                            <i class="las la-wallet"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{ gs()->cur_sym }}{{ getAmount($widget['pending_payments']) }}</h3>
                            <p class="text-white">@lang('Pending Payments')</p>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-chart-line overlay-icon text--danger"></i>
                        <div class="widget-two__icon b-radius--5 bg--danger">
                            <i class="las la-chart-line"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{ gs()->cur_sym }}{{ getAmount($widget['expenses']) }}</h3>
                            <p class="text-white">@lang('Expenses')</p>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-piggy-bank overlay-icon text--primary"></i>
                        <div class="widget-two__icon b-radius--5 bg--primary">
                            <i class="las la-piggy-bank"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{ gs()->cur_sym }}{{ getAmount($widget['net_profit']) }}</h3>
                            <p class="text-white">@lang('Net Profit')</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accounting Quick Links -->
            <div class="row mb-30">
                <div class="col-lg-12">
                    <div class="card b-radius--10 bg--white">
                        <div class="card-header">
                            <h5 class="card-title mb-0">@lang('Accounting Quick Actions')</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3 col-sm-6">
                                    <a href="{{ route('owner.payment.history') }}" class="btn btn-outline-primary w-100 p-3">
                                        <i class="las la-history fs-3 mb-2 d-block"></i>
                                        @lang('Payment History')
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="{{ route('owner.report.payments.received') }}" class="btn btn-outline-success w-100 p-3">
                                        <i class="las la-file-invoice-dollar fs-3 mb-2 d-block"></i>
                                        @lang('Received Payments')
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="{{ route('owner.report.payments.returned') }}" class="btn btn-outline-warning w-100 p-3">
                                        <i class="las la-undo fs-3 mb-2 d-block"></i>
                                        @lang('Returned Payments')
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <a href="{{ route('owner.custom.report.builder') }}" class="btn btn-outline-info w-100 p-3">
                                        <i class="las la-chart-bar fs-3 mb-2 d-block"></i>
                                        @lang('Custom Reports')
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('style')
<style>
    /* Adapting widgets to active theme */
    .widget-two__content h3, .widget-two__content p {
        color: #2c3e50 !important;
    }
    .widget-two {
        border-top: 4px solid var(--base-color);
        transition: transform 0.2s;
    }
    .widget-two:hover {
        transform: translateY(-5px);
    }
    .widget-two__icon {
        background-color: var(--base-color-rgba) !important;
        color: var(--base-color) !important;
    }
    .widget-two__icon i {
        color: var(--base-color) !important;
    }
    .overlay-icon {
        color: var(--base-color-rgba) !important;
    }
    
    .btn-outline-primary {
        border-color: var(--base-color) !important;
        color: var(--base-color) !important;
    }
    .btn-outline-primary:hover {
        background-color: var(--base-color) !important;
        color: #fff !important;
    }
    
    .filter-container select {
        min-width: 150px;
        border: 1px solid var(--base-color);
        border-radius: 5px;
    }
</style>
@endpush
@endsection