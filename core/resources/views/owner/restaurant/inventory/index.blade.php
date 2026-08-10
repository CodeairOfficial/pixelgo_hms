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
                                <th>@lang('Date')</th>
                                <th>@lang('Type')</th>
                                <th>@lang('Item')</th>
                                <th>@lang('Quantity')</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventories as $inventory)
                            <tr>
                                <td data-label="@lang('Date')">{{ showDateTime($inventory->created_at, 'd M, Y') }}</td>
                                <td data-label="@lang('Type')">
                                    @if($inventory->type === 'purchase')
                                    <span class="badge badge--success">@lang('Purchase')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Sale')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Item')">{{ $inventory->inventoryItem->name }}</td>
                                <td data-label="@lang('Quantity')">{{ $inventory->qty }} {{ $inventory->inventoryItem->unit }}</td>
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
                {{ paginateLinks($inventories) }}
            </div>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">@lang('Add Inventory')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.inventory.movement.save') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type">@lang('Type')</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="purchase">@lang('Purchase')</option>
                            <option value="sale">@lang('Sale')</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="item">@lang('Item')</label>
                        <select name="item_id" id="item" class="form-control" required>
                            <option value="">@lang('Select Item')</option>
                            @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantity">@lang('Quantity')</label>
                        <input type="number" step="any" class="form-control" name="quantity" id="quantity" required>
                    </div>

                    
                </div>
                <div class="modal-footer">
                    
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--primary box--shadow1 text--small" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa fa-fw fa-plus"></i>@lang('Add New')</button>
@endpush