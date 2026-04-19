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
                                <th>@lang('Reseller')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Method')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Time')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($withdrawals as $withdraw)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $withdraw->reseller->fullname }}</span>
                                        <br>
                                        <span class="small">
                                            <a href="{{ route('admin.resellers.detail', $withdraw->reseller_id) }}"><span>@</span>{{ $withdraw->reseller->username }}</a>
                                        </span>
                                    </td>

                                    <td>
                                        {{ gs('cur_symbol') }}{{ showAmount($withdraw->amount) }} - <span class="text--danger" title="@lang('charge')">{{ showAmount($withdraw->charge) }} </span>
                                        <br>
                                        <strong title="@lang('Amount after charge')">
                                        {{ showAmount($withdraw->amount - $withdraw->charge) }} {{ gs('cur_text') }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ __($withdraw->method_name) }}
                                    </td>

                                    <td>
                                        @if($withdraw->status == 1)
                                            <span class="badge badge-pill bg--success">@lang('Approved')</span>
                                        @elseif($withdraw->status == 2)
                                            <span class="badge badge-pill bg--warning">@lang('Pending')</span>
                                        @elseif($withdraw->status == 3)
                                            <span class="badge badge-pill bg--danger">@lang('Rejected')</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ showDateTime($withdraw->created_at) }} <br>  {{ diffForHumans($withdraw->created_at) }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.resellers.withdraw.details', $withdraw->id) }}" class="btn btn-sm btn-outline--primary ms-1">
                                            <i class="la la-desktop"></i> @lang('Details')
                                        </a>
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
                @if ($withdrawals->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($withdrawals) }}
                </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>
@endsection
