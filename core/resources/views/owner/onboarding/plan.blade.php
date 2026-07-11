@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center mb-5">
    <div class="col-lg-12 text-center mb-4">
        <h2 class="font-weight-bold text-dark mb-2">@lang('Choose Your Hospitality Operating Stack')</h2>
        <p class="text-muted lead">@lang('Select the business mode plan that matches your property footprint. Upgrade or scale outlets anytime from your dashboard.')</p>
    </div>

    <div class="col-lg-12">
        <div class="row justify-content-center">
            @foreach($plans as $plan)
            @php
                $modes = is_array($plan->modes) ? $plan->modes : (json_decode($plan->modes, true) ?? ['hotel']);
                $primaryMode = $modes[0] ?? 'hotel';
                $iconClass = 'las la-hotel';
                $iconColor = '#3b82f6';
                if($primaryMode == 'restaurant') { $iconClass = 'las la-utensils'; $iconColor = '#FF7A59'; }
                elseif($primaryMode == 'bar') { $iconClass = 'las la-glass-martini-alt'; $iconColor = '#9333ea'; }
                elseif($primaryMode == 'banquet') { $iconClass = 'las la-crown'; $iconColor = '#00A1E0'; }
                elseif($primaryMode == 'resort') { $iconClass = 'las la-umbrella-beach'; $iconColor = '#10A37F'; }
                elseif(count($modes) > 3) { $iconClass = 'las la-rocket'; $iconColor = '#F65F5C'; }
            @endphp
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-0 shadow-lg h-100 b-radius--10 overflow-hidden position-relative transition-all hover-scale">
                    @if(count($modes) > 3)
                        <div class="position-absolute top-0 end-0 bg--success text-white px-3 py-1 small fw-bold rounded-bottom-start shadow-sm">
                            <i class="las la-star"></i> @lang('MOST POPULAR')
                        </div>
                    @endif

                    <div class="card-header bg-white border-bottom-0 text-center pt-4 pb-2">
                        <div class="d-inline-block p-3 rounded-circle bg-light mb-3" style="color: {{ $iconColor }};">
                            <i class="{{ $iconClass }} display-4"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark mb-1">{{ __($plan->name) }}</h4>
                        <div class="d-flex flex-wrap justify-content-center gap-1 mt-2">
                            @foreach($modes as $m)
                                <span class="badge badge--info px-2 py-1">{{ ucfirst($m) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-body text-center d-flex flex-column justify-content-between pt-0">
                        <div>
                            <div class="my-3 py-3 bg-light rounded-3">
                                <h2 class="font-weight-bold text--primary mb-0">{{ showAmount($plan->base_price) }} {{ gs('cur_text') }}</h2>
                                <small class="text-muted fw-bold">/ {{ $plan->billing_cycle == 'yearly' ? 'Yearly' : 'Monthly' }} (@lang('Includes 1st Outlet'))</small>
                            </div>
                            <p class="text-muted small px-2">{{ __($plan->description ?? 'Full operational module ready with real-time POS, GST billing, and mobile parity.') }}</p>
                            <hr class="my-3">
                            <ul class="list-unstyled text-start mb-4 px-2">
                                @if($plan->features)
                                    @php
                                        $featList = is_array($plan->features) ? $plan->features : (json_decode($plan->features, true) ?? []);
                                    @endphp
                                    @foreach($featList as $feature)
                                    <li class="mb-2 text-dark small d-flex align-items-start">
                                        <i class="las la-check-circle text--success me-2 h5 mb-0 flex-shrink-0 mt-1"></i>
                                        <span>{{ __($feature) }}</span>
                                    </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        
                        <form action="{{ route('owner.onboarding.plan') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <input type="hidden" name="period" value="{{ $plan->billing_cycle ?? 'monthly' }}">
                            
                            <button type="submit" class="btn btn--primary w-100 py-3 rounded-3 font-weight-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <span>@lang('Select & Activate Plan')</span>
                                <i class="las la-arrow-right"></i>
                            </button>
                            
                            @if($plan->is_trial && $plan->trial_days > 0)
                            <button type="submit" name="start_trial" value="1" class="btn btn-outline--primary w-100 mt-2 py-2 rounded-3 fw-bold">
                                <i class="las la-clock"></i> @lang('Start') {{ $plan->trial_days }} @lang('Day Free Trial')
                            </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .hover-scale {
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 30px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush
