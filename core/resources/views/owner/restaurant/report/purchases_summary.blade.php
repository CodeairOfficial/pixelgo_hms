@extends('owner.layouts.app')

@section('panel')
@php
    $activeMode = activeBusinessMode();
    $modeLabels = [
        'hotel' => ['singular' => 'Hotel', 'plural' => 'Hotels'],
        'restaurant' => ['singular' => 'Restaurant', 'plural' => 'Restaurants'],
        'bar' => ['singular' => 'Bar', 'plural' => 'Bars'],
        'banquet' => ['singular' => 'Banquet', 'plural' => 'Banquets'],
        'resort' => ['singular' => 'Resort', 'plural' => 'Resorts'],
    ];
    $currentLabel = $modeLabels[$activeMode] ?? ['singular' => 'Hotel', 'plural' => 'Hotels'];
@endphp
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                            <div class="d-flex justify-content-end mb-3 gap-2">
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    Active <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['singular'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ !empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    All <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['plural'] }}</span>
                </a>
            </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">@lang('Supplier')</label>
                            <select name="supplier_id" class="form-control">
                                <option value="">@lang('All')</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" @if(request('supplier_id')==$s->id) selected @endif>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="all_hotels" value="{{ request('all_hotels') }}">
                        <div class="col-md-2 align-self-end">
                            <button class="btn btn--primary">@lang('Apply')</button>
                        </div>
                        <div class="col-md-12 text-end mt-2">
                            <a class="btn btn--primary" href="{{ request()->fullUrlWithQuery(['export'=>'csv']) }}">@lang('Export CSV')</a>
                        </div>
                    </div>
                </form>
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Supplier')</th>
                                <th>@lang('Receipts')</th>
                                <th>@lang('Total Cost')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                            <tr>
                                <td>{{ $row->supplier_name }}</td>
                                <td>{{ $row->receipts }}</td>
                                <td>{{ $general->cur_sym }}{{ showAmount($row->total_cost) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No data')</td>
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
@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
</style>
@endpush
