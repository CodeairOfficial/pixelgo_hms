@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg--primary">
                <h5 class="card-title text-white">@lang('Configure Your Hotel URL')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.onboarding.subdomain') }}" method="POST">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="hotel_name">@lang('Hotel Name')</label>
                        <input type="text" name="hotel_name" id="hotel_name" class="form-control" required placeholder="e.g. Grand Plaza Hotel">
                    </div>

                    <div class="form-group mb-3">
                        <label for="subdomain">@lang('Choose a Subdomain')</label>
                        <div class="input-group">
                            <input type="text" name="subdomain" id="subdomain" class="form-control" required placeholder="grandplaza">
                            <span class="input-group-text">.{{ request()->getHost() }}</span>
                        </div>
                        <small class="text-muted">@lang('This will be your website address. You can connect a custom domain later.')</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn--primary btn-lg">@lang('Create Website')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
