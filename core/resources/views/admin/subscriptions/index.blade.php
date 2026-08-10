@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Vendor')</th>
                                <th>@lang('Plan')</th>
                                <th>@lang('Mode')</th>
                                <th>@lang('Outlets')</th>
                                <th>@lang('Expiry')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($subscriptions as $sub)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{@$sub->owner->fullname}}</span><br>
                                    <span class="small text-muted">{{@$sub->owner->email}}</span>
                                </td>
                                <td>{{ @$sub->businessPlan->name ?? 'N/A' }}</td>
                                <td>{{ ucfirst($sub->mode) }}</td>
                                <td>{{ $sub->outlets }}</td>
                                <td>
                                    @if($sub->expires_at)
                                        {{ showDateTime($sub->expires_at, 'Y-m-d') }}<br>
                                        <span class="small text-muted">{{ diffForHumans($sub->expires_at) }}</span>
                                    @else
                                        @lang('Lifetime')
                                    @endif
                                </td>
                                <td>
                                    @if($sub->isActive())
                                        <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('Expired')</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline--primary notifyBtn" data-owner_id="{{ $sub->owner_id }}" data-owner_name="{{ @$sub->owner->fullname }}" data-plan="{{ @$sub->businessPlan->name }}" data-expires="{{ $sub->expires_at ? showDateTime($sub->expires_at, 'Y-m-d') : 'Lifetime' }}">
                                        <i class="la la-bell"></i> @lang('Notify')
                                    </button>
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
                @if ($subscriptions->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($subscriptions) }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Assign Plan Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Assign Plan to Vendor')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.subscribers.assign') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Select Vendor')</label>
                            <select name="owner_id" class="form-control select2-basic" required>
                                <option value="" disabled selected>@lang('Select One')</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}">{{ $owner->email }} (ID: {{ $owner->id }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group" id="business_plan_group">
                            <label>@lang('Select Subscription Plan')</label>
                            <select name="business_plan_id" class="form-control" required>
                                <option value="" disabled selected>@lang('Select One')</option>
                                @foreach($businessPlans as $bp)
                                    <option value="{{ $bp->id }}">{{ $bp->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" id="outlets_group">
                            <label>@lang('Number of Outlets')</label>
                            <input type="number" name="outlets" class="form-control" value="1" min="1" required>
                        </div>

                        <div class="form-group">
                            <label>@lang('Expiry Date (Optional)')</label>
                            <input type="date" name="expiry_date" class="form-control">
                            <small class="text-muted">@lang('Leave empty for lifetime access.')</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Assign Plan')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notify Modal -->
    <div class="modal fade" id="notifyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">@lang('Notify Vendor about Subscription')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.subscribers.notify') }}" method="POST">
                    @csrf
                    <input type="hidden" name="owner_id" id="owner_id">
                    <div class="modal-body">
                        <p class="mb-3"><strong>Vendor:</strong> <span id="vendor_name_display"></span></p>
                        <div class="form-group">
                            <label>@lang('Subject')</label>
                            <input type="text" name="subject" class="form-control" id="notify_subject" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Message')</label>
                            <textarea name="message" class="form-control" rows="5" id="notify_message" required></textarea>
                            <small class="text-muted">The vendor will see this message in their dashboard and email.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Send Notification')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#assignModal"><i class="las la-plus"></i> @lang('Assign Plan')</button>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        $('#assignModal').on('shown.bs.modal', function () {
            $(this).find('.select2-basic').select2({
                dropdownParent: $('#assignModal')
            });
        });

        $('.notifyBtn').on('click', function () {
            var modal = $('#notifyModal');
            var data = $(this).data();
            
            $('#owner_id').val(data.owner_id);
            $('#vendor_name_display').text(data.owner_name);
            
            $('#notify_subject').val('Subscription Renewal Reminder: ' + data.plan);
            $('#notify_message').val('Hello ' + data.owner_name + ',\n\nThis is a reminder regarding your subscription for the ' + data.plan + ' plan. Your current subscription expires on ' + data.expires + '.\n\nPlease renew or upgrade your plan from the Subscriptions menu in your dashboard to continue enjoying uninterrupted services.\n\nThank you.');
            
            modal.modal('show');
        });
    })(jQuery);
</script>
@endpush
