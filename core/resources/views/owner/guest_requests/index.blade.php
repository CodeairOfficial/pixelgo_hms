@extends('owner.layouts.app')

@section('panel')
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm b-radius--10 bg-warning text-white">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="text-white font-weight-bold mb-0" id="livePendingCount">{{ $pendingCount }}</h2>
                    <p class="text-white-50 mb-0 font-weight-bold">@lang('Pending Requests (Needs Attention)')</p>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle">
                    <i class="las la-bell display-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm b-radius--10 bg-primary text-white">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="text-white font-weight-bold mb-0">{{ $inProgressCount }}</h2>
                    <p class="text-white-50 mb-0 font-weight-bold">@lang('In Progress (Staff Dispatched)')</p>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle">
                    <i class="las la-walking display-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm b-radius--10">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 font-weight-bold text-dark">
                    <i class="las la-concierge-bell text-primary me-2"></i>@lang('Live In-Room Guest Service Requests')
                </h5>
                <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                    <i class="las la-sync-alt fa-spin me-1"></i> @lang('Auto-refreshing Live')
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Room No.')</th>
                                <th>@lang('Guest Name')</th>
                                <th>@lang('Service Type')</th>
                                <th>@lang('Notes / Details')</th>
                                <th>@lang('Received At')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody id="guestRequestsTableBody">
                            @forelse($requests as $req)
                            <tr>
                                <td>
                                    <span class="badge bg-dark fs-6 px-3 py-2 rounded-pill font-weight-bold">
                                        @lang('Room') {{ $req->room_number }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $req->guest_name ?? 'Guest' }}</strong>
                                    @if($req->guest_phone)
                                        <br><small class="text-muted"><i class="las la-phone"></i> {{ $req->guest_phone }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info text-white text-capitalize">
                                        {{ str_replace('_', ' ', $req->request_type) }}
                                    </span>
                                </td>
                                <td>{{ $req->notes ?? '-' }}</td>
                                <td>{{ showDateTime($req->created_at, 'd M, Y h:i A') }}</td>
                                <td>
                                    @if($req->status == 'pending')
                                        <span class="badge bg-warning text-dark">@lang('Pending')</span>
                                    @elseif($req->status == 'in_progress')
                                        <span class="badge bg-primary text-white">@lang('In Progress')</span>
                                    @elseif($req->status == 'completed')
                                        <span class="badge bg-success text-white">@lang('Completed')</span>
                                    @else
                                        <span class="badge bg-danger text-white">{{ ucfirst($req->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if($req->status != 'completed')
                                        <form action="{{ route('owner.guest_requests.status', $req->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="in_progress">
                                            <button type="submit" class="btn btn-outline-primary btn-sm" title="@lang('Dispatch Staff')">
                                                <i class="las la-user-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('owner.guest_requests.status', $req->id) }}" method="POST" class="d-inline ms-1">
                                            @csrf
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="@lang('Mark Done')">
                                                <i class="las la-check"></i>
                                            </button>
                                        </form>
                                        @else
                                            <span class="text-success small fw-bold"><i class="las la-check-circle"></i> @lang('Resolved')</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted py-5">
                                    <i class="las la-concierge-bell display-3 text-muted mb-2"></i>
                                    <p class="mb-0">@lang('No active in-room requests right now.')</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($requests->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ paginateLinks($requests) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    // Live Polling every 15 seconds
    setInterval(function() {
        $.get("{{ route('owner.guest_requests.live_api') }}", function(res) {
            if(res && res.status === 'success') {
                $('#livePendingCount').text(res.pending_count);
            }
        });
    }, 15000);
</script>
@endpush
