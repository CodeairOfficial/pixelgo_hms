@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Parking Slots')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Slot Number')</th>
                                <th>@lang('Zone')</th>
                                <th>@lang('Vehicle Type')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Occupied')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($slots as $item)
                            <tr>
                                <td>{{ __($item->slot_number) }}</td>
                                <td>{{ __($item->zone->name ?? 'N/A') }}</td>
                                <td>{{ __($item->vehicle_type) }}</td>
                                <td>
                                    @if($item->status)
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_occupied)
                                    <span class="badge badge--warning">@lang('Yes')</span>
                                    @else
                                    <span class="badge badge--success">@lang('No')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-zone_id="{{ $item->parking_zone_id }}"
                                            data-slot_number="{{ $item->slot_number }}"
                                            data-vehicle_type="{{ $item->vehicle_type }}"
                                            data-status="{{ $item->status }}">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline--danger deleteBtn"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->slot_number }}">
                                            <i class="la la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No slots found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($slots->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($slots) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Parking Slot')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.parking.slots.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Zone')</label>
                        <select name="parking_zone_id" class="form-control" required>
                            <option value="">@lang('Select Zone')</option>
                            @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ __($zone->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Slot Number')</label>
                        <input type="text" class="form-control" name="slot_number" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Vehicle Type')</label>
                        <input type="text" class="form-control" name="vehicle_type" placeholder="e.g. Car, Bike, Bus" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control">
                            <option value="1">@lang('Active')</option>
                            <option value="0">@lang('Inactive')</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="updateModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Parking Slot')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Zone')</label>
                        <select name="parking_zone_id" class="form-control" required>
                            <option value="">@lang('Select Zone')</option>
                            @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ __($zone->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Slot Number')</label>
                        <input type="text" class="form-control" name="slot_number" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Vehicle Type')</label>
                        <input type="text" class="form-control" name="vehicle_type" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control">
                            <option value="1">@lang('Active')</option>
                            <option value="0">@lang('Inactive')</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deleteModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Parking Slot')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete slot') <span class="font-weight-bold name"></span>?</p>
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

        $('.updateBtn').on('click', function () {
            var modal = $('#updateModal');
            var id = $(this).data('id');
            var zone_id = $(this).data('zone_id');
            var slot_number = $(this).data('slot_number');
            var vehicle_type = $(this).data('vehicle_type');
            var status = $(this).data('status');

            modal.find('select[name=parking_zone_id]').val(zone_id);
            modal.find('input[name=slot_number]').val(slot_number);
            modal.find('input[name=vehicle_type]').val(vehicle_type);
            modal.find('select[name=status]').val(status);
            modal.find('form').attr('action', '{{ route('owner.parking.slots.update', '') }}/' + id);
            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var name = $(this).data('name');

            modal.find('.name').text(name);
            modal.find('form').attr('action', '{{ route('owner.parking.slots.delete', '') }}/' + id);
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
