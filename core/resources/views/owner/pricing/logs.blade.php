@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-history"></i> Pricing Logs
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="las la-filter"></i> Filter Logs
                        </button>
                        <a href="{{ route('owner.pricing.dashboard') }}" class="btn btn-dark btn-sm">
                            <i class="las la-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($logs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Room Type</th>
                                        <th>Booking Type</th>
                                        <th>Base Price</th>
                                        <th>Final Price</th>
                                        <th>Adjustment</th>
                                        <th>Rules Applied</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logs as $log)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold">{{ $log->created_at->format('M d, Y') }}</span>
                                                    <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($log->roomType)
                                                    <span class="badge bg-info">{{ $log->roomType->name }}</span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($log->booking_type) }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ showAmount($log->base_price) }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">{{ showAmount($log->final_price) }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $adjustment = $log->final_price - $log->base_price;
                                                @endphp
                                                @if($adjustment > 0)
                                                    <span class="text-success">+{{ showAmount($adjustment) }}</span>
                                                @elseif($adjustment < 0)
                                                    <span class="text-danger">{{ showAmount($adjustment) }}</span>
                                                @else
                                                    <span class="text-muted">{{ showAmount(0) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($log->applied_rules && count($log->applied_rules) > 0)
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach($log->applied_rules as $rule)
                                                            @if(isset($rule['type']))
                                                                @php
                                                                    $badgeClass = match($rule['type']) {
                                                                        'seasonal' => 'bg-primary',
                                                                        'demand' => 'bg-success',
                                                                        'discount' => 'bg-warning',
                                                                        'corporate' => 'bg-info',
                                                                        default => 'bg-secondary'
                                                                    };
                                                                @endphp
                                                                <span class="badge {{ $badgeClass }} small">{{ ucfirst($rule['type']) }}</span>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted small">No rules</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-dark" onclick="viewLogDetails({{ $log->id }})" data-bs-toggle="tooltip" title="View Details">
                                    <i class="las la-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-dark" onclick="revertChange({{ $log->id }})" data-bs-toggle="tooltip" title="Revert Change">
                                    <i class="las la-undo"></i>
                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $logs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="las la-history display-1 text-muted"></i>
                            </div>
                            <h5 class="text-muted">No Pricing Logs Found</h5>
                            <p class="text-muted">Pricing logs will appear here when bookings are made with pricing calculations.</p>
                            <a href="{{ route('owner.pricing.dashboard') }}" class="btn btn-primary">
                                <i class="las la-arrow-left"></i> Back to Pricing Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Filter Pricing Logs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('owner.pricing.logs') }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select" name="room_type_id">
                                <option value="">All Room Types</option>
                                @foreach($roomTypes as $roomType)
                                    <option value="{{ $roomType->id }}" {{ request('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                        {{ $roomType->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Booking Type</label>
                            <select class="form-select" name="booking_type">
                                <option value="">All Types</option>
                                <option value="daily" {{ request('booking_type') == 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="hourly" {{ request('booking_type') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                <option value="monthly" {{ request('booking_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a href="{{ route('owner.pricing.logs') }}" class="btn btn-dark">Clear Filters</a>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Log Details Modal -->
    <div class="modal fade" id="logDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pricing Log Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="logDetailsContent">
                    <div class="text-center py-3">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
        function viewLogDetails(logId) {
            // Reset modal content
            const contentDiv = document.getElementById('logDetailsContent');
            contentDiv.innerHTML = `
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            // Fetch actual log details via AJAX
            $.ajax({
                url: `{{ url('owner/pricing/logs/details') }}/${logId}`,
                type: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        let html = `<div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Rule Type')</th>
                                                    <th>@lang('Name')</th>
                                                    <th>@lang('Effect')</th>
                                                </tr>
                                            </thead>
                                            <tbody>`;
                        
                        if (response.rules && response.rules.length > 0) {
                            response.rules.forEach(rule => {
                                html += `<tr>
                                            <td><span class="badge badge--primary">${rule.type || 'N/A'}</span></td>
                                            <td>${rule.name || 'Unknown Rule'}</td>
                                            <td>${rule.effect || '-'}</td>
                                         </tr>`;
                            });
                        } else {
                            html += `<tr><td colspan="3" class="text-center text-muted">@lang('No specific rules applied. Base price used.')</td></tr>`;
                        }
                        
                        html += `</tbody></table></div>`;
                        
                        html += `<div class="mt-3">
                                    <strong>@lang('Final Calculation'):</strong>
                                    <p class="mb-0 text-success" style="font-size: 1.2rem;">${response.log.final_price}</p>
                                 </div>`;
                                 
                        contentDiv.innerHTML = html;
                    } else {
                        contentDiv.innerHTML = `<div class="alert alert-danger">@lang('Failed to load log details.')</div>`;
                    }
                },
                error: function(xhr) {
                    contentDiv.innerHTML = `<div class="alert alert-danger">@lang('An error occurred while fetching data.')</div>`;
                }
            });
        }
    </script>
@endpush