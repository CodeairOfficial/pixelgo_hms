@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Capacity')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tables as $table)
                            <tr>
                                <td data-label="@lang('Name')">{{ $table->name }}</td>
                                <td data-label="@lang('Capacity')">{{ $table->capacity }}</td>
                                <td data-label="@lang('Status')">
                                    @if($table->status)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-table="{{ $table }}" data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $table->status ? 'btn--warning' : 'btn--success' }}" data-bs-toggle="modal" data-bs-target="#statusModal" data-id="{{ $table->id }}" data-status="{{ $table->status }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $table->status ? 'eye-slash' : 'eye' }}"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-4">
                {{ paginateLinks($tables) }}
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Table')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.bar.tables.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">@lang('Capacity')</label>
                        <input type="number" class="form-control" name="capacity" id="capacity" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary h-45 w-100">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Table')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">@lang('Capacity')</label>
                        <input type="number" class="form-control" name="capacity" id="capacity" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary h-45 w-100">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Status Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">@lang('Update Status')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to update the status?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--primary box--shadow1 text--small add-btn" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('.edit-btn').on('click', function () {
            var modal = $('#editModal');
            var table = $(this).data('table');
            var action = `{{ route('owner.bar.tables.update', '') }}/${table.id}`;

            modal.find('form').attr('action', action);
            modal.find('input[name=name]').val(table.name);
            modal.find('input[name=capacity]').val(table.capacity);
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var action = `{{ route('owner.bar.tables.status', '') }}/${id}`;
            modal.find('form').attr('action', action);
        });
    })(jQuery);
</script>
@endpush