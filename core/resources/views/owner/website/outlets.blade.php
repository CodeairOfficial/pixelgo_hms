@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-store me-2"></i> @lang('Sister Outlets & Venues Showcase Manager')</h5>
                <a href="{{ route('owner.outlets.index') }}" class="btn btn-sm btn-light"><i class="la la-plus"></i> @lang('Add Business Outlet')</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Outlet Name')</th>
                                <th>@lang('Module / Category')</th>
                                <th>@lang('Hotline / Phone')</th>
                                <th>@lang('Map Pin')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outlets as $outlet)
                                <tr>
                                    <td><strong>{{ $outlet->name }}</strong>
                                        @if($outlet->city)<br><small class="text-muted">{{ $outlet->city }}</small>@endif
                                    </td>
                                    <td><span class="badge bg--info">{{ strtoupper($outlet->module ?? 'outlet') }}</span></td>
                                    <td>{{ $outlet->phone ?? 'N/A' }}</td>
                                    <td>
                                        @if($outlet->latitude && $outlet->longitude)
                                            <span class="badge bg--success"><i class="las la-map-pin"></i> {{ $outlet->latitude }}, {{ $outlet->longitude }}</span>
                                        @else
                                            <span class="badge bg--warning">@lang('Not set')</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($outlet->is_active)
                                            <span class="badge bg--success">@lang('Active')</span>
                                        @else
                                            <span class="badge bg--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('owner.outlets.edit', $outlet->id) }}" class="btn btn-sm btn-outline--primary">
                                            <i class="la la-pen"></i> @lang('Edit')
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">@lang('No business outlets configured for this property.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
