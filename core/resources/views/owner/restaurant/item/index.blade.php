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
                                <th>@lang('Category')</th>
                                <th>@lang('Group')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Variants')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr>
                                <td data-label="@lang('Name')">{{ $item->name }}</td>
                                <td data-label="@lang('Category')">{{ $item->category->name }}</td>
                                <td data-label="@lang('Group')">{{ $item->group?->name ?? '—' }}</td>
                                <td data-label="@lang('Price')">
                                    @php($variants = $itemVariants[$item->id] ?? collect())
                                    @if($variants->count())
                                        @foreach($variants as $variant)
                                            <div>{{ $variant->name }}: {{ showAmount($variant->price) }}</div>
                                        @endforeach
                                    @else
                                        {{ showAmount($item->price) }}
                                    @endif
                                </td>
                                <td data-label="@lang('Status')">
                                    @if($item->is_active)
                                    <span class="text--small badge font-weight-normal badge--success">@lang('Active')</span>
                                    @else
                                    <span class="text--small badge font-weight-normal badge--warning">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Variants')">
                                    @php($names = ($itemVariants[$item->id] ?? collect())->pluck('name')->toArray())
                                    @if(count($names))
                                        {{ implode(', ', $names) }}
                                    @else
                                        <span class="text-muted">@lang('None')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button type="button" class="icon-btn edit-btn" data-toggle="modal" data-target="#editModal" data-item="{{ $item }}" data-variants="{{ implode(',', ($itemVariants[$item->id] ?? collect())->pluck('name')->toArray()) }}" data-variant-prices='@php($map = ($itemVariants[$item->id] ?? collect())->mapWithKeys(function($v){ return [$v->name => (float) $v->price]; })){{ json_encode($map) }}' data-original-title="@lang('Update')">
                                        <i class="la la-pencil"></i>
                                    </button>

                                    <button type="button" class="icon-btn status-btn {{ $item->is_active ? 'btn--warning' : 'btn--success' }}" data-toggle="modal" data-target="#statusModal" data-id="{{ $item->id }}" data-status="{{ $item->is_active }}" data-original-title="@lang('Update Status')">
                                        <i class="la la-{{ $item->is_active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>

                                    <button type="button" class="icon-btn delete-btn btn--danger" data-id="{{ $item->id }}" data-original-title="@lang('Delete')">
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
                {{ paginateLinks($items) }}
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Item')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.item.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">@lang('Name')</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="category">@lang('Category')</label>
                        <select name="category_id" id="category" class="form-control" required>
                            <option value="">@lang('Select Category')</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="group">@lang('Group')</label>
                        <select name="group_id" id="group" class="form-control" required>
                            <option value="">@lang('Select Group')</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" name="has_variants" id="has_variants_add">
                        <label class="custom-control-label" for="has_variants_add">@lang('Has Variation')</label>
                    </div>
                    <div class="form-group" id="priceDivAdd">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="input-group-append">
                                <span class="input-group-text">{{ __($general->cur_text) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" id="variantDivAdd" style="display:none;">
                        <label>@lang('Variants')</label>
                        <div id="variantRowsAdd"></div>
                        <button type="button" class="btn btn--light btn-sm mt-2" id="addVariantRowBtn">@lang('Add Variant')</button>
                        <small class="text-muted d-block mt-1">@lang('Add variants and set price')</small>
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
                <h5 class="modal-title" id="editModalLabel">@lang('Edit Item')</h5>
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
                    <div class="form-group">
                        <label for="category">@lang('Category')</label>
                        <select name="category_id" id="category" class="form-control" required>
                            <option value="">@lang('Select Category')</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="group">@lang('Group')</label>
                        <select name="group_id" id="group" class="form-control" required>
                            <option value="">@lang('Select Group')</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" name="has_variants" id="has_variants_edit">
                        <label class="custom-control-label" for="has_variants_edit">@lang('Has Variation')</label>
                    </div>
                    <div class="form-group" id="priceDivEdit">
                        <label for="price">@lang('Price')</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="price" id="price" required>
                            <div class="input-group-append">
                                <span class="input-group-text">{{ __($general->cur_text) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" id="variantDivEdit" style="display:none;">
                        <label>@lang('Variants')</label>
                        <div id="variantRowsEdit"></div>
                        <button type="button" class="btn btn--light btn-sm mt-2" id="addVariantRowBtnEdit">@lang('Add Variant')</button>
                        <small class="text-muted d-block mt-1">@lang('Add variants and set price')</small>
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
<form action="{{ route('owner.restaurant.seed.default.menu') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn--warning box--shadow1" onclick="return confirm('This will generate default areas, tables, categories, groups, items, and variants. Are you sure?')"><i class="las la-seedling"></i> @lang('Seed Default Data')</button>
</form>
<button type="button" class="btn btn--info box--shadow1" data-bs-toggle="modal" data-bs-target="#generateModal"><i class="las la-magic"></i> @lang('Generate')</button>
<button type="button" class="btn btn--primary box--shadow1" data-toggle="modal" data-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
<form action="{{ route('owner.restaurant.item.all') }}" method="GET" class="form-inline float-sm-right bg--white">
    <div class="input-group has_append">
        <input type="text" name="search" class="form-control" placeholder="@lang('Search by name')" value="{{ request()->search }}">
        <div class="input-group-append">
            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </div>
</form>
@endpush

{{-- Generate Modal --}}
<div class="modal fade" id="generateModal" tabindex="-1" role="dialog" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateModalLabel">@lang('Generate Items')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.item.generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Items to Generate')</label>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="selectAllItems">
                            <label class="custom-control-label" for="selectAllItems">@lang('Select All')</label>
                        </div>
                        <div style="max-height: 400px; overflow-y: auto;">
                            @foreach($predefinedItems as $category => $groups)
                                <div class="mb-3">
                                    <h6 class="font-weight-bold">{{ $category }}</h6>
                                    @foreach($groups as $group => $items)
                                        <div class="ml-3 mb-2">
                                            <strong class="text-muted">{{ $group }}</strong>
                                            <div class="row">
                                                @foreach($items as $item)
                                                    <div class="col-md-4">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input item-checkbox" name="items[]" value="{{ $category }}|{{ $group }}|{{ $item }}" id="item_{{ Str::slug($category . '_' . $group . '_' . $item) }}">
                                                            <label class="custom-control-label" for="item_{{ Str::slug($category . '_' . $group . '_' . $item) }}">{{ $item }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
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

        $('#selectAllItems').on('change', function () {
            $('.item-checkbox').prop('checked', $(this).prop('checked'));
        });
        $('.item-checkbox').on('change', function () {
            if (!$(this).prop('checked')) {
                $('#selectAllItems').prop('checked', false);
            } else {
                if ($('.item-checkbox:checked').length === $('.item-checkbox').length) {
                    $('#selectAllItems').prop('checked', true);
                }
            }
        });

        function variantSelectHtml(selected) {
            var html = '<select class="form-control variant-name-select" name="variants[]" required>';
            html += '<option value="">@lang('Select Variant')</option>';
            @foreach($allowedVariants as $v)
                html += '<option value="{{ $v }}"' + (selected === '{{ $v }}' ? ' selected' : '') + '>{{ $v }}</option>';
            @endforeach
            html += '</select>';
            return html;
        }

        function variantPriceGroupHtml(name, price) {
            var inputName = name ? ('variant_prices[' + name + ']') : '';
            return '<div class="input-group" style="max-width:220px">'
                + '<div class="input-group-prepend"><span class="input-group-text">{{ __($general->cur_text) }}</span></div>'
                + '<input type="text" class="form-control variant-price-input" ' + (inputName ? ('name="' + inputName + '"') : '') + ' value="' + (price || '') + '" placeholder="@lang('Price')">'
                + '</div>';
        }

        function addVariantRow(container, selectedName, price) {
            var row = $('<div class="variant-row d-flex align-items-center mb-2"></div>');
            var select = $(variantSelectHtml(selectedName));
            var priceGroup = $(variantPriceGroupHtml(selectedName, price));
            var removeBtn = $('<button type="button" class="btn btn--danger btn-sm ms-2">&times;</button>');
            row.append(select).append(priceGroup).append(removeBtn);
            $(container).append(row);

            select.on('change', function(){
                var name = $(this).val();
                var input = row.find('.variant-price-input');
                if (name) {
                    input.attr('name', 'variant_prices[' + name + ']');
                } else {
                    input.removeAttr('name');
                }
            });

            removeBtn.on('click', function(){ row.remove(); });
        }

        $('#addVariantRowBtn').on('click', function(){ addVariantRow('#variantRowsAdd'); });
        $('#addVariantRowBtnEdit').on('click', function(){ addVariantRow('#variantRowsEdit'); });

        function toggleVariants(checkboxId, priceDivId, variantDivId) {
            var isChecked = $(checkboxId).is(':checked');
            if (isChecked) {
                $(priceDivId).hide();
                $(priceDivId).find('input').prop('required', false);
                $(variantDivId).show();
            } else {
                $(priceDivId).show();
                $(priceDivId).find('input').prop('required', true);
                $(variantDivId).hide();
            }
        }

        $('#has_variants_add').on('change', function () {
            toggleVariants('#has_variants_add', '#priceDivAdd', '#variantDivAdd');
        });

        $('#has_variants_edit').on('change', function () {
            toggleVariants('#has_variants_edit', '#priceDivEdit', '#variantDivEdit');
        });

        // initialize add modal with one row
        $(document).on('shown.bs.modal', '#addModal', function(){
            var container = $('#variantRowsAdd');
            container.empty();
            addVariantRow('#variantRowsAdd');
            $('#has_variants_add').prop('checked', false).trigger('change');
        });

        $('.edit-btn').on('click', function () {
            var modal = $('#editModal');
            var item = $(this).data('item');
            var action = `{{ route('owner.restaurant.item.save', '') }}/${item.id}`;

            modal.find('form').attr('action', action);
            modal.find('input[name=name]').val(item.name);
            modal.find('select[name=category_id]').val(item.category_id);
            modal.find('select[name=group_id]').val(item.group_id);
            modal.find('input[name=price]').val(parseFloat(item.price).toFixed(2));

            var variantsCsv = $(this).data('variants') || '';
            var hasVariants = item.has_variants == 1 || (variantsCsv.length > 0);

            if (hasVariants) {
                modal.find('#has_variants_edit').prop('checked', true).trigger('change');
            } else {
                modal.find('#has_variants_edit').prop('checked', false).trigger('change');
            }

            var container = $('#variantRowsEdit');
            container.empty();
            var variantsCsv = $(this).data('variants') || '';
            var selected = variantsCsv ? variantsCsv.split(',') : [];
            var prices = {};
            try { prices = JSON.parse($(this).attr('data-variant-prices') || '{}'); } catch(e) {}
            if (selected.length === 0) {
                addVariantRow('#variantRowsEdit');
            } else {
                selected.forEach(function(name){
                    var p = prices[name] !== undefined ? parseFloat(prices[name]).toFixed(2) : '';
                    addVariantRow('#variantRowsEdit', name, p);
                });
            }
            modal.modal('show');
        });

        $('.status-btn').on('click', function () {
            var modal = $('#statusModal');
            var id = $(this).data('id');
            var status = $(this).data('status');
            var action = `{{ route('owner.restaurant.item.status', '') }}/${id}`;

            modal.find('form').attr('action', action);
            modal.find('.modal-body p').text(status ? "@lang('Are you sure to inactive this item?')" : "@lang('Are you sure to active this item?')");
            modal.modal('show');
        });

        $('.add-btn, [data-target="#addModal"]').on('click', function () {
            var el = document.getElementById('addModal');
            if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                new bootstrap.Modal(el).show();
            } else {
                $('#addModal').modal('show');
            }
        });

        $(document).on('click', '.delete-btn', function () {
            var id = $(this).data('id');
            var action = `{{ route('owner.restaurant.item.delete', '') }}/${id}`;
            var modal = $('#confirmationModal');
            modal.find('.question').text("@lang('Are you sure to delete this item?')");
            modal.find('form').attr('action', action);
            modal.modal('show');
        });

    })(jQuery);
</script>
@endpush

@push('style')
<style>
    .input-group .form-control,
    .input-group .input-group-text { height: 42px; }
    .variant-row .form-control { height: 38px; }
</style>
@endpush

@include('components.confirmation-modal')