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
                                <th>@lang('Report Name')</th>
                                <th>@lang('Type')</th>
                                <th>@lang('Schedule')</th>
                                <th>@lang('Last Generated')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                <tr>
                                    <td data-label="@lang('Report Name')">
                                        <strong>{{ __($report->name) }}</strong>
                                        @if($report->description)
                                            <br>
                                            <small class="text-muted">{{ __($report->description) }}</small>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Type')">
                                        <span class="badge badge--{{ $report->type === 'financial' ? 'success' : ($report->type === 'operational' ? 'primary' : 'info') }}">
                                            {{ __(ucfirst($report->type)) }}
                                        </span>
                                    </td>
                                    <td data-label="@lang('Schedule')">
                                        @if($report->schedule_type === 'manual')
                                            <span class="badge badge--warning">@lang('Manual')</span>
                                        @else
                                            <span class="badge badge--success">{{ __(ucfirst($report->schedule_type)) }}</span>
                                            @if($report->schedule_type === 'daily')
                                                <br><small>@lang('Every day')</small>
                                            @elseif($report->schedule_type === 'weekly')
                                                <br><small>@lang('Every week')</small>
                                            @elseif($report->schedule_type === 'monthly')
                                                <br><small>@lang('Every month')</small>
                                            @endif
                                        @endif
                                    </td>
                                    <td data-label="@lang('Last Generated')">
                                        @if($report->last_generated_at)
                                            {{ showDateTime($report->last_generated_at) }}
                                            <br>
                                            <small class="text-muted">{{ diffForHumans($report->last_generated_at) }}</small>
                                        @else
                                            <span class="text-muted">@lang('Never')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Status')">
                                        @if($report->is_active)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <div class="button--group">
                                            <a href="{{ route('owner.custom_reports.generate', $report->id) }}" 
                                               class="btn btn-sm btn-outline--primary" 
                                               title="@lang('Generate Report')">
                                                <i class="las la-file-download"></i>
                                            </a>
                                            <a href="{{ route('owner.custom_reports.edit', $report->id) }}" 
                                               class="btn btn-sm btn-outline--info" 
                                               title="@lang('Edit')">
                                                <i class="las la-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline--{{ $report->is_active ? 'danger' : 'success' }} toggle-status"
                                                    data-id="{{ $report->id }}"
                                                    data-status="{{ $report->is_active ? 0 : 1 }}"
                                                    title="{{ $report->is_active ? __('Deactivate') : __('Activate') }}">
                                                <i class="las la-{{ $report->is_active ? 'ban' : 'check-circle' }}"></i>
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
            @if($reports->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($reports) }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Report Modal -->
<div class="modal fade" id="createReportModal" tabindex="-1" role="dialog" aria-labelledby="createReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createReportModalLabel">@lang('Create Custom Report')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('owner.custom_reports.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Report Name')</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Report Type')</label>
                                <select class="form-control" name="type" required>
                                    <option value="financial">@lang('Financial')</option>
                                    <option value="operational">@lang('Operational')</option>
                                    <option value="analytical">@lang('Analytical')</option>
                                    <option value="compliance">@lang('Compliance')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Schedule Type')</label>
                                <select class="form-control" name="schedule_type" required>
                                    <option value="manual">@lang('Manual')</option>
                                    <option value="daily">@lang('Daily')</option>
                                    <option value="weekly">@lang('Weekly')</option>
                                    <option value="monthly">@lang('Monthly')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Format')</label>
                                <select class="form-control" name="format" required>
                                    <option value="pdf">@lang('PDF')</option>
                                    <option value="excel">@lang('Excel')</option>
                                    <option value="csv">@lang('CSV')</option>
                                    <option value="html">@lang('HTML')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Description')</label>
                                <textarea class="form-control" name="description" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Filters')</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">@lang('Date Range')</label>
                                        <select class="form-control" name="date_range">
                                            <option value="today">@lang('Today')</option>
                                            <option value="yesterday">@lang('Yesterday')</option>
                                            <option value="this_week">@lang('This Week')</option>
                                            <option value="last_week">@lang('Last Week')</option>
                                            <option value="this_month">@lang('This Month')</option>
                                            <option value="last_month">@lang('Last Month')</option>
                                            <option value="this_year">@lang('This Year')</option>
                                            <option value="custom">@lang('Custom')</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">@lang('Business Model')</label>
                                        <select class="form-control" name="business_model">
                                            <option value="">@lang('All')</option>
                                            <option value="hotel">@lang('Hotel')</option>
                                            <option value="restaurant">@lang('Restaurant')</option>
                                            <option value="bar">@lang('Bar')</option>
                                            <option value="banquet">@lang('Banquet')</option>
                                            <option value="resort">@lang('Resort')</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">@lang('Outlet')</label>
                                        <select class="form-control" name="outlet_id">
                                            <option value="">@lang('All Outlets')</option>
                                            @foreach($outlets as $outlet)
                                                <option value="{{ $outlet->id }}">{{ $outlet->display_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Columns to Include')</label>
                                <div class="row">
                                    @foreach($availableColumns as $column)
                                        <div class="col-md-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="columns[]" value="{{ $column['key'] }}" id="column_{{ $column['key'] }}" checked>
                                                <label class="form-check-label" for="column_{{ $column['key'] }}">
                                                    {{ __($column['label']) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Create')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quick Generate Modal -->
<div class="modal fade" id="quickGenerateModal" tabindex="-1" role="dialog" aria-labelledby="quickGenerateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickGenerateModalLabel">@lang('Quick Generate Report')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('owner.custom_reports.quick_generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Report Type')</label>
                        <select class="form-control" name="report_type" required>
                            <option value="booking_summary">@lang('Booking Summary')</option>
                            <option value="revenue_report">@lang('Revenue Report')</option>
                            <option value="occupancy_report">@lang('Occupancy Report')</option>
                            <option value="guest_analysis">@lang('Guest Analysis')</option>
                            <option value="staff_performance">@lang('Staff Performance')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Date Range')</label>
                        <select class="form-control" name="date_range" required>
                            <option value="today">@lang('Today')</option>
                            <option value="yesterday">@lang('Yesterday')</option>
                            <option value="this_week">@lang('This Week')</option>
                            <option value="last_week">@lang('Last Week')</option>
                            <option value="this_month">@lang('This Month')</option>
                            <option value="last_month">@lang('Last Month')</option>
                            <option value="this_year">@lang('This Year')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Format')</label>
                        <select class="form-control" name="format" required>
                            <option value="pdf">@lang('PDF')</option>
                            <option value="excel">@lang('Excel')</option>
                            <option value="csv">@lang('CSV')</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--primary">@lang('Generate')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#createReportModal">
        <i class="las la-plus"></i> @lang('Create Custom Report')
    </button>
    <button class="btn btn-sm btn-outline--success" data-bs-toggle="modal" data-bs-target="#quickGenerateModal">
        <i class="las la-bolt"></i> @lang('Quick Generate')
    </button>
@endpush

@push('script')
<script>
    $('.toggle-status').on('click', function() {
        let reportId = $(this).data('id');
        let status = $(this).data('status');
        let button = $(this);
        
        $.ajax({
            url: '{{ route("owner.custom_reports.update", "") }}/' + reportId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                is_active: status
            },
            success: function(response) {
                if (response.success) {
                    notify('success', response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    notify('error', response.message || 'Something went wrong');
                }
            },
            error: function(xhr) {
                notify('error', xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });
    
    // Handle report generation
    $('.generate-report').on('click', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        const button = $(this);
        
        button.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> @lang("Generating...")');
        
        $.ajax({
            url: url,
            type: 'GET',
            xhrFields: {
                responseType: 'blob'
            },
            success: function(blob) {
                // Create download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'report_' + new Date().getTime() + '.pdf';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                
                button.prop('disabled', false).html('<i class="las la-file-download"></i>');
                notify('success', 'Report generated successfully');
            },
            error: function(xhr) {
                button.prop('disabled', false).html('<i class="las la-file-download"></i>');
                notify('error', xhr.responseJSON?.message || 'Failed to generate report');
            }
        });
    });
</script>
@endpush