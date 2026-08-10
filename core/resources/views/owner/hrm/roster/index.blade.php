@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Duty Roster')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Assign Shift')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Staff')</th>
                                <th>@lang('Shift Name')</th>
                                <th>@lang('Start Time')</th>
                                <th>@lang('End Time')</th>
                                <th>@lang('Duration')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rosters as $item)
                            <tr>
                                <td>{{ __($item->staff->firstname ?? 'N/A') }} {{ __($item->staff->lastname ?? '') }}</td>
                                <td>{{ __($item->shift_name ?? 'N/A') }}</td>
                                <td>{{ showDateTime($item->start_time) }}</td>
                                <td>{{ showDateTime($item->end_time) }}</td>
                                <td>{{ $item->start_time->diffForHumans($item->end_time, true) }}</td>
                                <td>
                                    @if($item->status)
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-staff_id="{{ $item->staff_id }}"
                                            data-start_time="{{ $item->start_time->format('Y-m-d\TH:i') }}"
                                            data-end_time="{{ $item->end_time->format('Y-m-d\TH:i') }}"
                                            data-shift_name="{{ $item->shift_name }}"
                                            data-description="{{ $item->description }}"
                                            data-status="{{ $item->status }}">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline--danger deleteBtn"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->shift_name }} ({{ $item->staff->firstname ?? '' }})">
                                            <i class="la la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No duty rosters found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($rosters->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($rosters) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Assign Duty Shift')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.hrm.roster.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Staff')</label>
                        <select name="staff_id" class="form-control" required>
                            <option value="">@lang('Select Staff')</option>
                            @foreach($staffs as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->firstname }} {{ $staff->lastname }} ({{ $staff->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Shift Name')</label>
                        <input type="text" class="form-control" name="shift_name" placeholder="e.g. Morning Shift">
                    </div>
                    <div class="form-group">
                        <label>@lang('Start Time')</label>
                        <input type="datetime-local" class="form-control" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('End Time')</label>
                        <input type="datetime-local" class="form-control" name="end_time" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Description')</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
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
                <h5 class="modal-title">@lang('Update Duty Shift')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Staff')</label>
                        <select name="staff_id" class="form-control" required>
                            <option value="">@lang('Select Staff')</option>
                            @foreach($staffs as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->firstname }} {{ $staff->lastname }} ({{ $staff->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Shift Name')</label>
                        <input type="text" class="form-control" name="shift_name">
                    </div>
                    <div class="form-group">
                        <label>@lang('Start Time')</label>
                        <input type="datetime-local" class="form-control" name="start_time" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('End Time')</label>
                        <input type="datetime-local" class="form-control" name="end_time" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Description')</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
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
                <h5 class="modal-title">@lang('Delete Duty Shift')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete duty shift') <span class="font-weight-bold name"></span>?</p>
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
            var staff_id = $(this).data('staff_id');
            var start_time = $(this).data('start_time');
            var end_time = $(this).data('end_time');
            var shift_name = $(this).data('shift_name');
            var description = $(this).data('description');
            var status = $(this).data('status');

            modal.find('select[name=staff_id]').val(staff_id);
            modal.find('input[name=start_time]').val(start_time);
            modal.find('input[name=end_time]').val(end_time);
            modal.find('input[name=shift_name]').val(shift_name);
            modal.find('textarea[name=description]').val(description);
            modal.find('select[name=status]').val(status);
            modal.find('form').attr('action', '{{ route('owner.hrm.roster.update', '') }}/' + id);
            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var name = $(this).data('name');

            modal.find('.name').text(name);
            modal.find('form').attr('action', '{{ route('owner.hrm.roster.delete', '') }}/' + id);
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
