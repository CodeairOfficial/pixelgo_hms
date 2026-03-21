@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Attendance List')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Staff')</th>
                                <th>@lang('Clock In')</th>
                                <th>@lang('Clock Out')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Note')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $item)
                            <tr>
                                <td>{{ showDateTime($item->date, 'Y-m-d') }}</td>
                                <td>{{ __($item->staff->fullname ?? 'N/A') }}</td>
                                <td>{{ $item->clock_in ? showDateTime($item->clock_in, 'H:i') : '-' }}</td>
                                <td>{{ $item->clock_out ? showDateTime($item->clock_out, 'H:i') : '-' }}</td>
                                <td>
                                    @if($item->status == 'present')
                                    <span class="badge badge--success">@lang('Present')</span>
                                    @elseif($item->status == 'late')
                                    <span class="badge badge--warning">@lang('Late')</span>
                                    @elseif($item->status == 'absent')
                                    <span class="badge badge--danger">@lang('Absent')</span>
                                    @elseif($item->status == 'on_leave')
                                    <span class="badge badge--info">@lang('On Leave')</span>
                                    @endif
                                </td>
                                <td>{{ strLimit(__($item->note), 20) }}</td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-clock_in="{{ $item->clock_in ? \Carbon\Carbon::parse($item->clock_in)->format('H:i') : '' }}"
                                            data-clock_out="{{ $item->clock_out ? \Carbon\Carbon::parse($item->clock_out)->format('H:i') : '' }}"
                                            data-status="{{ $item->status }}"
                                            data-note="{{ $item->note }}">
                                            <i class="la la-pencil"></i> @lang('Edit')
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline--danger deleteBtn"
                                            data-id="{{ $item->id }}">
                                            <i class="la la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No attendance records found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($attendances->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($attendances) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Attendance')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.hrm.attendance.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Staff')</label>
                        <select name="staff_id" class="form-control" required>
                            <option value="">@lang('Select Staff')</option>
                            @foreach($staffs as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->fullname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Date')</label>
                        <input type="date" class="form-control" name="date" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Clock In')</label>
                                <input type="time" class="form-control" name="clock_in">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Clock Out')</label>
                                <input type="time" class="form-control" name="clock_out">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="present">@lang('Present')</option>
                            <option value="late">@lang('Late')</option>
                            <option value="absent">@lang('Absent')</option>
                            <option value="on_leave">@lang('On Leave')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Note')</label>
                        <textarea class="form-control" name="note" rows="3"></textarea>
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
                <h5 class="modal-title">@lang('Update Attendance')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Clock In')</label>
                                <input type="time" class="form-control" name="clock_in">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Clock Out')</label>
                                <input type="time" class="form-control" name="clock_out">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="present">@lang('Present')</option>
                            <option value="late">@lang('Late')</option>
                            <option value="absent">@lang('Absent')</option>
                            <option value="on_leave">@lang('On Leave')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Note')</label>
                        <textarea class="form-control" name="note" rows="3"></textarea>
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
                <h5 class="modal-title">@lang('Delete Attendance')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete this attendance record?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--danger">@lang('Delete')</button>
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
            var clock_in = $(this).data('clock_in');
            var clock_out = $(this).data('clock_out');
            var status = $(this).data('status');
            var note = $(this).data('note');

            modal.find('input[name=clock_in]').val(clock_in);
            modal.find('input[name=clock_out]').val(clock_out);
            modal.find('select[name=status]').val(status);
            modal.find('textarea[name=note]').val(note);
            
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.attendance.update', ':id') }}";
            form.attr('action', action.replace(':id', id));

            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.attendance.delete', ':id') }}";
            form.attr('action', action.replace(':id', id));
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
