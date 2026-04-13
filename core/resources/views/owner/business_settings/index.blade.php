@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <ul class="nav nav-tabs custom--tab" role="tablist">
                    @foreach($activeModes as $mode)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="{{ $mode }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $mode }}" type="button" role="tab" aria-controls="{{ $mode }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            {{ ucfirst($mode) }} @lang('Settings')
                        </button>
                    </li>
                    @endforeach
                </ul>

                <div class="tab-content mt-4 p-4">
                    @foreach($activeModes as $mode)
                    @php $setting = $settings[$mode] ?? null; @endphp
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $mode }}" role="tabpanel" aria-labelledby="{{ $mode }}-tab">
                        <form action="{{ route('owner.business.settings.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="module" value="{{ $mode }}">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>@lang('Business Name')</label>
                                    <input type="text" class="form-control" name="business_name" value="{{ $setting->business_name ?? '' }}" placeholder="Leave blank to use global default">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>@lang('GST Number')</label>
                                    <input type="text" class="form-control" name="gst_number" value="{{ $setting->gst_number ?? '' }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>@lang('Email')</label>
                                    <input type="email" class="form-control" name="email" value="{{ $setting->email ?? '' }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>@lang('Phone')</label>
                                    <input type="text" class="form-control" name="phone" value="{{ $setting->phone ?? '' }}">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label>@lang('Address')</label>
                                    <textarea class="form-control" name="address" rows="3">{{ $setting->address ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="form-group text-end">
                                <button type="submit" class="btn btn--primary h-45">@lang('Save Changes')</button>
                            </div>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
