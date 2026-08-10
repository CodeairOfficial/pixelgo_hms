@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Booking ID')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Gateway')</th>
                                <th>@lang('Transaction ID')</th>
                                <th>@lang('Proof')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td>{{ showDateTime($trx->created_at) }}</td>
                                <td><span class="fw-bold">{{ @$trx->booking->booking_number }}</span></td>
                                <td>{{ showAmount($trx->amount) }} {{ gs('cur_text') }}</td>
                                <td>{{ strtoupper($trx->gateway_name ?? 'N/A') }}</td>
                                <td>{{ $trx->transaction_id ?? 'N/A' }}</td>
                                <td>
                                    @if($trx->payment_proof)
                                        <a href="{{ getImage(getFilePath('payment_proofs').'/'.$trx->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline--info"><i class="la la-image"></i> View</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($trx->status == 'pending')
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @elseif($trx->status == 'completed')
                                        <span class="badge badge--success">@lang('Completed')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Declined')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($trx->status == 'pending')
                                        <button class="btn btn-sm btn-outline--success confirmationBtn" data-action="{{ route('owner.transactions.status', $trx->id) }}" data-question="@lang('Approve this transaction?')">
                                            <i class="la la-check"></i> Approve
                                        </button>
                                        <form action="{{ route('owner.transactions.status', $trx->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="declined">
                                            <button type="submit" class="btn btn-sm btn-outline--danger" onclick="return confirm('Decline this transaction?')">
                                                <i class="la la-times"></i> Decline
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">No Action</span>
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
                @if ($transactions->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($transactions) }}
                </div>
                @endif
            </div>
        </div>
    </div>
    <x-confirmation-modal>
        <input type="hidden" name="status" value="completed">
    </x-confirmation-modal>
@endsection
