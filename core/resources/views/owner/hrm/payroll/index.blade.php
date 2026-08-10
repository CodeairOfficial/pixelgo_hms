@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Payroll List')</h6>
                <button type="button" class="btn btn-sm btn--primary addBtn">
                    <i class="la la-plus"></i> @lang('Add New')
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Month')</th>
                                <th>@lang('Staff')</th>
                                <th>@lang('Basic Salary')</th>
                                <th>@lang('Net Salary')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Payment Date')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payrolls as $item)
                            <tr>
                                <td>{{ $item->month }}</td>
                                <td>{{ __($item->staff->fullname ?? 'N/A') }}</td>
                                <td>{{ showAmount($item->basic_salary) }} {{ __($general->cur_text) }}</td>
                                <td>{{ showAmount($item->net_salary) }} {{ __($general->cur_text) }}</td>
                                <td>
                                    @if($item->status == 1)
                                    <span class="badge badge--success">@lang('Paid')</span>
                                    @else
                                    <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                                <td>{{ $item->payment_date ? showDateTime($item->payment_date, 'Y-m-d') : '-' }}</td>
                                <td>
                                    <div class="button--group">
                                        <button type="button" class="btn btn-sm btn-outline--primary updateBtn"
                                            data-id="{{ $item->id }}" 
                                            data-basic_salary="{{ getAmount($item->basic_salary) }}"
                                            data-allowances="{{ getAmount($item->allowances) }}"
                                            data-deductions="{{ getAmount($item->deductions) }}"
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
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) ?? 'No payroll records found' }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($payrolls->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($payrolls) }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Payroll')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.hrm.payroll.store') }}" method="POST">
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
                        <label>@lang('Month') (YYYY-MM)</label>
                        <input type="month" class="form-control" name="month" required value="{{ date('Y-m') }}">
                    </div>
                    <div class="form-group">
                        <label>@lang('Basic Salary')</label>
                        <input type="number" step="any" class="form-control" name="basic_salary" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Allowances')</label>
                                <input type="number" step="any" class="form-control" name="allowances" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Deductions')</label>
                                <input type="number" step="any" class="form-control" name="deductions" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="0">@lang('Pending')</option>
                            <option value="1">@lang('Paid')</option>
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
                <h5 class="modal-title">@lang('Update Payroll')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Basic Salary')</label>
                        <input type="number" step="any" class="form-control" name="basic_salary" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Allowances')</label>
                                <input type="number" step="any" class="form-control" name="allowances" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Deductions')</label>
                                <input type="number" step="any" class="form-control" name="deductions" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>@lang('Status')</label>
                        <select name="status" class="form-control" required>
                            <option value="0">@lang('Pending')</option>
                            <option value="1">@lang('Paid')</option>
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
                <h5 class="modal-title">@lang('Delete Payroll')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete this payroll record?')</p>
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
            var basic_salary = $(this).data('basic_salary');
            var allowances = $(this).data('allowances');
            var deductions = $(this).data('deductions');
            var status = $(this).data('status');
            var note = $(this).data('note');

            modal.find('input[name=basic_salary]').val(basic_salary);
            modal.find('input[name=allowances]').val(allowances);
            modal.find('input[name=deductions]').val(deductions);
            modal.find('select[name=status]').val(status);
            modal.find('textarea[name=note]').val(note);
            
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.payroll.update', ':id') }}";
            form.attr('action', action.replace(':id', id));

            modal.modal('show');
        });

        $('.deleteBtn').on('click', function () {
            var modal = $('#deleteModal');
            var id = $(this).data('id');
            var form = modal.find('form');
            var action = "{{ route('owner.hrm.payroll.delete', ':id') }}";
            form.attr('action', action.replace(':id', id));
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
