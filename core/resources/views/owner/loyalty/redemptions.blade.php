@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3">
    <div class="col-12">
        @php
            $statuses = [
                'pending'   => ['Pending', 'warning'],
                'fulfilled' => ['Fulfilled', 'success'],
                'cancelled' => ['Cancelled', 'danger'],
                'all'       => ['All', 'secondary'],
            ];
        @endphp
        @foreach($statuses as $key => [$label, $color])
            <a href="{{ route('owner.loyalty.redemptions', ['status' => $key]) }}"
               class="btn btn-sm btn--{{ $color }} {{ $status === $key ? '' : 'btn-outline--' . $color }}">
                {{ $label }}
                @if(isset($counts[$key]))
                    <span class="badge bg-light text-dark ms-1">{{ $counts[$key] }}</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Redemption')</th>
                                <th>@lang('User')</th>
                                <th>@lang('Reward')</th>
                                <th>@lang('Points')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Requested')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($redemptions as $r)
                            <tr>
                                <td>#{{ $r->id }} <small class="text-muted d-block">qty {{ $r->quantity }}</small></td>
                                <td>
                                    @if($r->user)
                                        {{ trim(($r->user->firstname ?? '') . ' ' . ($r->user->lastname ?? '')) ?: ('User #' . $r->user_id) }}
                                        <small class="d-block text-muted">{{ $r->user->email ?? '' }}</small>
                                    @else
                                        User #{{ $r->user_id }}
                                    @endif
                                </td>
                                <td>{{ $r->reward->name ?? ('Reward #' . $r->reward_id) }}</td>
                                <td><span class="badge bg--primary">{{ $r->points_used }} pts</span></td>
                                <td>
                                    @switch($r->status)
                                        @case('pending')   <span class="badge badge--warning">@lang('Pending')</span> @break
                                        @case('fulfilled') <span class="badge badge--success">@lang('Fulfilled')</span> @break
                                        @case('cancelled') <span class="badge badge--danger">@lang('Cancelled')</span> @break
                                        @default <span class="badge bg-secondary">{{ ucfirst($r->status) }}</span>
                                    @endswitch
                                </td>
                                <td><small>{{ optional($r->redeemed_at)->format('M d, Y H:i') }}</small></td>
                                <td>
                                    @if($r->status === 'pending')
                                    <div class="button--group">
                                        <button type="button"
                                                class="btn btn-sm btn-outline--success act-redemption"
                                                data-action="{{ route('owner.loyalty.redemptions.fulfill', $r->id) }}"
                                                data-label="@lang('Fulfillment note (optional)')"
                                                data-field="note"
                                                data-bs-toggle="modal" data-bs-target="#actModal">
                                            <i class="las la-check"></i> @lang('Fulfill')
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline--danger act-redemption"
                                                data-action="{{ route('owner.loyalty.redemptions.cancel', $r->id) }}"
                                                data-label="@lang('Reason for cancellation (optional)')"
                                                data-field="reason"
                                                data-bs-toggle="modal" data-bs-target="#actModal">
                                            <i class="las la-times"></i> @lang('Cancel')
                                        </button>
                                    </div>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="100%" class="text-center text-muted">{{ __($emptyMessage) }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($redemptions->hasPages())
            <div class="card-footer py-4">{{ paginateLinks($redemptions) }}</div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="actModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="actForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="actTitle">@lang('Confirm')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label id="actLabel">@lang('Note')</label>
                    <textarea id="actField" class="form-control" name="note" rows="3"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Confirm')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<a href="{{ route('owner.loyalty.index') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-card-giftcard"></i> @lang('Manage Rewards')
</a>
@endpush

@push('script')
<script>
    (function () {
        const form = document.getElementById('actForm');
        const labelEl = document.getElementById('actLabel');
        const fieldEl = document.getElementById('actField');
        document.querySelectorAll('.act-redemption').forEach(btn => {
            btn.addEventListener('click', () => {
                form.action = btn.dataset.action;
                labelEl.textContent = btn.dataset.label;
                fieldEl.name = btn.dataset.field;
                fieldEl.value = '';
            });
        });
    })();
</script>
@endpush
