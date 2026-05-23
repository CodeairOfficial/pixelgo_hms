@extends('owner.layouts.app')

@section('panel')
    <div class="row mb-4">
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center">
            <h4 class="page-title mb-0"><i class="las la-handshake"></i> Corporate Rates</h4>
            <div>
                <button type="button" class="btn btn-outline-info btn-sm me-1" data-bs-toggle="modal" data-bs-target="#expiringModal" onclick="loadExpiring()">
                    <i class="las la-bell"></i> Expiring
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#companiesModal" onclick="loadCompanies()">
                    <i class="las la-list"></i> Companies
                </button>
                <a href="{{ route('owner.pricing.corporate.create') }}" class="btn btn-dark btn-sm">
                    <i class="las la-plus"></i> Add Corporate Rate
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-3" id="statsRow">
        <div class="col-md-3">
            <div class="card b-radius--10 stat-card"><div class="card-body">
                <span class="text-muted small">Total</span>
                <h3 class="mb-0" id="statTotal">—</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card b-radius--10 stat-card"><div class="card-body">
                <span class="text-success small">Active</span>
                <h3 class="mb-0" id="statActive">—</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card b-radius--10 stat-card"><div class="card-body">
                <span class="text-warning small">Expiring in 30 days</span>
                <h3 class="mb-0" id="statExpiring">—</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card b-radius--10 stat-card"><div class="card-body">
                <span class="text-danger small">Expired</span>
                <h3 class="mb-0" id="statExpired">—</h3>
            </div></div>
        </div>
    </div>

    <div class="card b-radius--10">
        <div class="card-header">
            <form method="GET" action="{{ route('owner.pricing.corporate.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">All</option>
                        @foreach(['active' => 'Active', 'inactive' => 'Inactive', 'expired' => 'Expired', 'expiring' => 'Expiring (30d)'] as $val => $label)
                            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small mb-1">Company Name</label>
                    <input type="text" name="company" class="form-control form-control-sm" value="{{ request('company') }}" placeholder="Search by company">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark btn-sm w-100"><i class="las la-filter"></i> Filter</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <form id="bulkForm" action="{{ route('owner.pricing.corporate.bulk.update') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>Company</th>
                                <th>Room Type</th>
                                <th>Rate</th>
                                <th>Contract</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($corporateRates as $rate)
                                <tr>
                                    <td><input type="checkbox" name="corporate_rate_ids[]" value="{{ $rate->id }}" class="row-check"></td>
                                    <td>
                                        <strong>{{ $rate->company_name }}</strong>
                                        @if($rate->contract_number)
                                            <br><span class="small text-muted">Contract: {{ $rate->contract_number }}</span>
                                        @endif
                                        @if($rate->contact_person)
                                            <br><span class="small text-muted"><i class="las la-user"></i> {{ $rate->contact_person }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $rate->roomType->name ?? 'All Types' }}</td>
                                    <td>
                                        @if($rate->rate_type === 'percentage_discount')
                                            <span class="badge bg-info">{{ rtrim(rtrim((string)$rate->discount_percentage, '0'), '.') }}% off</span>
                                        @elseif($rate->rate_type === 'fixed_discount')
                                            <span class="badge bg-warning text-dark">-{{ showAmount($rate->daily_rate) }}</span>
                                        @else
                                            <span class="badge bg-success">Fixed</span>
                                            @if($rate->daily_rate) <br><small>Daily: {{ showAmount($rate->daily_rate) }}</small> @endif
                                            @if($rate->hourly_rate) <br><small>Hourly: {{ showAmount($rate->hourly_rate) }}</small> @endif
                                            @if($rate->monthly_rate) <br><small>Monthly: {{ showAmount($rate->monthly_rate) }}</small> @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($rate->contract_start_date || $rate->contract_end_date)
                                            <small>
                                                {{ optional($rate->contract_start_date)->format('M d, Y') ?? '—' }}<br>
                                                to {{ optional($rate->contract_end_date)->format('M d, Y') ?? '—' }}
                                            </small>
                                        @else
                                            <span class="small text-muted">Open contract</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php $contractStatus = $rate->getContractStatus(); @endphp
                                        @if(!$rate->is_active)
                                            <span class="badge bg-secondary">Inactive</span>
                                        @elseif($contractStatus === 'expired')
                                            <span class="badge bg-danger">Expired</span>
                                        @elseif($contractStatus === 'not_started')
                                            <span class="badge bg-info">Upcoming</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                        @if($rate->requires_approval)
                                            <br><span class="badge bg-warning text-dark mt-1">Approval Req</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('owner.pricing.corporate.show', $rate->id) }}" class="btn btn-sm btn-outline-info" title="View"><i class="las la-eye"></i></a>
                                        <a href="{{ route('owner.pricing.corporate.edit', $rate->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="las la-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="Toggle Active" onclick="toggleActive({{ $rate->id }})"><i class="las la-power-off"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" title="Renew" onclick="openRenewModal({{ $rate->id }}, '{{ e($rate->company_name) }}')"><i class="las la-redo"></i></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Delete" onclick="deleteRate({{ $rate->id }})"><i class="las la-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No corporate rates found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($corporateRates->count())
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <select name="action" class="form-control form-control-sm" style="width:auto">
                                <option value="">Bulk Action</option>
                                <option value="activate">Activate</option>
                                <option value="deactivate">Deactivate</option>
                                <option value="extend_contract">Extend Contract</option>
                                <option value="delete">Delete</option>
                            </select>
                            <input type="number" name="extend_months" min="1" max="120" placeholder="Months" class="form-control form-control-sm" style="width:100px">
                            <button type="submit" class="btn btn-dark btn-sm" onclick="return confirm('Apply bulk action to selected rates?')">Apply</button>
                        </div>
                        <div>{{ $corporateRates->links() }}</div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Renew Modal --}}
    <div class="modal fade" id="renewModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="renewForm" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Renew Contract — <span id="renewCompany"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Extend by (months) <span class="text-danger">*</span></label>
                            <input type="number" name="extend_months" class="form-control" min="1" max="120" value="12" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Discount % (optional)</label>
                            <input type="number" name="new_discount_percentage" class="form-control" min="0" max="100" step="0.01">
                            <small class="text-muted">Leave blank to keep current discount.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Daily Rate (optional)</label>
                            <input type="number" name="new_daily_rate" class="form-control" min="0" step="0.01">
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

    {{-- Expiring Modal --}}
    <div class="modal fade" id="expiringModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Expiring Contracts (Next 30 Days)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="expiringBody">Loading…</div>
            </div>
        </div>
    </div>

    {{-- Companies Modal --}}
    <div class="modal fade" id="companiesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Corporate Clients</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="companiesBody">Loading…</div>
            </div>
        </div>
    </div>

    {{-- Hidden Delete Form --}}
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- Hidden Toggle Form --}}
    <form id="toggleForm" method="POST" style="display:none;">
        @csrf
    </form>
@endsection

@push('script')
<script>
    const corporateRoutes = {
        base: "{{ url('owner/pricing/corporate') }}",
        stats: "{{ route('owner.pricing.corporate.stats') }}",
        expiring: "{{ route('owner.pricing.corporate.expiring') }}",
        companies: "{{ route('owner.pricing.corporate.companies') }}",
    };

    function loadStats() {
        $.get(corporateRoutes.stats, function(res) {
            if (res && res.success && res.data) {
                $('#statTotal').text(res.data.total_rates ?? 0);
                $('#statActive').text(res.data.active_rates ?? 0);
                $('#statExpiring').text(res.data.expiring_soon ?? 0);
                $('#statExpired').text(res.data.expired_rates ?? 0);
            }
        }).fail(function() {
            $('#statTotal,#statActive,#statExpiring,#statExpired').text('—');
        });
    }

    function deleteRate(id) {
        if (!confirm('Delete this corporate rate? This cannot be undone.')) return;
        const form = document.getElementById('deleteForm');
        form.action = corporateRoutes.base + '/' + id;
        form.submit();
    }

    function toggleActive(id) {
        const form = document.getElementById('toggleForm');
        form.action = corporateRoutes.base + '/' + id + '/toggle-active';
        form.submit();
    }

    function openRenewModal(id, companyName) {
        $('#renewCompany').text(companyName);
        $('#renewForm').attr('action', corporateRoutes.base + '/' + id + '/renew');
        $('#renewModal').modal('show');
    }

    function loadExpiring() {
        $('#expiringBody').html('Loading…');
        $.get(corporateRoutes.expiring, { days: 30 }, function(res) {
            if (!res || !res.success || !res.data || res.data.length === 0) {
                $('#expiringBody').html('<p class="text-muted text-center py-3">No contracts expiring in the next 30 days.</p>');
                return;
            }
            let html = '<table class="table table-sm"><thead><tr><th>Company</th><th>Contract End</th><th>Days Left</th><th></th></tr></thead><tbody>';
            res.data.forEach(function(r) {
                const end = r.contract_end_date ? new Date(r.contract_end_date) : null;
                const days = end ? Math.ceil((end - new Date()) / 86400000) : '—';
                const safeName = (r.company_name || '').replace(/'/g, "\\'");
                html += '<tr><td>' + (r.company_name || '—') + '</td><td>' + (r.contract_end_date || '—') + '</td><td>' + days + '</td>';
                html += '<td><button class="btn btn-xs btn-warning" onclick="openRenewModal(' + r.id + ", '" + safeName + "')\">Renew</button></td></tr>";
            });
            html += '</tbody></table>';
            $('#expiringBody').html(html);
        }).fail(function() {
            $('#expiringBody').html('<p class="text-danger text-center py-3">Failed to load.</p>');
        });
    }

    function loadCompanies() {
        $('#companiesBody').html('Loading…');
        $.get(corporateRoutes.companies, function(res) {
            if (!res || !res.success || !res.data || res.data.length === 0) {
                $('#companiesBody').html('<p class="text-muted text-center py-3">No corporate clients yet.</p>');
                return;
            }
            let html = '<table class="table table-sm"><thead><tr><th>Company</th><th>Email</th><th>Phone</th><th>Rates</th><th>Active</th><th>Latest End</th></tr></thead><tbody>';
            res.data.forEach(function(c) {
                html += '<tr><td>' + (c.company_name || '—') + '</td><td>' + (c.company_email || '—') + '</td><td>' + (c.company_phone || '—') + '</td>';
                html += '<td>' + (c.rate_count || 0) + '</td><td>' + (c.active_count || 0) + '</td><td>' + (c.latest_contract_end || '—') + '</td></tr>';
            });
            html += '</tbody></table>';
            $('#companiesBody').html(html);
        }).fail(function() {
            $('#companiesBody').html('<p class="text-danger text-center py-3">Failed to load.</p>');
        });
    }

    $(document).ready(function() {
        loadStats();

        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });

        $('#bulkForm').on('submit', function(e) {
            const action = $('select[name="action"]', this).val();
            if (!action) {
                e.preventDefault();
                iziToast.warning({ message: 'Choose a bulk action first.', position: 'topRight' });
                return false;
            }
            if (!$('.row-check:checked').length) {
                e.preventDefault();
                iziToast.warning({ message: 'Select at least one rate.', position: 'topRight' });
                return false;
            }
            if (action === 'extend_contract') {
                const months = parseInt($('input[name="extend_months"]', this).val());
                if (!months || months < 1) {
                    e.preventDefault();
                    iziToast.warning({ message: 'Enter the number of months to extend.', position: 'topRight' });
                    return false;
                }
            }
        });
    });
</script>
@endpush
