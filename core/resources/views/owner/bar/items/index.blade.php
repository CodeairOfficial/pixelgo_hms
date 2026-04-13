@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Volume & ABV</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $item->name }}</span>
                                    @if($item->is_alcohol) <span class="badge badge--danger ms-1" style="font-size:0.6rem">A</span> @endif
                                </td>
                                <td>{{ $item->barCategory->name ?? 'N/A' }}</td>
                                <td>{{ $item->volume_ml }}ml ({{ $item->abv_percent }}%)</td>
                                <td>{{ getAmount($item->price) }}</td>
                                <td>
                                    @if($item->stock_qty > 10)
                                        <span class="badge badge--success">{{ $item->stock_qty }}</span>
                                    @else
                                        <span class="badge badge--danger">{{ $item->stock_qty }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 1)
                                        <span class="badge badge--success">Active</span>
                                    @else
                                        <span class="badge badge--danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline--primary editBtn" 
                                        data-id="{{ $item->id }}" 
                                        data-name="{{ $item->name }}"
                                        data-category="{{ $item->category_id }}"
                                        data-is_alcohol="{{ $item->is_alcohol }}"
                                        data-price="{{ getAmount($item->price) }}"
                                        data-stock="{{ $item->stock_qty }}"
                                        data-volume="{{ $item->volume_ml }}"
                                        data-abv="{{ $item->abv_percent }}"
                                        data-status="{{ $item->status }}"
                                        data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="la la-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-outline--success addStockBtn"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-stock="{{ $item->stock_qty }}"
                                        data-bs-toggle="modal" data-bs-target="#addStockModal">
                                        <i class="la la-plus"></i> Stock
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No items found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($items->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($items) }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Bar Item</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.bar.items.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select class="form-control" name="is_alcohol" required>
                            <option value="1">Alcoholic</option>
                            <option value="0">Non-Alcoholic</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.01" class="form-control" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" class="form-control" name="stock_qty" required>
                    </div>
                    <div class="form-group">
                        <label>Volume (ml)</label>
                        <input type="number" class="form-control" name="volume_ml">
                    </div>
                    <div class="form-group">
                        <label>ABV (%)</label>
                        <input type="number" step="0.1" class="form-control" name="abv_percent">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                            data-toggle="toggle" data-on="Active" data-off="Inactive" name="status" checked>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100 h-45">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Bar Item</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST" id="editForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select class="form-control" name="is_alcohol" required>
                            <option value="1">Alcoholic</option>
                            <option value="0">Non-Alcoholic</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.01" class="form-control" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" class="form-control" name="stock_qty" required>
                    </div>
                    <div class="form-group">
                        <label>Volume (ml)</label>
                        <input type="number" class="form-control" name="volume_ml">
                    </div>
                    <div class="form-group">
                        <label>ABV (%)</label>
                        <input type="number" step="0.1" class="form-control" name="abv_percent">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                            data-toggle="toggle" data-on="Active" data-off="Inactive" name="status">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100 h-45">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Stock Modal --}}
<div id="addStockModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Inventory Stock</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST" id="stockForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" class="form-control" name="item_name" readonly>
                    </div>
                    <div class="form-group">
                        <label>Current Stock</label>
                        <input type="text" class="form-control" name="current_stock" readonly>
                    </div>
                    <div class="form-group">
                        <label>Action</label>
                        <select class="form-control" name="type" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Remark (Optional)</label>
                        <input type="text" class="form-control" name="remark">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100 h-45">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('breadcrumb-plugins')
    <form action="{{ route('owner.bar.items.seed') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn--warning box--shadow1" onclick="return confirm('This will generate 20 tables and a full Indian bar menu. Are you sure?')">
            <i class="las la-seedling"></i> Seed Bar Data
        </button>
    </form>
    <a href="{{ route('owner.bar.items.stock.logs') }}" class="btn btn-sm btn-outline--dark">
        <i class="las la-list"></i> Stock Logs
    </a>
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="las la-plus"></i> Add Item
    </button>
@endpush

@push('script')
<script>
    (function($){
        "use strict";
        $('.editBtn').on('click', function() {
            var modal = $('#editModal');
            var data = $(this).data();
            
            modal.find('input[name=name]').val(data.name);
            modal.find('select[name=category_id]').val(data.category);
            modal.find('select[name=is_alcohol]').val(data.is_alcohol);
            modal.find('input[name=price]').val(data.price);
            modal.find('input[name=stock_qty]').val(data.stock);
            modal.find('input[name=volume_ml]').val(data.volume);
            modal.find('input[name=abv_percent]').val(data.abv);
            
            if(data.status == 1) {
                modal.find('input[name=status]').bootstrapToggle('on');
            } else {
                modal.find('input[name=status]').bootstrapToggle('off');
            }
            
            var formAction = `{{ route('owner.bar.items.update', 0) }}`.replace('/0', '/' + data.id);
            $('#editForm').attr('action', formAction);
            
            modal.modal('show');
        });

        $('.addStockBtn').on('click', function() {
            var modal = $('#addStockModal');
            var data = $(this).data();
            
            modal.find('input[name=item_name]').val(data.name);
            modal.find('input[name=current_stock]').val(data.stock);
            modal.find('input[name=quantity]').val('');
            modal.find('input[name=remark]').val('');
            
            var formAction = `{{ route('owner.bar.items.add.stock', 0) }}`.replace('/0', '/' + data.id);
            $('#stockForm').attr('action', formAction);
            
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush