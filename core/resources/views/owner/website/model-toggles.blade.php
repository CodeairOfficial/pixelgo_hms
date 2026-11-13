@extends('owner.layouts.app')

@section('panel')
@if(!$website)
    <div class="alert alert-warning">@lang('Create your website first (Website Setup) before toggling models.')</div>
@else
<form action="{{ route('owner.website.model-toggles.update') }}" method="POST">
    @csrf
    <div class="row gy-4">
        <div class="col-lg-12">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0"><i class="las la-toggle-on me-2"></i> @lang('Business Models')</h5>
                    <span class="badge bg-white text--dark">{{ $enabledCount ?? 0 }} @lang('Enabled') / {{ count($types) - ($enabledCount ?? 0) }} @lang('Disabled')</span>
                </div>
                <div class="card-body">
                    <p class="text-muted">@lang('Toggle a model ON to show it on your website, OFF to hide it. A model turned ON here with no outlets yet shows as an empty section until outlets are linked.')</p>
                    @foreach($types as $type)
                        @php $module = $modules[$type] ?? null; @endphp
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                            <div>
                                <strong>{{ $module?->label ?? ucfirst($type) }}</strong>
                                <small class="text-muted d-block">
                                    @if($module)
                                        {{ $module->section_description ?: __('Section: ') . ($module->section_slug ?? $type) }}
                                    @else
                                        @lang('Not configured yet — enabling creates it.')
                                    @endif
                                </small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="modules[{{ $type }}]" value="1" id="model-{{ $type }}" {{ $module?->is_active ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="model-{{ $type }}">{{ $module?->is_active ? __('ON') : __('OFF') }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <button type="submit" class="btn btn--primary btn-lg w-100"><i class="las la-save me-1"></i> @lang('Save Models')</button>
        </div>
    </div>
</form>
@endif
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
