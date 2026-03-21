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
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($areas as $area)
                            <tr>
                                <td data-label="@lang('Name')">{{ $area->name }}</td>
                                <td data-label="@lang('Status')">
                                    @if($area->is_active)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-toggle="modal" data-target="#editModal" data-area="{{ $area }}" data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $area->is_active ? 'btn--warning' : 'btn--success' }}" data-toggle="modal" data-target="#statusModal" data-id="{{ $area->id }}" data-status="{{ $area->is_active }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $area->is_active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>

                                    <button type="button" class="icon-btn delete-btn btn--danger" data-id="{{ $area->id }}" data-original-title="@lang('Delete')">
                                        <i class="la la-trash"></i>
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
                {{ paginateLinks($areas) }}
            </div>
        </div>
    </div>
</div>

{{-- Generate Modal --}}
<div class="modal fade" id="generateModal" tabindex="-1" role="dialog" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateModalLabel">@lang('Generate Areas')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.area.generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="selectAllAreas">
                            <input type="checkbox" id="selectAllAreas"> @lang('Select All')
                        </label>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            @foreach($predefinedAreas as $area)
                            <div class="col-md-6">
                                <label>
                                    <input type="checkbox" name="areas[]" value="{{ $area }}" class="area-checkbox"> {{ $area }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Generate')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Area')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.area.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                
                <button type="submit" class="btn btn--primary">@lang('Save')</button>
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
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Area')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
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
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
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
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to update the status?')</p>
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--info box--shadow1 text--small generate-btn" data-bs-toggle="modal" data-bs-target="#generateModal"><i class="fa fa-fw fa-magic"></i>@lang('Generate')</button>
<button type="button" class="btn btn-sm btn--primary box--shadow1 text--small add-btn" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('.edit-btn').on('click', function () {
            var modal = $('#editModal');
            var area = $(this).data('area');
            var action = `{{ route('owner.restaurant.area.save', '') }}/${area.id}`;

            modal.find('form').attr('action', action);
            modal.find('input[name=name]').val(area.name);
            modal.modal('show');
        });

        $('.add-btn').on('click', function () {
            var el = document.getElementById('addModal');
            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                new bootstrap.Modal(el).show();
            } else {
                $('#addModal').modal('show');
            }
        });

        $('.generate-btn').on('click', function () {
            var el = document.getElementById('generateModal');
            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                new bootstrap.Modal(el).show();
            } else {
                $('#generateModal').modal('show');
            }
        });

        $('#selectAllAreas').on('change', function () {
            $('.area-checkbox').prop('checked', $(this).prop('checked'));
        });

        $('.area-checkbox').on('change', function () {
            if ($('.area-checkbox:checked').length == $('.area-checkbox').length) {
                $('#selectAllAreas').prop('checked', true);
            } else {
                $('#selectAllAreas').prop('checked', false);
            }
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var status = $(this).data('status');
            var action = `{{ route('owner.restaurant.area.status', '') }}/${id}`;

            modal.find('form').attr('action', action);
            modal.find('.modal-body p').text(status ? "@lang('Are you sure to inactive this area?')" : "@lang('Are you sure to active this area?')");
            modal.modal('show');
        });

        $(document).on('click', '.delete-btn', function () {
            var id = $(this).data('id');
            var action = `{{ route('owner.restaurant.area.delete', '') }}/${id}`;
            var modal = $('#confirmationModal');
            modal.find('.question').text("@lang('Are you sure to delete this area?')");
            modal.find('form').attr('action', action);
            modal.modal('show');
        });

    })(jQuery);
</script>
@endpush

@include('components.confirmation-modal')