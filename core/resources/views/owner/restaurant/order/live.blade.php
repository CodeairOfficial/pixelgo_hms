@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two" id="live-orders-table">
                        <thead>
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Mode')</th>
                                <th>@lang('Customer')</th>
                                <th>@lang('Table')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Total')</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    (function($){
        "use strict";
        function load(){
            $.get("{{ route('owner.restaurant.order.live.data') }}", function(rows){
                var html = '';
                rows.forEach(function(order){
                    html += `<tr>
                        <td>${order.id}</td>
                        <td>${order.mode}</td>
                        <td>${order.guest || 'N/A'}</td>
                        <td>${order.table || 'N/A'}</td>
                        <td>${order.status}</td>
                        <td>{{ $general->cur_sym }}${parseFloat(order.grand_total).toFixed(2)}</td>
                    </tr>`;
                });
                $('#live-orders-table tbody').html(html);
            });
        }
        load();
        setInterval(load, 7000);
    })(jQuery);
    </script>
@endpush
@endsection

