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
                                <td><span class="fw-bold">{{ $item->name }}</span></td>
                                <td>{{ $item->category }}</td>
                                <td>{{ $item->volume_ml }}ml ({{ $item->abv_percent }}%)</td>
                                <td>{{ getAmount($item->price) }}</td>
                                <td>
                                    @if($item->stock_quantity > 10)
                                        <span class="badge badge--success">{{ $item->stock_quantity }}</span>
                                    @else
                                        <span class="badge badge--danger">{{ $item->stock_quantity }}</span>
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
                                        data-category="{{ $item->category }}"
                                        data-price="{{ getAmount($item->price) }}"
                                        data-stock="{{ $item->stock_quantity }}"
                                        data-volume="{{ $item->volume_ml }}"
                                        data-abv="{{ $item->abv_percent }}"
                                        data-status="{{ $item->status }}">
                                        <i class="la la-pencil"></i> Edit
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
            <form action="{{ route('owner.features.bar.items.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Beer">Beer</option>
                            <option value="Wine">Wine</option>
                            <option value="Whiskey">Whiskey</option>
                            <option value="Vodka">Vodka</option>
                            <option value="Rum">Rum</option>
                            <option value="Gin">Gin</option>
                            <option value="Tequila">Tequila</option>
                            <option value="Cocktail">Cocktail</option>
                            <option value="Mocktail">Mocktail (Non-Alcoholic)</option>
                            <option value="Soft Drink">Soft Drink</option>
                            <option value="Water">Water</option>
                            <option value="Snacks">Snacks / Starters</option>
                            <option value="Ice Cubes">Ice Cubes</option>
                            <option value="Cigarettes">Cigarettes / Tobacco</option>
                            <option value="Other">Other Extras</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.01" class="form-control" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" class="form-control" name="stock_quantity" required>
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
                                <select class="form-control" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Beer">Beer</option>
                                    <option value="Wine">Wine</option>
                                    <option value="Whiskey">Whiskey</option>
                                    <option value="Vodka">Vodka</option>
                                    <option value="Rum">Rum</option>
                                    <option value="Gin">Gin</option>
                                    <option value="Tequila">Tequila</option>
                                    <option value="Cocktail">Cocktail</option>
                                    <option value="Mocktail">Mocktail (Non-Alcoholic)</option>
                                    <option value="Soft Drink">Soft Drink</option>
                                    <option value="Water">Water</option>
                                    <option value="Snacks">Snacks / Starters</option>
                                    <option value="Ice Cubes">Ice Cubes</option>
                                    <option value="Cigarettes">Cigarettes / Tobacco</option>
                                    <option value="Other">Other Extras</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" step="0.01" class="form-control" name="price" required>
                            </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" class="form-control" name="stock_quantity" required>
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

@endsection

@push('breadcrumb-plugins')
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
            modal.find('input[name=category]').val(data.category);
            modal.find('input[name=price]').val(data.price);
            modal.find('input[name=stock_quantity]').val(data.stock);
            modal.find('input[name=volume_ml]').val(data.volume);
            modal.find('input[name=abv_percent]').val(data.abv);
            
            if(data.status == 1) {
                modal.find('input[name=status]').bootstrapToggle('on');
            } else {
                modal.find('input[name=status]').bootstrapToggle('off');
            }
            
            var formAction = `{{ route('owner.features.bar.items.update', 0) }}`.replace('/0', '/' + data.id);
            $('#editForm').attr('action', formAction);
            
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush