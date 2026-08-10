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
                                <th>@lang('Contact')</th>
                                <th>@lang('Phone')</th>
                                <th>@lang('Email')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $s)
                            <tr>
                                <td data-label="@lang('Name')">{{ $s->name }}</td>
                                <td data-label="@lang('Contact')">{{ $s->contact_name }}</td>
                                <td data-label="@lang('Phone')">{{ $s->phone }}</td>
                                <td data-label="@lang('Email')">{{ $s->email }}</td>
                                <td data-label="@lang('Status')">
                                    @if($s->is_active)
                                        <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-supplier='@json($s)' data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>
                                    <button type="button" class="icon-btn status-btn {{ $s->is_active ? 'btn--warning' : 'btn--success' }}" data-id="{{ $s->id }}" data-status="{{ $s->is_active }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $s->is_active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>
                                    <button type="button" class="icon-btn btn--danger delete-btn" data-id="{{ $s->id }}" data-original-title="@lang('Delete')">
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
            <div class="card-footer py-3 d-flex justify-content-end">
                {{ paginateLinks($suppliers) }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--primary add-btn">@lang('Add Supplier')</button>
@endpush

@push('script')
<script>
(function($){
    "use strict";
    $('.add-btn').on('click', function(){
        var el = document.getElementById('addModal');
        if (window.bootstrap && typeof bootstrap.Modal === 'function') {
            new bootstrap.Modal(el).show();
        } else { $('#addModal').modal('show'); }
    });
    $('.edit-btn').on('click', function(){
        var s = $(this).data('supplier');
        var action = `{{ route('owner.restaurant.supplier.save', '') }}/${s.id}`;
        var modal = $('#editModal');
        modal.find('form#editForm').attr('action', action);
        modal.find('input[name=name]').val(s.name);
        modal.find('input[name=contact_name]').val(s.contact_name);
        modal.find('input[name=phone]').val(s.phone);
        modal.find('input[name=email]').val(s.email);
        modal.find('textarea[name=address]').val(s.address);
        var el = document.getElementById('editModal');
        if (window.bootstrap && typeof bootstrap.Modal === 'function') {
            new bootstrap.Modal(el).show();
        } else { $('#editModal').modal('show'); }
    });

    $('.status-btn').on('click', function(){
        var id = $(this).data('id');
        var status = $(this).data('status');
        var action = `{{ route('owner.restaurant.supplier.status', '') }}/${id}`;
        var modal = $('#statusModal');
        modal.find('form').attr('action', action);
        modal.find('.modal-body p').text(status ? "@lang('Are you sure to inactive this supplier?')" : "@lang('Are you sure to active this supplier?')");
        var el = document.getElementById('statusModal');
        if (window.bootstrap && typeof bootstrap.Modal === 'function') { new bootstrap.Modal(el).show(); } else { $('#statusModal').modal('show'); }
    });

    $('.delete-btn').on('click', function(){
        var id = $(this).data('id');
        var action = `{{ route('owner.restaurant.supplier.delete', '') }}/${id}`;
        var modal = $('#deleteModal');
        modal.find('form').attr('action', action);
        var el = document.getElementById('deleteModal');
        if (window.bootstrap && typeof bootstrap.Modal === 'function') { new bootstrap.Modal(el).show(); } else { $('#deleteModal').modal('show'); }
    });
})(jQuery);
</script>
@endpush

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Supplier')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('owner.restaurant.supplier.save') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Name')</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Contact Name')</label>
                        <input type="text" name="contact_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Phone')</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Email')</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Address')</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Status')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to update the status?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
    </div>

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Supplier')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <p>@lang('Are you sure to delete this supplier?')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--danger">@lang('Delete')</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Edit Supplier')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('owner.restaurant.supplier.save', 0) }}" id="editForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Name')</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Contact Name')</label>
                        <input type="text" name="contact_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Phone')</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Email')</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>@lang('Address')</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save Changes')</button>
                </div>
            </form>
        </div>
    </div>
</div>
