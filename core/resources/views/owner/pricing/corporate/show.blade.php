@extends('owner.layouts.app')

@section('panel')
    <div class="row mb-3">
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h4 class="page-title mb-0">
                <i class="las la-handshake"></i> {{ $corporateRate->company_name }}
                @if(!$corporateRate->is_active)
                    <span class="badge bg-secondary">Inactive</span>
                @else
                    @php $status = $corporateRate->getContractStatus(); @endphp
                    @if($status === 'expired')
                        <span class="badge bg-danger">Expired</span>
                    @elseif($status === 'not_started')
                        <span class="badge bg-info">Upcoming</span>
                    @else
                        <span class="badge bg-success">Active</span>
                    @endif
                @endif
            </h4>
            <div>
                <a href="{{ route('owner.pricing.corporate.edit', $corporateRate->id) }}" class="btn btn-primary btn-sm">
                    <i class="las la-edit"></i> Edit
                </a>
                <form action="{{ route('owner.pricing.corporate.duplicate', $corporateRate->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="las la-copy"></i> Duplicate
                    </button>
                </form>
                <form action="{{ route('owner.pricing.corporate.toggle.active', $corporateRate->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm">
                        <i class="las la-power-off"></i> {{ $corporateRate->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <a href="{{ route('owner.pricing.corporate.index') }}" class="btn btn-secondary btn-sm">
                    <i class="las la-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card b-radius--10 mb-3">
                <div class="card-header"><h6 class="mb-0"><i class="las la-building"></i> Company Information</h6></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Company Name</dt>
                        <dd class="col-sm-8">{{ $corporateRate->company_name }}</dd>

                        <dt class="col-sm-4">Contract Number</dt>
                        <dd class="col-sm-8">{{ $corporateRate->contract_number ?: '—' }}</dd>

                        <dt class="col-sm-4">Contact Person</dt>
                        <dd class="col-sm-8">{{ $corporateRate->contact_person ?: '—' }}</dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $corporateRate->company_email ?: '—' }}</dd>

                        <dt class="col-sm-4">Phone</dt>
                        <dd class="col-sm-8">{{ $corporateRate->company_phone ?: '—' }}</dd>

                        <dt class="col-sm-4">Address</dt>
                        <dd class="col-sm-8">{{ $corporateRate->company_address ?: '—' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card b-radius--10 mb-3">
                <div class="card-header"><h6 class="mb-0"><i class="las la-dollar-sign"></i> Rate Configuration</h6></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Room Type</dt>
                        <dd class="col-sm-8">{{ $corporateRate->roomType->name ?? 'All Room Types' }}</dd>

                        <dt class="col-sm-4">Rate Type</dt>
                        <dd class="col-sm-8">
                            @if($corporateRate->rate_type === 'percentage_discount')
                                <span class="badge bg-info">Percentage Discount</span>
                            @elseif($corporateRate->rate_type === 'fixed_discount')
                                <span class="badge bg-warning text-dark">Fixed Amount Discount</span>
                            @else
                                <span class="badge bg-success">Fixed Negotiated Rate</span>
                            @endif
                        </dd>

                        @if($corporateRate->rate_type === 'percentage_discount')
                            <dt class="col-sm-4">Discount</dt>
                            <dd class="col-sm-8"><strong>{{ rtrim(rtrim((string)$corporateRate->discount_percentage, '0'), '.') }}%</strong> off base price</dd>
                        @elseif($corporateRate->rate_type === 'fixed_discount')
                            <dt class="col-sm-4">Discount Amount</dt>
                            <dd class="col-sm-8"><strong>-{{ showAmount($corporateRate->daily_rate) }}</strong> from base price</dd>
                        @else
                            @if($corporateRate->daily_rate)
                                <dt class="col-sm-4">Daily Rate</dt>
                                <dd class="col-sm-8"><strong>{{ showAmount($corporateRate->daily_rate) }}</strong></dd>
                            @endif
                            @if($corporateRate->hourly_rate)
                                <dt class="col-sm-4">Hourly Rate</dt>
                                <dd class="col-sm-8"><strong>{{ showAmount($corporateRate->hourly_rate) }}</strong></dd>
                            @endif
                            @if($corporateRate->monthly_rate)
                                <dt class="col-sm-4">Monthly Rate</dt>
                                <dd class="col-sm-8"><strong>{{ showAmount($corporateRate->monthly_rate) }}</strong></dd>
                            @endif
                        @endif

                        <dt class="col-sm-4">Applicable Booking Types</dt>
                        <dd class="col-sm-8">
                            @if(!empty($corporateRate->applicable_booking_types))
                                @foreach($corporateRate->applicable_booking_types as $t)
                                    <span class="badge bg-light text-dark border">{{ ucfirst($t) }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">All booking types</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Applicable Days</dt>
                        <dd class="col-sm-8">
                            @if(!empty($corporateRate->applicable_days))
                                @foreach($corporateRate->applicable_days as $d)
                                    <span class="badge bg-light text-dark border">{{ ucfirst(substr($d, 0, 3)) }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">All days</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Minimum Nights</dt>
                        <dd class="col-sm-8">{{ $corporateRate->minimum_nights ?: 'No minimum' }}</dd>

                        <dt class="col-sm-4">Minimum Rooms</dt>
                        <dd class="col-sm-8">{{ $corporateRate->minimum_rooms ?: 'No minimum' }}</dd>

                        <dt class="col-sm-4">Requires Approval</dt>
                        <dd class="col-sm-8">{{ $corporateRate->requires_approval ? 'Yes' : 'No' }}</dd>
                    </dl>
                </div>
            </div>

            @if($corporateRate->terms_and_conditions)
                <div class="card b-radius--10 mb-3">
                    <div class="card-header"><h6 class="mb-0"><i class="las la-file-contract"></i> Terms &amp; Conditions</h6></div>
                    <div class="card-body"><p class="mb-0 small">{!! nl2br(e($corporateRate->terms_and_conditions)) !!}</p></div>
                </div>
            @endif

            @if($corporateRate->notes)
                <div class="card b-radius--10 mb-3">
                    <div class="card-header"><h6 class="mb-0"><i class="las la-sticky-note"></i> Internal Notes</h6></div>
                    <div class="card-body"><p class="mb-0 small">{!! nl2br(e($corporateRate->notes)) !!}</p></div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card b-radius--10 mb-3">
                <div class="card-header"><h6 class="mb-0"><i class="las la-calendar-check"></i> Contract Period</h6></div>
                <div class="card-body">
                    <p class="mb-1"><strong>Start:</strong> {{ optional($corporateRate->contract_start_date)->format('M d, Y') ?? 'Open' }}</p>
                    <p class="mb-1"><strong>End:</strong> {{ optional($corporateRate->contract_end_date)->format('M d, Y') ?? 'Open' }}</p>
                    @if($corporateRate->contract_end_date)
                        @php $daysLeft = now()->diffInDays($corporateRate->contract_end_date, false); @endphp
                        @if($daysLeft < 0)
                            <p class="text-danger small mb-0"><i class="las la-exclamation-circle"></i> Expired {{ abs((int)$daysLeft) }} days ago</p>
                        @elseif($daysLeft <= 30)
                            <p class="text-warning small mb-0"><i class="las la-bell"></i> Expiring in {{ (int)$daysLeft }} days</p>
                        @else
                            <p class="text-success small mb-0"><i class="las la-check-circle"></i> {{ (int)$daysLeft }} days remaining</p>
                        @endif
                    @endif
                    <hr>
                    <button type="button" class="btn btn-outline-warning btn-sm w-100" data-bs-toggle="modal" data-bs-target="#renewModal">
                        <i class="las la-redo"></i> Renew Contract
                    </button>
                </div>
            </div>

            <div class="card b-radius--10 mb-3">
                <div class="card-header"><h6 class="mb-0"><i class="las la-calculator"></i> Rate Preview</h6></div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label small mb-1">Base Price</label>
                        <input type="number" id="previewBase" class="form-control form-control-sm" value="100" step="0.01">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Booking Type</label>
                        <select id="previewBookingType" class="form-control form-control-sm">
                            <option value="daily">Daily</option>
                            <option value="hourly">Hourly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-dark btn-sm w-100" onclick="loadPreview()">Calculate</button>
                    <div id="previewResult" class="mt-3"></div>
                </div>
            </div>

            <div class="card b-radius--10 mb-3 text-muted small">
                <div class="card-body">
                    Created: {{ $corporateRate->created_at->format('M d, Y H:i') }}<br>
                    Updated: {{ $corporateRate->updated_at->format('M d, Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Renew Modal --}}
    <div class="modal fade" id="renewModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('owner.pricing.corporate.renew', $corporateRate->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Renew Contract — {{ $corporateRate->company_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Extend by (months) <span class="text-danger">*</span></label>
                            <input type="number" name="extend_months" class="form-control" min="1" max="120" value="12" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Discount % (optional)</label>
                            <input type="number" name="new_discount_percentage" class="form-control" min="0" max="100" step="0.01" value="{{ $corporateRate->discount_percentage }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Daily Rate (optional)</label>
                            <input type="number" name="new_daily_rate" class="form-control" min="0" step="0.01" value="{{ $corporateRate->daily_rate }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Renew</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
<script>
    function loadPreview() {
        const basePrice = parseFloat($('#previewBase').val()) || 0;
        const bookingType = $('#previewBookingType').val();
        const url = "{{ route('owner.pricing.corporate.preview', $corporateRate->id) }}";
        $.get(url, { base_price: basePrice, booking_type: bookingType }, function(res) {
            if (!res || !res.success || !res.data) {
                $('#previewResult').html('<div class="alert alert-danger small mb-0">Failed to load preview.</div>');
                return;
            }
            const d = res.data;
            const corp = parseFloat(d.corporate_price) || 0;
            const base = parseFloat(d.base_price) || basePrice;
            const savings = base - corp;
            $('#previewResult').html(
                '<div class="alert alert-info small mb-0">' +
                '<div>Base: <strong>' + base.toFixed(2) + '</strong></div>' +
                '<div>Corporate: <strong>' + corp.toFixed(2) + '</strong></div>' +
                '<div class="text-' + (savings >= 0 ? 'success' : 'danger') + '">Savings: <strong>' + savings.toFixed(2) + '</strong></div>' +
                '</div>'
            );
        }).fail(function() {
            $('#previewResult').html('<div class="alert alert-danger small mb-0">Failed to load preview.</div>');
        });
    }
</script>
@endpush
