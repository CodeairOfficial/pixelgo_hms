@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                @if($outlet)
                <div class="alert alert--primary mb-0 rounded-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="las la-store"></i>
                            <strong>@lang('Editing settings for outlet:')</strong> {{ $outlet->name }}
                            @if($outlet->is_default)
                            <span class="badge badge--primary ms-2">@lang('Default')</span>
                            @endif
                        </div>
                        <a href="{{ route('owner.outlets.index') }}" class="btn btn-sm btn-outline--dark">
                            <i class="las la-list"></i> @lang('Manage Outlets')
                        </a>
                    </div>
                </div>
                @endif
                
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
                            @if($outlet)
                            <input type="hidden" name="outlet_id" value="{{ $outlet->id }}">
                            @endif
                            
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

@push('breadcrumb-plugins')
@if(!$outlet)
<div class="d-flex align-items-center">
    @php
        $vendor = authOwner();
        $outlets = \App\Models\BusinessOutlet::where('owner_id', $vendor->id)->get();
    @endphp
    
    @if($outlets->count() > 0)
    <div class="me-3">
        <select class="form-control form-control-sm" id="outletSelector" onchange="switchOutlet(this.value)">
            <option value="">@lang('Global Settings')</option>
            @foreach($outlets as $outletItem)
            <option value="{{ $outletItem->id }}" {{ session('active_outlet_id') == $outletItem->id ? 'selected' : '' }}>
                {{ $outletItem->name }} ({{ ucfirst($outletItem->module) }})
            </option>
            @endforeach
        </select>
    </div>
    @endif
    
    <a href="{{ route('owner.outlets.index') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-store"></i> @lang('Manage Outlets')
    </a>
</div>
@endif
@endpush

@push('script')
<script>
    function switchOutlet(outletId) {
        if (outletId) {
            window.location.href = "{{ route('owner.business.settings.index') }}?outlet_id=" + outletId;
        } else {
            window.location.href = "{{ route('owner.business.settings.index') }}";
        }
    }
</script>
@endpush
