@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body">
                    <form action="{{ isset($package) ? route('owner.resort.package.update', $package->id) : route('owner.resort.package.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Package Name')</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', @$package->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Package Type')</label>
                                    <select name="type" class="form-control" required>
                                        <option value="day_outing" {{ old('type', @$package->type) == 'day_outing' ? 'selected' : '' }}>@lang('Day Outing')</option>
                                        <option value="overnight" {{ old('type', @$package->type) == 'overnight' ? 'selected' : '' }}>@lang('Overnight Stay')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Price')</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ gs('cur_sym') }}</span>
                                        <input type="number" step="any" class="form-control" name="price" value="{{ old('price', @$package->price) }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Timings (e.g. 9 AM to 6 PM)')</label>
                                    <input type="text" class="form-control" name="timings" value="{{ old('timings', @$package->timings) }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Description')</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', @$package->description) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Status')</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" {{ old('status', @$package->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusSwitch">@lang('Active')</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.resort.package.index') }}" class="btn btn-sm btn-outline--primary"><i class="las la-list"></i>@lang('Back to List')</a>
@endpush
