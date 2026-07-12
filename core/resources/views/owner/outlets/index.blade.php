@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Outlet Name')</th>
                                <th>@lang('Business Model')</th>
                                <th>@lang('Business Name')</th>
                                <th>@lang('GST Number')</th>
                                <th>@lang('Contact')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Default')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outlets as $outlet)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $outlet->name }}</span>
                                    <br>
                                    <small class="text-muted">ID: {{ $outlet->id }}</small>
                                </td>
                                <td>
                                    <span class="badge bg--primary">{{ ucfirst($outlet->module) }}</span>
                                </td>
                                <td>{{ $outlet->business_name }}</td>
                                <td>{{ $outlet->gst_number ?? 'N/A' }}</td>
                                <td>
                                    @if($outlet->email)
                                    <div><i class="las la-envelope"></i> {{ $outlet->email }}</div>
                                    @endif
                                    @if($outlet->phone)
                                    <div><i class="las la-phone"></i> {{ $outlet->phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($outlet->is_active)
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($outlet->is_default)
                                    <span class="badge badge--primary">@lang('Default')</span>
                                    @else
                                    <span class="text-muted">@lang('No')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <a href="{{ route('owner.outlets.edit', $outlet->id) }}" class="btn btn-sm btn-outline--primary">
                                            <i class="las la-pen"></i> @lang('Edit')
                                        </a>
                                        <a href="{{ route('owner.outlets.settings', $outlet->id) }}" class="btn btn-sm btn-outline--info">
                                            <i class="las la-cog"></i> @lang('Settings')
                                        </a>
                                        @if(!$outlet->is_default)
                                        <button type="button" class="btn btn-sm btn-outline--danger confirmBtn" data-action="{{ route('owner.outlets.delete', $outlet->id) }}" data-question="@lang('Are you sure to delete this outlet?')">
                                            <i class="las la-trash"></i> @lang('Delete')
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($outlets->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($outlets) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-header">
                <h5 class="card-title">@lang('Add New Outlet')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.outlets.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>@lang('Outlet Name') *</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Business Model') *</label>
                            <select class="form-control" name="module" required>
                                <option value="">@lang('Select Business Model')</option>
                                @foreach($businessModels as $model)
                                <option value="{{ $model }}" {{ old('module') == $model ? 'selected' : '' }}>{{ ucfirst($model) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Business Name')</label>
                            <input type="text" class="form-control" name="business_name" value="{{ old('business_name') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('GST Number')</label>
                            <input type="text" class="form-control" name="gst_number" value="{{ old('gst_number') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('State / Union Territory')</label>
                            <select class="form-control" name="state_code">
                                <option value="">@lang('-- Select State --')</option>
                                @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                    <option value="{{ $code }}" {{ old('state_code') == $code ? 'selected' : '' }}>{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('State Excise VAT (%)')</label>
                            <input type="number" step="0.01" class="form-control" name="vat_percent" value="{{ old('vat_percent', 20.0) }}">
                            <small class="form-text text-muted">@lang('Applies excise tax/VAT on liquor items (only for Bar outlets, default 20%)')</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Email')</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Phone')</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>@lang('Address')</label>
                            <textarea class="form-control" name="address" rows="3">{{ old('address') }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                                @lang('Active')
                            </label>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_default" value="1">
                                @lang('Set as Default Outlet')
                            </label>
                            <small class="form-text text-muted">@lang('Only one outlet can be default per business model')</small>
                        </div>
                    </div>
                    <div class="form-group text-end">
                        <button type="submit" class="btn btn--primary h-45">@lang('Create Outlet')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
<a href="{{ route('owner.business.settings.index') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-cog"></i> @lang('Business Settings')
</a>
@endpush