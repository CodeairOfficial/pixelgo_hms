@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('URL')</th>
                                <th>@lang('Events')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Success/Failed')</th>
                                <th>@lang('Last Delivery')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($webhooks as $webhook)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $webhook->name }}</span>
                                        <br>
                                        <small class="text-muted">{{ $webhook->created_at->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $webhook->url }}">
                                            {{ $webhook->url }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($webhook->events && count($webhook->events) > 0)
                                            <span class="badge badge--primary">
                                                {{ count($webhook->events) }} @lang('events')
                                            </span>
                                        @else
                                            <span class="badge badge--dark">@lang('No events')</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($webhook->is_active)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-success">{{ $webhook->successful_deliveries ?? 0 }}</span> /
                                        <span class="text-danger">{{ $webhook->failed_deliveries ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if($webhook->last_delivery_at)
                                            {{ $webhook->last_delivery_at->format('Y-m-d H:i') }}
                                        @else
                                            <span class="text-muted">@lang('Never')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="button--group">
                                            <a href="{{ route('owner.webhooks.show', $webhook->id) }}" class="btn btn-sm btn-outline--primary">
                                                <i class="las la-eye"></i> @lang('View')
                                            </a>
                                            <a href="{{ route('owner.webhooks.edit', $webhook->id) }}" class="btn btn-sm btn-outline--info">
                                                <i class="las la-edit"></i> @lang('Edit')
                                            </a>
                                            <button class="btn btn-sm btn-outline--danger confirmationBtn" data-question="@lang('Are you sure to delete this webhook?')" data-action="{{ route('owner.webhooks.destroy', $webhook->id) }}">
                                                <i class="las la-trash"></i> @lang('Delete')
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($webhooks->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($webhooks) }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Webhook Modal -->
<div id="createWebhookModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Create New Webhook')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('owner.webhooks.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Webhook Name')</label>
                                <input type="text" class="form-control" name="name" required placeholder="@lang('Enter webhook name')">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Webhook URL')</label>
                                <input type="url" class="form-control" name="url" required placeholder="https://example.com/webhook">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>@lang('Events to Listen')</label>
                        <select class="form-control select2-multi" name="events[]" multiple>
                            <option value="booking.created">@lang('Booking Created')</option>
                            <option value="booking.updated">@lang('Booking Updated')</option>
                            <option value="booking.cancelled">@lang('Booking Cancelled')</option>
                            <option value="payment.received">@lang('Payment Received')</option>
                            <option value="payment.failed">@lang('Payment Failed')</option>
                            <option value="guest.checked_in">@lang('Guest Checked In')</option>
                            <option value="guest.checked_out">@lang('Guest Checked Out')</option>
                            <option value="room.cleaned">@lang('Room Cleaned')</option>
                            <option value="room.maintenance">@lang('Room Maintenance')</option>
                        </select>
                        <small class="text-muted">@lang('Select events that will trigger this webhook')</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Timeout (seconds)')</label>
                                <input type="number" class="form-control" name="timeout" value="30" min="1" max="120">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Retry Count')</label>
                                <input type="number" class="form-control" name="retry_count" value="3" min="0" max="10">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                            @lang('Active')
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Create Webhook')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Test Webhook Modal -->
<div id="testWebhookModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Test Webhook')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form id="testWebhookForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Event to Test')</label>
                        <select class="form-control" name="event" required>
                            <option value="booking.created">@lang('Booking Created')</option>
                            <option value="booking.updated">@lang('Booking Updated')</option>
                            <option value="booking.cancelled">@lang('Booking Cancelled')</option>
                            <option value="payment.received">@lang('Payment Received')</option>
                            <option value="payment.failed">@lang('Payment Failed')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Test Data (JSON)')</label>
                        <textarea class="form-control" name="test_data" rows="5" placeholder='{"booking_id": 123, "guest_name": "John Doe"}'>{"test": true, "timestamp": "{{ now() }}"}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Send Test')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#createWebhookModal">
        <i class="las la-plus"></i> @lang('Add New')
    </button>
    <button class="btn btn-sm btn-outline--success" data-bs-toggle="modal" data-bs-target="#testWebhookModal">
        <i class="las la-vial"></i> @lang('Test Webhook')
    </button>
    <a href="{{ route('owner.webhooks.deliveries') }}" class="btn btn-sm btn-outline--info">
        <i class="las la-history"></i> @lang('Delivery History')
    </a>
@endpush

@push('script')
<script>
    (function($){
        "use strict";
        
        // Initialize select2 for multi-select events
        $('.select2-multi').select2({
            placeholder: "@lang('Select events')",
            allowClear: true
        });
        
        // Test webhook form submission
        $('#testWebhookForm').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            submitBtn.html('<i class="las la-spinner la-spin"></i> @lang("Testing...")');
            submitBtn.prop('disabled', true);
            
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.success) {
                        notify('success', response.message || '@lang("Webhook test sent successfully")');
                        $('#testWebhookModal').modal('hide');
                    } else {
                        notify('error', response.message || '@lang("Failed to send test webhook")');
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON?.message || '@lang("An error occurred")';
                    notify('error', error);
                },
                complete: function() {
                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }
            });
        });
        
        // Set test webhook form action dynamically
        $('.test-webhook-btn').on('click', function() {
            const webhookId = $(this).data('id');
            $('#testWebhookForm').attr('action', `/owner/webhooks/${webhookId}/test`);
        });
        
    })(jQuery);
</script>
@endpush