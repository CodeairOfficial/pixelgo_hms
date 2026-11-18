@extends('admin.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        @if ($attentionTotal > 0 || $stuckCount > 0)
            <div class="col-md-12">
                <div class="alert alert-danger d-flex justify-content-between align-items-center">
                    <span>
                        <strong>{{ $attentionTotal }} payout{{ $attentionTotal == 1 ? '' : 's' }} need{{ $attentionTotal == 1 ? 's' : '' }} attention</strong>
                        @foreach (['failed' => 'Failed', 'reversed' => 'Reversed', 'send_failed' => 'Send Failed', 'manual_review' => 'Manual Review'] as $status => $label)
                            @if (!empty($attentionCounts[$status]))
                                — {{ $label }}: {{ $attentionCounts[$status] }}
                            @endif
                        @endforeach
                        @if ($stuckCount > 0)
                            — Stuck over 24h: {{ $stuckCount }}
                        @endif
                    </span>
                    <a href="{{ route('admin.payouts.list', ['status' => 'failed']) }}" class="btn btn-sm btn-outline--light">@lang('View Failed')</a>
                </div>
            </div>
        @endif

        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Vendor')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Platform Fee')</th>
                                    <th>@lang('Reference')</th>
                                    <th>@lang('Payout ID')</th>
                                    <th>@lang('UTR')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Attempts')</th>
                                    <th>@lang('Created')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payouts as $payout)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ @$payout->owner->fullname ?? 'Owner #' . $payout->owner_id }}</span>
                                            <br>
                                            <small class="text-muted">{{ @$payout->owner->email }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ showAmount($payout->amount) }}</span>
                                            <br>
                                            <small class="text-muted">{{ $payout->mode }} · {{ $payout->transfer_role }}</small>
                                        </td>
                                        <td>{{ showAmount($payout->platform_fee_retained) }}</td>
                                        <td>
                                            <small>{{ $payout->payment_id ?: '—' }}</small>
                                            <br>
                                            <small class="text-muted">{{ $payout->entity_type }} #{{ $payout->booking_id }}</small>
                                        </td>
                                        <td><small>{{ $payout->payout_id ?: '—' }}</small></td>
                                        <td><small>{{ $payout->utr ?: '—' }}</small></td>
                                        <td>
                                            @php echo $payout->statusBadge @endphp
                                            @if ($payout->last_error && in_array($payout->status, ['failed', 'reversed', 'send_failed', 'manual_review'], true))
                                                <br>
                                                <small class="text--danger">{{ \Illuminate\Support\Str::limit($payout->last_error, 80) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $payout->attempts }}</td>
                                        <td>
                                            {{ showDateTime($payout->created_at) }}<br>{{ diffForHumans($payout->created_at) }}
                                        </td>
                                        <td>
                                            @if (in_array($payout->status, ['failed', 'reversed', 'manual_review'], true))
                                                <form method="POST" action="{{ route('admin.payouts.retry', $payout->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline--primary ms-1" onclick="return confirm('Retry this payout as a new payout row?')">
                                                        <i class="la la-redo"></i> @lang('Retry Payout')
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($payouts->hasPages())
                    <div class="card-footer py-4">
                        @php echo paginateLinks($payouts) @endphp
                    </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <div class="input-group w-auto flex-fill">
        <select class="from-control bg--white" form="searchForm" name="status" id="payoutStatusFilter">
            <option value="">@lang('All Statuses')</option>
            @foreach (['pending', 'queued', 'processing', 'processed', 'reversed', 'failed', 'send_failed', 'manual_review'] as $status)
                <option @selected(request()->status == $status) value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
            @endforeach
        </select>
    </div>

    <div class="input-group w-auto flex-fill">
        <select class="from-control bg--white" form="searchForm" name="owner_id" id="payoutVendorFilter">
            <option value="">@lang('All Vendors')</option>
            @foreach ($vendors as $vendor)
                <option @selected(request()->owner_id == $vendor->id) value="{{ $vendor->id }}">{{ $vendor->fullname }}</option>
            @endforeach
        </select>
    </div>

    <x-search-form dateSearch='yes' placeholder='Payout ID / UTR / Vendor' />
@endpush

@push('script')
    <script>
        "use strict";

        $('#payoutStatusFilter, #payoutVendorFilter').on('change', function() {
            $('#searchForm').submit();
        });
    </script>
@endpush
