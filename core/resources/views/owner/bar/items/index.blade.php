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
@endsection