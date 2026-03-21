@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">Your Hotels</h6>
                <a href="{{ route('owner.hotels.create') }}" class="btn btn--primary">Add New Hotel</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                 <th>Name</th>
                                 <th>Stars</th>
                                 <th>Status</th>
                                 <th>Default</th>
                                 <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hotels as $hotel)
                                <tr>
                                     <td>
                                         {{ $hotel->name }}
                                     </td>
                                     <td>
                                         @php($setting = $hotelSettings[$hotel->id] ?? null)
                                         {{ $setting ? $setting->star_rating . ' Star' : '—' }}
                                     </td>
                                    <td>
                                        <span class="badge {{ $hotel->status ? 'badge--success' : 'badge--danger' }}">{{ $hotel->status ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $hotel->is_default ? 'badge--primary' : 'badge--dark' }}">{{ $hotel->is_default ? 'Default' : '—' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('owner.hotels.edit', $hotel->id) }}" class="btn btn-sm btn-outline--primary">Edit</a>
                                        <form action="{{ route('owner.hotels.toggle.active', $hotel->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline--dark">{{ $hotel->status ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                        <form action="{{ route('owner.hotels.set.default', $hotel->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn--primary">Set Default</button>
                                        </form>
                                        <form action="{{ route('owner.hotels.destroy', $hotel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this hotel?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn--danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No hotels found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
