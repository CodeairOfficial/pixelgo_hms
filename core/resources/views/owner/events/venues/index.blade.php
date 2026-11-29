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
                                <th>Capacity</th>
                                <th>Rates (Hourly / Daily)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($venues as $venue)
                            <tr>
                                <td><span class="fw-bold">{{ $venue->name }}</span></td>
                                <td>{{ $venue->capacity }} Guests</td>
                                {{-- event_venues has hourly_price/daily_price (no
                                     hourly_rate/daily_rate, no type column) — the
                                     old names rendered 0.00 rates. --}}
                                <td>{{ showAmount($venue->hourly_price) }} / {{ showAmount($venue->daily_price) }}</td>
                                <td>
                                    @if($venue->status == 1)
                                        <span class="badge badge--success">Active</span>
                                    @else
                                        <span class="badge badge--danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('owner.features.events.venues.edit', $venue->id) }}" class="btn btn-sm btn-outline--primary">
                                        <i class="la la-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No venues found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($venues->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($venues) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.venues.create') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-plus"></i>Add Venue
    </a>
@endpush
