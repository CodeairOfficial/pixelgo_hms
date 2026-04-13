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
                                <th>@lang('Item')</th>
                                <th>@lang('Variant (Peg/Size)')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variants as $variant)
                            <tr>
                                <td data-label="@lang('Item')"><span class="fw-bold">{{ $variant->item->name ?? 'N/A' }}</span></td>
                                <td data-label="@lang('Variant')">{{ $variant->name }}</td>
                                <td data-label="@lang('Price')">{{ showAmount($variant->price) }} {{ gs('cur_text') }}</td>
                                <td data-label="@lang('Status')">
                                    @if($variant->status)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-variant="{{ $variant }}" data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $variant->status ? 'btn--warning' : 'btn--success' }}" data-bs-toggle="modal" data-bs-target="#statusModal" data-id="{{ $variant->id }}" data-status="{{ $variant->status }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $variant->status ? 'eye-slash' : 'eye' }}"></i>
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
                {{ paginateLinks($variants) }}
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Variant')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.bar.variants.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="item_id">@lang('Bar Item')</label>
                        <select name="item_id" class="form-control" required>
                            <option value="">@lang('Select Item')</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">@lang('Variant Name') <small>(e.g. 30ml, 60ml, Pitcher)</small></label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="number" step="any" class="form-control" name="price" id="price" required>
                            <span class="input-group-text">{{ gs('cur_text') }}</span>
                        </div>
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
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Variant')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="item_id">@lang('Bar Item')</label>
                        <select name="item_id" class="form-control" required>
                            <option value="">@lang('Select Item')</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">@lang('Variant Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="number" step="any" class="form-control" name="price" id="price" required>
                            <span class="input-group-text">{{ gs('cur_text') }}</span>
                        </div>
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
            var variant = $(this).data('variant');
            var action = `{{ route('owner.bar.variants.update', '') }}/${variant.id}`;

            modal.find('form').attr('action', action);
            modal.find('select[name=item_id]').val(variant.item_id);
            modal.find('input[name=name]').val(variant.name);
            modal.find('input[name=price]').val(parseFloat(variant.price));
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var action = `{{ route('owner.bar.variants.status', '') }}/${id}`;
            modal.find('form').attr('action', action);
        });
    })(jQuery);
</script>
@endpush