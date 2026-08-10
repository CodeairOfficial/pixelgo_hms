@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <h5 class="mb-3">@lang('Purchase Receipt')</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div>@lang('Supplier'): {{ $receipt->supplier_name }}</div>
                        <div>@lang('Invoice'): {{ $receipt->supplier_invoice_no }}</div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div>@lang('Date'): {{ showDateTime($receipt->created_at) }}</div>
                        <div>@lang('Total Cost'): {{ $general->cur_sym }}{{ showAmount($receipt->total_cost) }}</div>
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Item')</th>
                                <th>@lang('Qty')</th>
                                <th>@lang('Unit Cost')</th>
                                <th>@lang('Total')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $line)
                            <tr>
                                <td>{{ $invNames[$line->inventory_item_id] ?? '#' }}</td>
                                <td>{{ $line->qty }}</td>
                                <td>{{ $general->cur_sym }}{{ showAmount($line->unit_cost) }}</td>
                                <td>{{ $general->cur_sym }}{{ showAmount($line->total_cost) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($receipt->notes)
                <div class="mt-3">
                    <strong>@lang('Notes'):</strong>
                    <div>{{ $receipt->notes }}</div>
                </div>
                @endif
                <hr>
                <h6 class="mb-2">@lang('Edit Receipt')</h6>
                <form method="POST" action="{{ route('owner.restaurant.purchase.update', $receipt->id) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">@lang('Supplier')</label>
                            <select class="form-control" name="supplier_id" id="supplier_id_edit">
                                <option value="">@lang('Select Supplier')</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" @if($receipt->supplier_id == $s->id) selected @endif>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">@lang('Supplier Name')</label>
                            <input type="text" class="form-control" name="supplier_name" value="{{ $receipt->supplier_name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">@lang('Invoice No')</label>
                            <input type="text" class="form-control" name="supplier_invoice_no" value="{{ $receipt->supplier_invoice_no }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">@lang('Items')</label>
                            <div id="editItemsRows">
                                @foreach($items as $line)
                                    <div class="row g-2 align-items-end mb-2">
                                        <div class="col-md-5">
                                            <select name="items[{{ $loop->index }}][inventory_item_id]" class="form-control" required>
                                                @foreach($invList as $it)
                                                    <option value="{{ $it->id }}" @if($it->id==$line->inventory_item_id) selected @endif>{{ $it->name }} @if($it->unit) ({{ $it->unit }}) @endif</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" step="any" name="items[{{ $loop->index }}][qty]" class="form-control" value="{{ $line->qty }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" step="any" name="items[{{ $loop->index }}][unit_cost]" class="form-control" value="{{ $line->unit_cost }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn--danger btn-sm del-row">&times;</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn--dark btn-sm" id="addEditRowBtn">@lang('Add Row')</button>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label">@lang('Notes')</label>
                            <textarea class="form-control" name="notes">{{ $receipt->notes }}</textarea>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn--primary">@lang('Save Changes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
(function($){
    "use strict";
    $('#supplier_id_edit').on('change', function(){ var t = $(this).find('option:selected').text(); if(t) $('input[name=supplier_name]').val(t); });
    $('#addEditRowBtn').on('click', function(){
        var idx = $('#editItemsRows .row').length;
        var tpl = `
        <div class="row g-2 align-items-end mb-2">
            <div class="col-md-5">
                <select name="items[__i__][inventory_item_id]" class="form-control" required>
                    @foreach($invList as $it)
                        <option value="{{ $it->id }}">{{ $it->name }} @if($it->unit) ({{ $it->unit }}) @endif</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" step="any" name="items[__i__][qty]" class="form-control" placeholder="{{ __('Qty') }}" required>
            </div>
            <div class="col-md-3">
                <input type="number" step="any" name="items[__i__][unit_cost]" class="form-control" placeholder="{{ __('Unit Cost') }}">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn--danger btn-sm del-row">&times;</button>
            </div>
        </div>`;
        tpl = tpl.replaceAll('__i__', idx);
        $('#editItemsRows').append($(tpl));
    });
    $(document).on('click', '.del-row', function(){ $(this).closest('.row').remove(); });
})(jQuery);
</script>
@endpush
