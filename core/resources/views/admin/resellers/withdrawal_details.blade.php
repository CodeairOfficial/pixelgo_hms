@extends('admin.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-4 col-md-4 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Withdrawal Information')</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Reseller')
                            <span class="fw-bold"><a href="{{ route('admin.resellers.detail', $withdrawal->reseller_id) }}">{{ $withdrawal->reseller->username }}</a></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Amount')
                            <span class="fw-bold">{{ showAmount($withdrawal->amount) }} {{ gs('cur_text') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Charge')
                            <span class="fw-bold">{{ showAmount($withdrawal->charge) }} {{ gs('cur_text') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('After Charge')
                            <span class="fw-bold">{{ showAmount($withdrawal->amount - $withdrawal->charge) }} {{ gs('cur_text') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @if($withdrawal->status == 1)
                                <span class="badge badge-pill bg--success">@lang('Approved')</span>
                            @elseif($withdrawal->status == 2)
                                <span class="badge badge-pill bg--warning">@lang('Pending')</span>
                            @elseif($withdrawal->status == 3)
                                <span class="badge badge-pill bg--danger">@lang('Rejected')</span>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-8 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Bank Details / Payout Info')</h5>
                    <div class="p-3 bg--light b-radius--5">
                        <p>{{ $withdrawal->details }}</p>
                    </div>

                    @if($withdrawal->status == 2)
                        <div class="mt-30">
                            <button class="btn btn-outline--success ms-1 approveBtn" data-id="{{ $withdrawal->id }}">
                                <i class="las la-check-circle"></i> @lang('Approve')
                            </button>
                            <button class="btn btn-outline--danger ms-1 rejectBtn" data-id="{{ $withdrawal->id }}">
                                <i class="las la-times-circle"></i> @lang('Reject')
                            </button>
                        </div>
                    @endif
                    
                    @if($withdrawal->admin_feedback)
                        <div class="mt-30">
                            <h5 class="text-muted">@lang('Admin Feedback')</h5>
                            <p>{{ $withdrawal->admin_feedback }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- APPROVE MODAL --}}
    <div id="approveModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Approve Withdrawal')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{route('admin.resellers.withdraw.approve', $withdrawal->id)}}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to approve this withdrawal?')</p>
                        <div class="form-group">
                            <label>@lang('Details / Feedback')</label>
                            <textarea name="details" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- REJECT MODAL --}}
    <div id="rejectModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Reject Withdrawal')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{route('admin.resellers.withdraw.reject', $withdrawal->id)}}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>@lang('Are you sure to reject this withdrawal? The balance will be refunded to the reseller.')</p>
                        <div class="form-group">
                            <label>@lang('Reason of Rejection')</label>
                            <textarea name="details" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('.approveBtn').on('click', function() {
            var modal = $('#approveModal');
            modal.modal('show');
        });

        $('.rejectBtn').on('click', function() {
            var modal = $('#rejectModal');
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
