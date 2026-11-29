@extends('owner.layout')
@section('panel')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Custom Report Builder')</h5>
                <p class="text-muted mb-0">@lang('Create custom reports with dynamic filters, columns, and aggregations')</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Sidebar - Report Configuration -->
                    <div class="col-lg-4 col-xl-3">
                        <div class="sticky-top" style="top: 20px;">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">@lang('Report Configuration')</h6>
                                </div>
                                <div class="card-body">
                                    <form id="reportConfigForm">
                                        @csrf
                                        <input type="hidden" name="hotel_id" value="{{ $hotelId ?? '' }}">
                                        
                                        <!-- Module Selection -->
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Module')</label>
                                            <select class="form-select" name="module" id="moduleSelect" required>
                                                <option value="">@lang('Select Module')</option>
                                                @foreach($modules as $module)
                                                    <option value="{{ $module['value'] }}">{{ $module['label'] }}</option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted module-description"></small>
                                        </div>

                                        <!-- Report Name -->
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Report Name')</label>
                                            <input type="text" class="form-control" name="name" placeholder="e.g., Monthly Revenue Report" required>
                                        </div>

                                        <!-- Description -->
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Description')</label>
                                            <textarea class="form-control" name="description" rows="2" placeholder="Optional description"></textarea>
                                        </div>

                                        <!-- Filters Section -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label mb-0">@lang('Filters')</label>
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="addFilterBtn">
                                                    <i class="las la-plus"></i> @lang('Add')
                                                </button>
                                            </div>
                                            <div id="filtersContainer">
                                                <!-- Filters will be added dynamically -->
                                            </div>
                                        </div>

                                        <!-- Columns Section -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label mb-0">@lang('Columns')</label>
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="addColumnBtn">
                                                    <i class="las la-plus"></i> @lang('Add')
                                                </button>
                                            </div>
                                            <div id="columnsContainer">
                                                <!-- Columns will be added dynamically -->
                                            </div>
                                        </div>

                                        <!-- Sorting -->
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Sorting')</label>
                                            <div class="row g-2">
                                                <div class="col-8">
                                                    <select class="form-select" name="sort_field" id="sortFieldSelect">
                                                        <option value="">@lang('Select field')</option>
                                                    </select>
                                                </div>
                                                <div class="col-4">
                                                    <select class="form-select" name="sort_direction">
                                                        <option value="asc">@lang('ASC')</option>
                                                        <option value="desc">@lang('DESC')</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Grouping -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="enableGrouping">
                                                <label class="form-check-label" for="enableGrouping">
                                                    @lang('Enable Grouping')
                                                </label>
                                            </div>
                                            <div id="groupingFields" class="mt-2" style="display: none;">
                                                <label class="form-label">@lang('Group By')</label>
                                                <select class="form-select" name="group_fields[]" id="groupFieldSelect" multiple>
                                                    <!-- Options will be populated dynamically -->
                                                </select>
                                                <small class="form-text text-muted">@lang('Hold Ctrl/Cmd to select multiple fields')</small>
                                            </div>
                                        </div>

                                        <!-- Aggregations -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="enableAggregations">
                                                <label class="form-check-label" for="enableAggregations">
                                                    @lang('Enable Aggregations')
                                                </label>
                                            </div>
                                            <div id="aggregationFields" class="mt-2" style="display: none;">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-5">
                                                        <select class="form-select" id="aggFieldSelect">
                                                            <option value="">@lang('Select field')</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-5">
                                                        <select class="form-select" id="aggFunctionSelect">
                                                            <option value="sum">@lang('Sum')</option>
                                                            <option value="avg">@lang('Average')</option>
                                                            <option value="min">@lang('Minimum')</option>
                                                            <option value="max">@lang('Maximum')</option>
                                                            <option value="count">@lang('Count')</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-sm btn-primary" id="addAggregationBtn">
                                                            <i class="las la-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div id="aggregationsList">
                                                    <!-- Aggregations will be added here -->
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Chart Options -->
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Chart Type')</label>
                                            <select class="form-select" name="chart_type" id="chartTypeSelect">
                                                <option value="">@lang('No Chart')</option>
                                                @foreach($chartTypes as $chartType)
                                                    <option value="{{ $chartType['value'] }}">{{ $chartType['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="d-flex flex-wrap gap-2">
                                            <button type="button" class="btn btn-primary flex-fill text-nowrap" id="previewReportBtn">
                                                <i class="las la-eye"></i> @lang('Preview')
                                            </button>
                                            <button type="button" class="btn btn-success flex-fill text-nowrap" id="saveReportBtn">
                                                <i class="las la-save"></i> @lang('Save')
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary flex-fill text-nowrap" id="saveTemplateBtn">
                                                <i class="las la-file-alt"></i> @lang('Template')
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Available Templates -->
                            <div class="card border mt-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">@lang('Saved Templates')</h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        @forelse($templates as $template)
                                            <a href="javascript:void(0)" class="list-group-item list-group-item-action template-item" 
                                               data-id="{{ $template->id }}" 
                                               data-name="{{ $template->name }}"
                                               data-module="{{ $template->module }}">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h6 class="mb-0">{{ $template->name }}</h6>
                                                        <small class="text-muted">{{ $template->module }} • {{ $template->description }}</small>
                                                    </div>
                                                    @if($template->is_system)
                                                        <span class="badge bg-info">System</span>
                                                    @endif
                                                </div>
                                            </a>
                                        @empty
                                            <div class="list-group-item text-center text-muted">
                                                @lang('No templates saved yet')
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content - Report Preview & Results -->
                    <div class="col-lg-8 col-xl-9">
                        <!-- Report Preview Area -->
                        <div class="card border mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">@lang('Report Preview')</h6>
                            </div>
                            <div class="card-body">
                                <div id="previewLoading" class="text-center py-5" style="display: none;">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">@lang('Loading...')</span>
                                    </div>
                                    <p class="mt-2">@lang('Generating report preview...')</p>
                                </div>
                                
                                <div id="previewEmpty" class="text-center py-5">
                                    <i class="las la-chart-bar fa-3x text-muted mb-3"></i>
                                    <h5>@lang('No Preview Available')</h5>
                                    <p class="text-muted">@lang('Configure your report and click "Preview Report" to see results')</p>
                                </div>
                                
                                <div id="previewContent" style="display: none;">
                                    <!-- Report Metadata -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="card bg-light">
                                                <div class="card-body py-2">
                                                    <small class="text-muted">@lang('Records')</small>
                                                    <h6 class="mb-0" id="previewRecordCount">0</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card bg-light">
                                                <div class="card-body py-2">
                                                    <small class="text-muted">@lang('Generated')</small>
                                                    <h6 class="mb-0" id="previewGeneratedAt">-</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Data Table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="previewTable">
                                            <thead id="previewTableHead">
                                                <!-- Table headers will be populated dynamically -->
                                            </thead>
                                            <tbody id="previewTableBody">
                                                <!-- Table rows will be populated dynamically -->
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <small class="text-muted" id="previewSummary">@lang('Showing 0 records')</small>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary" id="exportCsvBtn">
                                                <i class="las la-download"></i> @lang('Export CSV')
                                            </button>
                                            <button class="btn btn-sm btn-outline-success" id="exportPdfBtn">
                                                <i class="las la-file-pdf"></i> @lang('Export PDF')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Saved Reports -->
                        <div class="card border">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">@lang('Recently Generated Reports')</h6>
                                    <a href="{{ route('owner.reports.custom.saved') }}" class="btn btn-sm btn-outline-primary">
                                        @lang('View All')
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>@lang('Report Name')</th>
                                                <th>@lang('Module')</th>
                                                <th>@lang('Records')</th>
                                                <th>@lang('Generated')</th>
                                                <th>@lang('Actions')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($savedReports as $report)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $report->name }}</strong>
                                                        @if($report->description)
                                                            <br><small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ ucfirst($report->module) }}</span>
                                                    </td>
                                                    <td>{{ $report->record_count }}</td>
                                                    <td>
                                                        <small>{{ $report->generated_at->diffForHumans() }}</small>
                                                        <br><small class="text-muted">{{ $report->generated_at->format('M d, Y H:i') }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('owner.reports.custom.view', $report->id) }}" 
                                                               class="btn btn-outline-primary" title="@lang('View')">
                                                                <i class="las la-eye"></i>
                                                            </a>
                                                            @if($report->hasFile())
                                                                <a href="{{ route('owner.reports.custom.download', $report->id) }}" 
                                                                   class="btn btn-outline-success" title="@lang('Download')">
                                                                    <i class="las la-download"></i>
                                                                </a>
                                                            @endif
                                                            <button class="btn btn-outline-danger delete-report-btn" 
                                                                    data-id="{{ $report->id }}" 
                                                                    title="@lang('Delete')">
                                                                <i class="las la-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <i class="las la-file-alt fa-2x text-muted mb-2"></i>
                                                        <p class="text-muted mb-0">@lang('No reports generated yet')</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template for Filter Row -->
<template id="filterTemplate">
    <div class="filter-row mb-2">
        <div class="row g-2">
            <div class="col-4">
                <select class="form-select filter-field" name="filters[][field]">
                    <option value="">@lang('Select field')</option>
                </select>
            </div>
            <div class="col-3">
                <select class="form-select filter-operator" name="filters[][operator]">
                    <option value="=">=</option>
                    <option value="!=">!=</option>
                    <option value=">">></option>
                    <option value=">=">>=</option>
                    <option value="<"><</option>
                    <option value="<="><=</option>
                    <option value="like">@lang('Contains')</option>
                    <option value="in">@lang('In List')</option>
                    <option value="not_in">@lang('Not In List')</option>
                    <option value="between">@lang('Between')</option>
                </select>
            </div>
            <div class="col-4">
                <input type="text" class="form-control filter-value" name="filters[][value]" placeholder="@lang('Value')">
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-sm btn-outline-danger remove-filter">
                    <i class="las la-times"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<!-- Template for Column Row -->
<template id="columnTemplate">
    <div class="column-row mb-2">
        <div class="row g-2">
            <div class="col-5">
                <select class="form-select column-field" name="columns[][field]">
                    <option value="">@lang('Select column')</option>
                </select>
            </div>
            <div class="col-5">
                <input type="text" class="form-control column-alias" name="columns[][alias]" placeholder="@lang('Display name (optional)')">
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-sm btn-outline-danger remove-column">
                    <i class="las la-times"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<!-- Template for Aggregation Row -->
<template id="aggregationTemplate">
    <div class="aggregation-row mb-2">
        <div class="row g-2 align-items-center">
            <div class="col-5">
                <input type="text" class="form-control" readonly>
            </div>
            <div class="col-5">
                <input type="text" class="form-control" readonly>
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-sm btn-outline-danger remove-aggregation">
                    <i class="las la-times"></i>
                </button>
            </div>
        </div>
    </div>
</template>
@endsection

@push('style')
<style>
    .sticky-top {
        position: sticky;
        z-index: 100;
    }
    
    .filter-row, .column-row, .aggregation-row {
        padding: 8px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #dee2e6;
    }
    
    .template-item:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }
    
    #previewTable {
        font-size: 0.875rem;
    }
    
    #previewTable th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
</style>
@endpush

@push('script')
<script>
$(document).ready(function() {
    let currentModule = '';
    let moduleColumns = [];
    let previewData = [];
    let aggregations = [];
    
    // Module selection change
    $('#moduleSelect').change(function() {
        currentModule = $(this).val();
        loadModuleColumns(currentModule);
        updateFieldOptions();
        
        // Update module description
        const selectedOption = $(this).find('option:selected');
        const description = selectedOption.data('description') || '';
        $('.module-description').text(description);
    });
    
    // Load columns for selected module
    function loadModuleColumns(module) {
        if (!module) return;
        
        $.ajax({
            url: '{{ route("owner.reports.custom.columns") }}'.replace(':module', module),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    moduleColumns = response.columns;
                    updateFieldOptions();
                }
            },
            error: function() {
                notify('error', 'Failed to load module columns');
            }
        });
    }
    
    // Update all field select options
    function updateFieldOptions() {
        const fields = moduleColumns.map(col => ({
            value: col.field,
            text: col.label,
            type: col.type
        }));
        
        // Update filter fields
        $('.filter-field').each(function() {
            updateSelectOptions($(this), fields);
        });
        
        // Update column fields
        $('.column-field').each(function() {
            updateSelectOptions($(this), fields);
        });
        
        // Update sort field
        updateSelectOptions($('#sortFieldSelect'), fields);
        
        // Update group fields
        updateSelectOptions($('#groupFieldSelect'), fields, true);
        
        // Update aggregation field
        updateSelectOptions($('#aggFieldSelect'), fields.filter(f => 
            f.type === 'currency' || f.type === 'number'
        ));
    }
    
    function updateSelectOptions($select, options, multiple = false) {
        const currentValue = $select.val();
        $select.empty().append('<option value="">Select field</option>');
        
        options.forEach(option => {
            $select.append(`<option value="${option.value}">${option.text}</option>`);
        });
        
        if (multiple && Array.isArray(currentValue)) {
            $select.val(currentValue);
        } else if (currentValue) {
            $select.val(currentValue);
        }
    }
    
    // Add filter row
    $('#addFilterBtn').click(function() {
        const template = $('#filterTemplate').html();
        $('#filtersContainer').append(template);
        updateFieldOptions();
    });
    
    // Remove filter row
    $(document).on('click', '.remove-filter', function() {
        $(this).closest('.filter-row').remove();
    });
    
    // Add column row
    $('#addColumnBtn').click(function() {
        const template = $('#columnTemplate').html();
        $('#columnsContainer').append(template);
        updateFieldOptions();
    });
    
    // Remove column row
    $(document).on('click', '.remove-column', function() {
        $(this).closest('.column-row').remove();
    });
    
    // Toggle grouping
    $('#enableGrouping').change(function() {
        $('#groupingFields').toggle(this.checked);
    });
    
    // Toggle aggregations
    $('#enableAggregations').change(function() {
        $('#aggregationFields').toggle(this.checked);
    });
    
    // Add aggregation
    $('#addAggregationBtn').click(function() {
        const field = $('#aggFieldSelect').val();
        const func = $('#aggFunctionSelect').val();
        
        if (!field) {
            notify('warning', 'Please select a field');
            return;
        }
        
        const fieldLabel = $('#aggFieldSelect option:selected').text();
        const funcLabel = $('#aggFunctionSelect option:selected').text();
        
        aggregations.push({
            field: field,
            function: func,
            alias: `${func}_${field}`
        });
        
        const template = $('#aggregationTemplate').html();
        const $row = $(template);
        $row.find('input').eq(0).val(fieldLabel);
        $row.find('input').eq(1).val(funcLabel);
        $('#aggregationsList').append($row);
        
        // Clear selection
        $('#aggFieldSelect').val('');
    });
    
    // Remove aggregation
    $(document).on('click', '.remove-aggregation', function() {
        const index = $(this).closest('.aggregation-row').index();
        aggregations.splice(index, 1);
        $(this).closest('.aggregation-row').remove();
    });
    
    // Load template
    $('.template-item').click(function() {
        const templateId = $(this).data('id');
        loadTemplate(templateId);
    });
    
    function loadTemplate(templateId) {
        $.ajax({
            url: '{{ route("owner.reports.custom.template.load", ":id") }}'.replace(':id', templateId),
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    applyTemplateConfig(response.template, response.config);
                    notify('success', 'Template loaded successfully');
                }
            },
            error: function() {
                notify('error', 'Failed to load template');
            }
        });
    }
    
    function applyTemplateConfig(template, config) {
        // Set module
        $('#moduleSelect').val(template.module).trigger('change');
        
        // Set basic info
        $('input[name="name"]').val(template.name);
        $('textarea[name="description"]').val(template.description);
        $('#chartTypeSelect').val(template.chart_type || '');
        
        // Wait for module columns to load
        setTimeout(() => {
            // Apply filters
            $('#filtersContainer').empty();
            if (config.filters && config.filters.length > 0) {
                config.filters.forEach(filter => {
                    $('#addFilterBtn').click();
                    const $lastFilter = $('#filtersContainer .filter-row').last();
                    $lastFilter.find('.filter-field').val(filter.field);
                    $lastFilter.find('.filter-operator').val(filter.operator);
                    $lastFilter.find('.filter-value').val(
                        typeof filter.value === 'object' ? JSON.stringify(filter.value) : filter.value
                    );
                });
            }
            
            // Apply columns
            $('#columnsContainer').empty();
            if (config.columns && config.columns.length > 0) {
                config.columns.forEach(column => {
                    $('#addColumnBtn').click();
                    const $lastColumn = $('#columnsContainer .column-row').last();
                    $lastColumn.find('.column-field').val(column.field);
                    $lastColumn.find('.column-alias').val(column.alias || '');
                });
            }
            
            // Apply sorting
            if (config.sorting && config.sorting.length > 0) {
                const sort = config.sorting[0];
                $('#sortFieldSelect').val(sort.field);
                $('select[name="sort_direction"]').val(sort.direction);
            }
            
            // Apply grouping
            if (config.grouping && config.grouping.fields) {
                $('#enableGrouping').prop('checked', true).trigger('change');
                $('#groupFieldSelect').val(config.grouping.fields);
            }
            
            // Apply aggregations
            if (config.aggregations && config.aggregations.length > 0) {
                $('#enableAggregations').prop('checked', true).trigger('change');
                config.aggregations.forEach(agg => {
                    $('#aggFieldSelect').val(agg.field);
                    $('#aggFunctionSelect').val(agg.function);
                    $('#addAggregationBtn').click();
                });
            }
        }, 500);
    }
    
    // Preview report
    $('#previewReportBtn').click(function() {
        previewReport();
    });
    
    function previewReport() {
        const formData = getFormData();
        
        if (!formData.module) {
            notify('warning', 'Please select a module');
            return;
        }
        
        if (!formData.columns || formData.columns.length === 0) {
            notify('warning', 'Please add at least one column');
            return;
        }
        
        $('#previewLoading').show();
        $('#previewEmpty').hide();
        $('#previewContent').hide();
        
        $.ajax({
            url: '{{ route("owner.reports.custom.preview") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#previewLoading').hide();
                
                if (response.success) {
                    previewData = response.data;
                    displayPreviewData(response.data, response.columns, response.metadata);
                    $('#previewContent').show();
                } else {
                    $('#previewEmpty').show();
                    notify('error', response.message || 'Failed to generate preview');
                }
            },
            error: function(xhr) {
                $('#previewLoading').hide();
                $('#previewEmpty').show();
                
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    notify('error', errors.join('<br>'));
                } else {
                    notify('error', 'Failed to generate preview');
                }
            }
        });
    }
    
    function getFormData() {
        const formData = {
            _token: '{{ csrf_token() }}',
            module: $('#moduleSelect').val(),
            name: $('input[name="name"]').val(),
            description: $('textarea[name="description"]').val(),
            filters: [],
            columns: [],
            sorting: [],
            grouping: {},
            aggregations: aggregations,
            limit: 100
        };
        
        // Collect filters
        $('.filter-row').each(function() {
            const field = $(this).find('.filter-field').val();
            const operator = $(this).find('.filter-operator').val();
            const value = $(this).find('.filter-value').val();
            
            if (field && value) {
                let parsedValue = value;
                try {
                    // Try to parse JSON for complex values
                    parsedValue = JSON.parse(value);
                } catch (e) {
                    // Keep as string
                }
                
                formData.filters.push({
                    field: field,
                    operator: operator,
                    value: parsedValue
                });
            }
        });
        
        // Collect columns
        $('.column-row').each(function() {
            const field = $(this).find('.column-field').val();
            const alias = $(this).find('.column-alias').val();
            
            if (field) {
                formData.columns.push({
                    field: field,
                    alias: alias || undefined
                });
            }
        });
        
        // Collect sorting
        const sortField = $('#sortFieldSelect').val();
        const sortDirection = $('select[name="sort_direction"]').val();
        
        if (sortField) {
            formData.sorting.push({
                field: sortField,
                direction: sortDirection
            });
        }
        
        // Collect grouping
        if ($('#enableGrouping').is(':checked')) {
            const groupFields = $('#groupFieldSelect').val() || [];
            formData.grouping = {
                fields: groupFields
            };
        }
        
        return formData;
    }
    
    function displayPreviewData(data, columns, metadata) {
        // Update metadata
        $('#previewRecordCount').text(metadata.record_count || data.length);
        $('#previewGeneratedAt').text(new Date().toLocaleString());
        $('#previewSummary').text(`Showing ${data.length} records`);
        
        // Clear table
        $('#previewTableHead').empty();
        $('#previewTableBody').empty();
        
        if (data.length === 0) {
            $('#previewTableBody').html(`
                <tr>
                    <td colspan="${columns.length}" class="text-center py-4">
                        <i class="las la-search fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No data found for the selected criteria</p>
                    </td>
                </tr>
            `);
            return;
        }
        
        // Create headers
        const $headerRow = $('<tr></tr>');
        columns.forEach(col => {
            $headerRow.append(`<th>${col.label}</th>`);
        });
        $('#previewTableHead').append($headerRow);
        
        // Create rows (limit to 50 for preview)
        const displayData = data.slice(0, 50);
        displayData.forEach(row => {
            const $row = $('<tr></tr>');
            columns.forEach(col => {
                let value = getNestedValue(row, col.field) || '';
                
                // Format based on type
                if (col.type === 'currency' && !isNaN(value)) {
                    value = '₹' + parseFloat(value).toLocaleString('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                } else if (col.type === 'date' && value) {
                    value = new Date(value).toLocaleDateString();
                } else if (col.type === 'datetime' && value) {
                    value = new Date(value).toLocaleString();
                }
                
                $row.append(`<td>${value}</td>`);
            });
            $('#previewTableBody').append($row);
        });
        
        // Show message if data truncated
        if (data.length > 50) {
            $('#previewTableBody').append(`
                <tr>
                    <td colspan="${columns.length}" class="text-center text-muted">
                        <i class="las la-info-circle"></i>
                        Showing first 50 of ${data.length} records
                    </td>
                </tr>
            `);
        }
    }
    
    function getNestedValue(obj, path) {
        return path.split('.').reduce((current, key) => {
            return current && current[key] !== undefined ? current[key] : null;
        }, obj);
    }
    
    // Save template
    $('#saveTemplateBtn').click(function() {
        const formData = getFormData();
        formData.chart_type = $('#chartTypeSelect').val();
        formData.chart_config = {};
        formData.is_shared = false;
        
        if (!formData.name) {
            notify('warning', 'Please enter a template name');
            return;
        }
        
        $.ajax({
            url: '{{ route("owner.reports.custom.template.save") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                notify('success', 'Template saved successfully');
                // Reload page to show new template
                setTimeout(() => location.reload(), 1500);
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    notify('error', errors.join('<br>'));
                } else {
                    notify('error', 'Failed to save template');
                }
            }
        });
    });
    
    // Save and generate report
    $('#saveReportBtn').click(function() {
        const formData = getFormData();
        formData.format = 'json';
        
        if (!formData.name) {
            notify('warning', 'Please enter a report name');
            return;
        }
        
        $.ajax({
            url: '{{ route("owner.reports.custom.generate") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    notify('success', 'Report generated successfully');
                    // Reload page to show new report
                    setTimeout(() => location.reload(), 1500);
                } else {
                    notify('error', response.message || 'Failed to generate report');
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    notify('error', errors.join('<br>'));
                } else {
                    notify('error', 'Failed to generate report');
                }
            }
        });
    });
    
    // Export CSV
    $('#exportCsvBtn').click(function() {
        if (previewData.length === 0) {
            notify('warning', 'No data to export');
            return;
        }
        
        const formData = getFormData();
        formData.format = 'csv';
        
        $.ajax({
            url: '{{ route("owner.reports.custom.generate") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    notify('success', 'CSV export started. Check your saved reports.');
                }
            }
        });
    });
    
    // Export PDF
    $('#exportPdfBtn').click(function() {
        if (previewData.length === 0) {
            notify('warning', 'No data to export');
            return;
        }
        
        const formData = getFormData();
        formData