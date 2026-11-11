@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 mb-4">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="btn-group flex-nowrap mw-100" role="group" style="overflow-x:auto;">
                        <a href="{{ route('admin.demo.requests.index', ['status' => 'all']) }}" class="btn btn-sm gap-2 text-nowrap {{ $status == 'all' ? 'btn--primary' : 'btn--outline-primary' }}">
                            All <span class="badge {{ $status == 'all' ? 'bg--white text--primary' : 'bg--primary text--white' }}">{{ $counts['all'] }}</span>
                        </a>
                        <a href="{{ route('admin.demo.requests.index', ['status' => 'unread']) }}" class="btn btn-sm gap-2 text-nowrap {{ $status == 'unread' ? 'btn--warning' : 'btn--outline-warning' }}">
                            Unread <span class="badge {{ $status == 'unread' ? 'bg--white text--warning' : 'bg--warning text--white' }}">{{ $counts['unread'] }}</span>
                        </a>
                        <a href="{{ route('admin.demo.requests.index', ['status' => 'read']) }}" class="btn btn-sm gap-2 text-nowrap {{ $status == 'read' ? 'btn--info' : 'btn--outline-info' }}">
                            Read <span class="badge {{ $status == 'read' ? 'bg--white text--info' : 'bg--info text--white' }}">{{ $counts['read'] }}</span>
                        </a>
                        <a href="{{ route('admin.demo.requests.index', ['status' => 'replied']) }}" class="btn btn-sm gap-2 text-nowrap {{ $status == 'replied' ? 'btn--success' : 'btn--outline-success' }}">
                            Replied <span class="badge {{ $status == 'replied' ? 'bg--white text--success' : 'bg--success text--white' }}">{{ $counts['replied'] }}</span>
                        </a>
                    </div>

                    <form action="{{ route('admin.demo.requests.index') }}" method="GET" class="d-flex gap-2">
                        @if($status !== 'all')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, phone, property, city..." value="{{ $search }}" style="min-width: 250px;">
                        <button class="btn btn-sm btn--primary text-nowrap" type="submit">Search</button>
                        @if($search)
                            <a href="{{ route('admin.demo.requests.index', ['status' => $status]) }}" class="btn btn-sm btn--danger"><i class="las la-times"></i></a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                        <tr>
                            <th>Lead</th>
                            <th>Property</th>
                            <th>Biggest Pain</th>
                            <th>Requested On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($requests as $item)
                            <tr class="{{ $item->status == 0 ? 'fw-bold bg--light' : '' }}">
                                <td>
                                    <span class="fw-bold">{{ $item->name }}</span><br>
                                    <small><a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->phone) }}">{{ $item->phone }}</a></small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.demo.requests.detail', $item->id) }}" class="text--primary fw-bold">
                                        {{ strLimit($item->property_name ?: 'Property not given', 50) }}
                                    </a>
                                    <br><small class="text--muted">{{ $item->property_type ?: '—' }}{{ $item->city ? ' · ' . $item->city : '' }}</small>
                                </td>
                                <td>
                                    <small>{{ strLimit($item->biggest_pain ?: '—', 60) }}</small>
                                </td>
                                <td>
                                    {{ showDateTime($item->created_at) }}<br>
                                    <small>{{ diffForHumans($item->created_at) }}</small>
                                </td>
                                <td>
                                    @php echo $item->statusBadge; @endphp
                                </td>
                                <td>
                                    <a href="{{ route('admin.demo.requests.detail', $item->id) }}" class="btn btn-sm btn-outline--primary" data-bs-toggle="tooltip" title="View & Reply">
                                        <i class="las la-desktop"></i> Details
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn"
                                            data-action="{{ route('admin.demo.requests.delete', $item->id) }}"
                                            data-question="Are you sure to delete this demo request?"
                                            data-bs-toggle="tooltip" title="Delete">
                                        <i class="las la-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No demo requests found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($requests->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($requests) }}
                </div>
            @endif
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
