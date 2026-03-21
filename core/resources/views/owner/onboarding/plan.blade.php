@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg--primary">
                <h5 class="card-title text-white">@lang('Select Your Subscription Plan')</h5>
            </div>
            <div class="card-body">
                <div class="row justify-content-center">
                    @foreach($plans as $plan)
                    <div class="col-md-4 mb-4">
                        <div class="card border-1 shadow-sm h-100">
                            <div class="card-body text-center">
                                <h3 class="card-title">{{ __($plan->name) }}</h3>
                                <h2 class="my-3">{{ showAmount($plan->price) }} <small class="text-muted">/ {{ $plan->duration_days }} @lang('Days')</small></h2>
                                <p class="text-muted">{{ __($plan->description) }}</p>
                                <hr>
                                <ul class="list-unstyled text-start mb-4">
                                    @if($plan->features)
                                        @foreach($plan->features as $feature)
                                        <li class="mb-2"><i class="las la-check-circle text-success me-2"></i> {{ __($feature) }}</li>
                                        @endforeach
                                    @endif
                                </ul>
                                
                                <form action="{{ route('owner.onboarding.plan') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                    <input type="hidden" name="period" value="monthly">
                                    
                                    <button type="submit" class="btn btn--primary w-100">@lang('Select Plan')</button>
                                    
                                    @if($plan->is_trial && $plan->trial_days > 0)
                                    <button type="submit" name="start_trial" value="1" class="btn btn-outline--primary w-100 mt-2">@lang('Start') {{ $plan->trial_days }} @lang('Day Free Trial')</button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
