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
                                <th>Package Name</th>
                                <th>Venue</th>
                                <th>Price</th>
                                <th>Includes</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packages as $package)
                            <tr>
                                <td><span class="fw-bold">{{ $package->name }}</span></td>
                                <td>{{ $package->venue->name ?? 'N/A' }}</td>
                                <td>{{ getAmount($package->price) }}</td>
                                <td>
                                    @if($package->includes_catering) <span class="badge badge--success">Catering</span> @endif
                                    @if($package->includes_decoration) <span class="badge badge--info">Decor</span> @endif
                                </td>
                                <td>
                                    @if($package->status == 1)
                                        <span class="badge badge--success">Active</span>
                                    @else
                                        <span class="badge badge--danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('owner.features.events.packages.edit', $package->id) }}" class="btn btn-sm btn-outline--primary">
                                        <i class="la la-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No packages found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($packages->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($packages) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.packages.create') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-plus"></i>Add Package
    </a>
@endpush