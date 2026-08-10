@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">@lang('Supplier')</label>
                            <select name="supplier_id" class="form-control">
                                <option value="">@lang('All')</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" @if($supplierId==$s->id) selected @endif>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('From')</label>
                            <input type="date" name="from" class="form-control" value="{{ $from }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" class="form-control" value="{{ $to }}">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn--primary">@lang('Apply')</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Supplier')</th>
                                <th>@lang('Invoice No')</th>
                                <th>@lang('Total Cost')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($receipts as $r)
                            <tr>
                                <td>{{ $r->supplier_name }}</td>
                                <td>{{ $r->supplier_invoice_no }}</td>
                                <td>{{ $general->cur_sym }}{{ showAmount($r->total_cost) }}</td>
                                <td>{{ showDateTime($r->created_at) }}</td>
                                <td>
                                    <a class="btn btn--dark btn-sm" href="{{ route('owner.restaurant.purchase.details', $r->id) }}">@lang('Details')</a>
                                    <a class="btn btn--primary btn-sm" href="{{ route('owner.restaurant.purchase.edit', $r->id) }}">@lang('Edit')</a>
                                    <form action="{{ route('owner.restaurant.purchase.delete', $r->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn--danger btn-sm" onclick="return confirm('{{ __('Are you sure to delete this receipt? This will reverse stock.') }}')">@lang('Delete')</button>
                                    </form>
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
            <div class="card-footer py-4 d-flex justify-content-between">
                <button type="button" class="btn btn--primary add-btn">@lang('Add Receipt')</button>
                {{ paginateLinks($receipts) }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add Purchase Receipt')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('owner.restaurant.purchase.save') }}">
                @csrf
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">@lang('Supplier Name')</label>
                            <input type="text" class="form-control" name="supplier_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">@lang('Invoice No')</label>
                            <input type="text" class="form-control" name="supplier_invoice_no">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">@lang('Supplier')</label>
                            <select class="form-control" name="supplier_id" id="supplier_id_add">
                                <option value="">@lang('Select Supplier')</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">@lang('Items')</label>
                            <div id="itemsRows"></div>
                            <button type="button" class="btn btn--dark btn-sm" id="addRowBtn">@lang('Add Row')</button>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label">@lang('Notes')</label>
                            <textarea class="form-control" name="notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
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
    function addRow(){
        var row = $('<div class="row g-2 align-items-end mb-2">\
            <div class="col-md-5">\
                <select name="items[__i__][inventory_item_id]" class="form-control" required>\
                    <option value="">{{ __('Select Item') }}</option>\
                    @foreach($items as $it)\
                        <option value="{{ $it->id }}">{{ $it->name }} @if($it->unit) ({{ $it->unit }}) @endif</option>\
                    @endforeach\
                </select>\
            </div>\
            <div class="col-md-3">\
                <input type="number" step="any" name="items[__i__][qty]" class="form-control" placeholder="{{ __('Qty') }}" required>\
            </div>\
            <div class="col-md-3">\
                <input type="number" step="any" name="items[__i__][unit_cost]" class="form-control" placeholder="{{ __('Unit Cost') }}">\
            </div>\
            <div class="col-md-1">\
                <button type="button" class="btn btn--danger btn-sm del-row">&times;</button>\
            </div>\
        </div>');
        var idx = $('#itemsRows .row').length;
        row.html(row.html().replaceAll('__i__', idx));
        $('#itemsRows').append(row);
    }
    $('#addRowBtn').on('click', addRow);
    $('#supplier_id_add').on('change', function(){
        var t = $(this).find('option:selected').text();
        if(t) $('input[name=supplier_name]').val(t);
    });
    $(document).on('click', '.del-row', function(){ $(this).closest('.row').remove(); });
    $('.add-btn').on('click', function(){
        if ($('#itemsRows .row').length === 0) addRow();
        var el = document.getElementById('addModal');
        if (window.bootstrap && typeof bootstrap.Modal === 'function') {
            new bootstrap.Modal(el).show();
        } else {
            $('#addModal').modal('show');
        }
    });
})(jQuery);
</script>
@endpush

@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
</style>
@endpush
