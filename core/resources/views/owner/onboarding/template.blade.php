@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg--primary">
                <h5 class="card-title text-white">@lang('Select a Template')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($templates as $template)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ getImage('assets/templates/' . $template->slug . '.jpg', '400x300') }}" class="card-img-top" alt="{{ $template->name }}">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ __($template->name) }}</h5>
                                <form action="{{ route('owner.onboarding.template') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="template_id" value="{{ $template->id }}">
                                    <button type="submit" class="btn btn--primary w-100">@lang('Select This Theme')</button>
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
