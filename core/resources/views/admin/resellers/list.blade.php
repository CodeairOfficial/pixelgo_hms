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
                                <th>@lang('Email-Phone')</th>
                                <th>@lang('Joined At')</th>
                                <th>@lang('Balance')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($resellers as $reseller)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{$reseller->fullname}}</span>
                                    <br>
                                    <span class="small">
                                    <a href="{{ route('admin.resellers.detail', $reseller->id) }}"><span>@</span>{{ $reseller->username }}</a>
                                    </span>
                                </td>


                                <td>
                                    {{ $reseller->email }}<br>{{ $reseller->mobile }}
                                </td>

                                <td>
                                    {{ showDateTime($reseller->created_at) }} <br> {{ diffForHumans($reseller->created_at) }}
                                </td>


                                <td>
                                    <span class="fw-bold">
                                    {{ gs('cur_symbol') }}{{ showAmount($reseller->balance) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.resellers.detail', $reseller->id) }}" class="btn btn-sm btn-outline--primary">
                                        <i class="las la-desktop"></i> @lang('Details')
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
                @if ($resellers->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($resellers) }}
                </div>
                @endif
            </div>
        </div>


    </div>
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="Username / Email" />
@endpush
