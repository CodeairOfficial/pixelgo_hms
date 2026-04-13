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
                                <th>Item</th>
                                <th>Action</th>
                                <th>Quantity</th>
                                <th>Pre Stock</th>
                                <th>Post Stock</th>
                                <th>Remark</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td><span class="fw-bold">{{ $log->item->name ?? 'N/A' }}</span></td>
                                <td>
                                    @if($log->type == 'add')
                                        <span class="badge badge--success">Add</span>
                                    @else
                                        <span class="badge badge--danger">Subtract</span>
                                    @endif
                                </td>
                                <td>{{ $log->quantity }}</td>
                                <td>{{ $log->pre_stock }}</td>
                                <td>{{ $log->post_stock }}</td>
                                <td>{{ $log->remark ?? 'N/A' }}</td>
                                <td>{{ showDateTime($log->created_at) }}</td>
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
            @if($logs->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($logs) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <x-back route="{{ route('owner.bar.items.index') }}" />
@endpush