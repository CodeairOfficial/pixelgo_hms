@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Parked Vehicles')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Vehicle Entry')
                </button>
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
                                <th>@lang('Action')</th>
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
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline--danger exitBtn"
                                        data-id="{{ $item->id }}"
                                        data-number="{{ $item->vehicle_number }}">
                                        <i class="la la-sign-out"></i> @lang('Exit')
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No parked vehicles found' }}</td>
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

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Vehicle Entry')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.parking.vehicles.entry') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Slot')</label>
                        <select name="parking_slot_id" class="form-control" required>
                            <option value="">@lang('Select Slot')</option>
                            @foreach($slots as $slot)
                            <option value="{{ $slot->id }}">{{ $slot->slot_number }} ({{ $slot->zone->name ?? 'N/A' }}) - {{ $slot->vehicle_type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Vehicle Number')</label>
                        <input type="text" class="form-control" name="vehicle_number" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Driver Name')</label>
                        <input type="text" class="form-control" name="driver_name">
                    </div>
                    <div class="form-group">
                        <label>@lang('Driver Mobile')</label>
                        <input type="text" class="form-control" name="driver_mobile">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="exitModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Vehicle Exit')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to exit vehicle') <span class="font-weight-bold number"></span>?</p>
                    <div class="form-group">
                        <label>@lang('Fee')</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control" name="fee" required>
                            <span class="input-group-text">{{ __($general->cur_text) }}</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="btn btn--primary">@lang('Yes')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    (function ($) {
        "use strict";
        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            modal.modal('show');
        });

        $('.exitBtn').on('click', function () {
            var modal = $('#exitModal');
            var id = $(this).data('id');
            var number = $(this).data('number');

            modal.find('.number').text(number);
            modal.find('form').attr('action', '{{ route('owner.parking.vehicles.exit', '') }}/' + id);
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
