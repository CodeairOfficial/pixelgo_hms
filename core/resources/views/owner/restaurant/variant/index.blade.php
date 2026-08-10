@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="show-filter mb-3 text-end">
            <button type="button" class="btn btn-outline--primary showFilterBtn btn-sm"><i class="las la-filter"></i> @lang('Filter')</button>
        </div>
        <div class="card responsive-filter-card mb-4" style="display:none;">
            <div class="card-body">
                <form action="">
                    <div class="d-flex flex-wrap gap-4">
                        <div class="flex-grow-1">
                            <label>@lang('Search')</label>
                            <input type="text" name="search" value="{{ request()->search }}" class="form-control" placeholder="@lang('Variant or Item Name')">
                        </div>
                        <div class="flex-grow-1">
                            <label>@lang('Category')</label>
                            <select name="category_id" class="form-control">
                                <option value="">@lang('All Categories')</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(request()->category_id == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-grow-1">
                            <label>@lang('Group')</label>
                            <select name="group_id" class="form-control">
                                <option value="">@lang('All Groups')</option>
                                @foreach($groups as $group)
                                <option value="{{ $group->id }}" @selected(request()->group_id == $group->id)>{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-grow-1">
                            <label>@lang('Item')</label>
                            <select name="item_id" class="form-control">
                                <option value="">@lang('All Items')</option>
                                @foreach($items as $item)
                                <option value="{{ $item->id }}" @selected(request()->item_id == $item->id)>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-grow-1 align-self-end">
                            <button class="btn btn--primary w-100 h-45"><i class="fas fa-filter"></i> @lang('Filter')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Item Name')</th>
                                <th>@lang('Variant Name')</th>
                                <th>@lang('Category') / @lang('Group')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variants as $variant)
                            <tr>
                                <td data-label="@lang('Item Name')"><span class="fw-bold">{{ $variant->item->name }}</span></td>
                                <td data-label="@lang('Variant Name')">{{ $variant->name }}</td>
                                <td data-label="@lang('Category') / @lang('Group')">
                                    <span class="d-block">{{ $variant->item->category->name ?? 'N/A' }}</span>
                                    <span class="text--small text-muted">{{ $variant->item->group->name ?? 'N/A' }}</span>
                                </td>
                                <td data-label="@lang('Price')">{{ showAmount($variant->price) }} {{ __($general->cur_text) }}</td>
                                <td data-label="@lang('Status')">
                                    @if($variant->is_active)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-toggle="modal" data-target="#editModal" data-variant="{{ $variant }}" data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $variant->is_active ? 'btn--warning' : 'btn--success' }}" data-toggle="modal" data-target="#statusModal" data-id="{{ $variant->id }}" data-status="{{ $variant->is_active }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $variant->is_active ? 'eye-slash' : 'eye' }}"></i>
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
            <form action="{{ route('owner.restaurant.variant.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="item_id">@lang('Item')</label>
                        <select name="item_id" id="item_id" class="form-control" required>
                            <option value="">@lang('Select Item')</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <select name="name" id="name" class="form-control" required>
                            <option value="">@lang('Select Variant')</option>
                            @foreach($allowed as $v)
                            <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="input-group-append">
                                <span class="input-group-text">{{ __($general->cur_text) }}</span>
                            </div>
                        </div>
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
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Variant')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_item_id">@lang('Item')</label>
                        <select name="item_id" id="edit_item_id" class="form-control" required>
                            <option value="">@lang('Select Item')</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <select name="name" id="edit_name" class="form-control" required>
                            <option value="">@lang('Select Variant')</option>
                            @foreach($allowed as $v)
                            <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="input-group-append">
                                <span class="input-group-text">{{ __($general->cur_text) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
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
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Update')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn--info box--shadow1" data-bs-toggle="modal" data-bs-target="#generateModal"><i class="las la-magic"></i> @lang('Generate')</button>
<a href="{{ route('owner.restaurant.item.all') }}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="la la-fw la-backward"></i>@lang('Go Back')</a>
<button type="button" class="btn btn-sm btn--primary box--shadow1 text--small" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
@endpush

{{-- Generate Modal --}}
<div class="modal fade" id="generateModal" tabindex="-1" role="dialog" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateModalLabel">@lang('Generate Variants')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.variant.generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">@lang('Select Variants')</h6>
                            <div class="custom-control custom-checkbox mb-3">
                                <input type="checkbox" class="custom-control-input" id="selectAllVariants">
                                <label class="custom-control-label" for="selectAllVariants">@lang('Select All')</label>
                            </div>
                            <div style="max-height: 300px; overflow-y: auto;">
                                @foreach($allowed as $v)
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input variant-checkbox" name="variants[]" value="{{ $v }}" id="variant_{{ Str::slug($v) }}">
                                    <label class="custom-control-label" for="variant_{{ Str::slug($v) }}">{{ $v }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">@lang('Apply to Items Filter')</h6>
                            <div class="form-group">
                                <label>@lang('Categories')</label>
                                <select name="categories[]" class="form-control select2" multiple="multiple">
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">@lang('Leave empty to apply to all categories')</small>
                            </div>
                            <div class="form-group">
                                <label>@lang('Groups')</label>
                                <select name="groups[]" class="form-control select2" multiple="multiple">
                                    @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">@lang('Leave empty to apply to all groups')</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Generate')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
    (function ($) {
        "use strict";

        // Initialize select2 for generate modal
        $('#generateModal .select2').select2({
            dropdownParent: $('#generateModal')
        });

        $('#selectAllVariants').on('change', function () {
            $('.variant-checkbox').prop('checked', $(this).prop('checked'));
        });
        $('.variant-checkbox').on('change', function () {
            if (!$(this).prop('checked')) {
                $('#selectAllVariants').prop('checked', false);
            } else {
                if ($('.variant-checkbox:checked').length === $('.variant-checkbox').length) {
                    $('#selectAllVariants').prop('checked', true);
                }
            }
        });

        $('.edit-btn').on('click', function () {
            var modal = $('#editModal');
            var variant = $(this).data('variant');
            var action = `{{ route('owner.restaurant.variant.save', '') }}/${variant.id}`;

            modal.find('form').attr('action', action);
            modal.find('input[name=price]').val(parseFloat(variant.price).toFixed(2));
            modal.find('select[name=item_id]').val(variant.item_id);
            modal.find('select#edit_name').val(variant.name);
            modal.modal('show');
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var status = $(this).data('status');
            var action = `{{ route('owner.restaurant.variant.status', '') }}/${id}`;

            modal.find('form').attr('action', action);
            modal.find('.modal-body p').text(status ? "@lang('Are you sure to inactive this variant?')" : "@lang('Are you sure to active this variant?')");
            modal.modal('show');
        });

    })(jQuery);
</script>

<script>
    (function ($) {
        "use strict";
        $('.showFilterBtn').on('click', function () {
            $('.responsive-filter-card').slideToggle();
        });
    })(jQuery);
</script>
@endpush
