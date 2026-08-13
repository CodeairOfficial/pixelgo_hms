@extends('owner.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 box--shadow1">
            <div class="card-header bg--primary text-white d-flex justify-content-between align-items-center">
                <h5 class="text-white mb-0"><i class="las la-envelope-open-text me-2"></i> @lang('Privilege Club Newsletter Subscribers (Outlet Isolated)')</h5>
                <span class="badge bg-light text-dark">@lang('Isolated Data')</span>
            </div>
            <div class="card-body">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Subscriber Email')</th>
                                <th>@lang('Business Outlet')</th>
                                <th>@lang('Business Model')</th>
                                <th>@lang('Subscribed Date')</th>
                                <th>@lang('Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscribers as $sub)
                                <tr>
                                    <td><strong>{{ $sub->email }}</strong></td>
                                    <td>{{ $sub->outlet?->name ?? 'Primary Hotel' }}</td>
                                    <td><span class="badge badge--primary">{{ strtoupper($sub->business_model) }}</span></td>
                                    <td>{{ showDateTime($sub->subscribed_at) }}</td>
                                    <td><span class="badge badge--success">@lang('Active')</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">@lang('No newsletter subscribers registered yet.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($subscribers->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($subscribers) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
