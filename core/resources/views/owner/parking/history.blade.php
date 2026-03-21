@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Parking History')</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Vehicle Number')</th>
                                <th>@lang('Slot')</th>
                                <th>@lang('Driver Name')</th>
                                <th>@lang('Mobile')</th>
                                <th>@lang('Entry Time')</th>
                                <th>@lang('Exit Time')</th>
                                <th>@lang('Fee')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicles as $item)
                            <tr>
                                <td>{{ __($item->vehicle_number) }}</td>
                                <td>{{ __($item->slot->slot_number ?? 'N/A') }} ({{ __($item->slot->zone->name ?? 'N/A') }})</td>
                                <td>{{ __($item->driver_name) }}</td>
                                <td>{{ __($item->driver_mobile) }}</td>
                                <td>{{ showDateTime($item->entry_time) }}</td>
                                <td>{{ showDateTime($item->exit_time) }}</td>
                                <td>{{ showAmount($item->fee) }} {{ __($general->cur_text) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No history found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($vehicles->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($vehicles) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
