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