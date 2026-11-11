{{--
    Owner saved custom report view (CustomReportController::viewReport).

    Variables: $pageTitle (= $report->name), $report (CustomSavedReport:
    name, description, module, record_count, generated_at, data[] rows,
    filters, applied filters text), $columns (column definitions:
    field/label/type). Rows are rendered with data_get() so dotted fields
    like guest.name resolve. Same owner panel layout as
    owner/reports/custom/index.blade.php.
--}}
@extends('owner.layout')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-8">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $report->name }}</h5>
        @if($report->description)
            <p class="text-muted mb-0">{{ $report->description }}</p>
        @endif
    </div>
    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
        <a href="{{ route('owner.reports.custom.saved') }}" class="btn btn-sm btn--secondary me-1">
            <i class="las la-arrow-left"></i> @lang('Saved Reports')
        </a>
        @if($report->hasFile())
            <a href="{{ route('owner.reports.custom.download', $report->id) }}" class="btn btn-sm btn--primary">
                <i class="las la-download"></i> @lang('Download')
            </a>
        @endif
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><strong>@lang('Module'):</strong> {{ ucfirst($report->module) }}</div>
                    <div class="col-md-3"><strong>@lang('Records'):</strong> {{ $report->record_count ?? count($report->data ?? []) }}</div>
                    <div class="col-md-3"><strong>@lang('Generated'):</strong> {{ $report->generated_at ? $report->generated_at->format('M d, Y H:i') : '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Filters'):</strong> {{ $report->applied_filters_text ?: '-' }}</div>
                </div>

                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                @foreach($columns as $column)
                                    <th>{{ $column['label'] ?? $column['field'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($report->data ?? [] as $row)
                                <tr>
                                    @foreach($columns as $column)
                                        <td>
                                            @php $value = data_get($row, $column['field']); @endphp
                                            @if(($column['type'] ?? '') == 'currency')
                                                {{ showAmount($value ?? 0) }}
                                            @elseif(in_array($column['type'] ?? '', ['date', 'datetime']) && $value)
                                                {{ \Carbon\Carbon::parse($value)->format(($column['type'] == 'date') ? 'M d, Y' : 'M d, Y H:i') }}
                                            @else
                                                {{ $value ?? '-' }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) }}" class="text-center text-muted">@lang('No records in this report')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
