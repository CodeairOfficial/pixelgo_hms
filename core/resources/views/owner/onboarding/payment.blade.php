@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg--primary">
                <h5 class="card-title text-white">@lang('Complete Your Payment')</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3>@lang('Plan'): {{ __($plan->name) }}</h3>
                    <h2>{{ showAmount($plan->price) }}</h2>
                </div>

                <div class="alert alert-info">
                    <p>@lang('You will be redirected to the payment gateway to complete your subscription.')</p>
                </div>

                <form action="{{ route('owner.deposit.insert') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    <input type="hidden" name="gateway" value="razorpay">
                    <input type="hidden" name="currency" value="{{ gs('cur_text') }}">
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn--success btn-lg">@lang('Pay with Razorpay')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
