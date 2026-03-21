@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Leave Requests')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Staff')</th>
                                <th>@lang('Leave Type')</th>
                                <th>@lang('Duration')</th>
                                <th>@lang('Reason')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaves as $item)
                            <tr>
                                <td>{{ __($item->staff->fullname ?? 'N/A') }}</td>
                                <td>{{ __($item->leaveType->name ?? 'N/A') }}</td>
                                <td>
                                    {{ showDateTime($item->start_date, 'Y-m-d') }} - {{ showDateTime($item->end_date, 'Y-m-d') }}
                                    <br>
                                    <small>{{ \Carbon\Carbon::parse($item->start_date)->diffInDays(\Carbon\Carbon::parse($item->end_date)) + 1 }} @lang('Days')</small>
                                </td>
                                <td>{{ strLimit(__($item->reason), 20) }}</td>
                                <td>
                                    @if($item->status == 0)
                                    <span class="badge badge--warning">@lang('Pending')</span>
                                    @elseif($item->status == 1)
                                    <span class="badge badge--success">@lang('Approved')</span>
                                    @elseif($item->status == 2)
                                    <span class="badge badge--danger">@lang('Rejected')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-status="{{ $item->status }}"
                                            data-admin_remark="{{ $item->admin_remark }}">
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
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No leave requests found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($leaves->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($leaves) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Leave Request')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.hrm.leave.store') }}" method="POST">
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
                        <label>@lang('Leave Type')</label>
                        <select name="leave_type_id" class="form-control" required>
                            <option value="">@lang('Select Leave Type')</option>
                            @foreach($leaveTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Start Date')</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('End Date')</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>@lang('Reason')</label>
                        <textarea class="form-control" name="reason" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="0">@lang('Pending')</option>
                            <option value="1">@lang('Approved')</option>
                            <option value="2">@lang('Rejected')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Admin Remark')</label>
                        <textarea class="form-control" name="admin_remark" rows="2"></textarea>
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
                <h5 class="modal-title">@lang('Update Leave Request')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="0">@lang('Pending')</option>
                            <option value="1">@lang('Approved')</option>
                            <option value="2">@lang('Rejected')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Admin Remark')</label>
                        <textarea class="form-control" name="admin_remark" rows="3"></textarea>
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
                <h5 class="modal-title">@lang('Delete Leave Request')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete this leave request?')</p>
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
            var status = $(this).data('status');
            var admin_remark = $(this).data('admin_remark');

            modal.find('select[name=status]').val(status);
            modal.find('textarea[name=admin_remark]').val(admin_remark);
            
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.leave.update', ':id') }}";
            form.attr('action', action.replace(':id', id));

            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.leave.delete', ':id') }}";
            form.attr('action', action.replace(':id', id));
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
