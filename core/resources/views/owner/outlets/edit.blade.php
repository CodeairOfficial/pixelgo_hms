@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card b-radius--10">
            <div class="card-header">
                <h5 class="card-title">@lang('Edit Outlet')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.outlets.update', $outlet->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>@lang('Outlet Name') *</label>
                            <input type="text" class="form-control" name="name" value="{{ $outlet->name }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Business Model')</label>
                            <input type="text" class="form-control" value="{{ ucfirst($outlet->module) }}" readonly>
                            <small class="form-text text-muted">@lang('Business model cannot be changed after creation')</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Business Name')</label>
                            <input type="text" class="form-control" name="business_name" value="{{ $outlet->business_name }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('GST Number')</label>
                            <input type="text" class="form-control" name="gst_number" value="{{ $outlet->gst_number }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('State / Union Territory')</label>
                            <select class="form-control" name="state_code">
                                <option value="">@lang('-- Select State --')</option>
                                @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                    <option value="{{ $code }}" {{ $outlet->state_code == $code ? 'selected' : '' }}>{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($outlet->module == 'bar')
                            <div class="col-md-6 form-group">
                                <label>@lang('State Excise VAT (%)')</label>
                                <input type="number" step="0.01" class="form-control" name="vat_percent" value="{{ $outlet->vat_percent ?? 20.0 }}">
                                <small class="form-text text-muted">@lang('Applies excise tax/VAT on liquor items (default 20%)')</small>
                            </div>
                        @endif
                        <div class="col-md-6 form-group">
                            <label>@lang('Email')</label>
                            <input type="email" class="form-control" name="email" value="{{ $outlet->email }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Phone')</label>
                            <input type="text" class="form-control" name="phone" value="{{ $outlet->phone }}">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>@lang('Address')</label>
                            <textarea class="form-control" name="address" rows="3">{{ $outlet->address }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Map Latitude')</label>
                            <input type="number" step="any" class="form-control" name="latitude" value="{{ $outlet->latitude ?? '' }}" placeholder="e.g. 19.0760">
                            <small class="form-text text-muted">@lang('Map pin position for this outlet (needs the lat/lng migration applied first)')</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Map Longitude')</label>
                            <input type="number" step="any" class="form-control" name="longitude" value="{{ $outlet->longitude ?? '' }}" placeholder="e.g. 72.8777">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ $outlet->is_active ? 'checked' : '' }}>
                                @lang('Active')
                            </label>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_default" value="1" {{ $outlet->is_default ? 'checked' : '' }}>
                                @lang('Set as Default Outlet')
                            </label>
                            <small class="form-text text-muted">@lang('Only one outlet can be default per business model')</small>
                        </div>
                    </div>
                    <div class="form-group text-end">
                        <button type="submit" class="btn btn--primary h-45">@lang('Update Outlet')</button>
                        <a href="{{ route('owner.outlets.index') }}" class="btn btn--dark h-45">@lang('Cancel')</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<a href="{{ route('owner.outlets.index') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-list"></i> @lang('All Outlets')
</a>
@endpush