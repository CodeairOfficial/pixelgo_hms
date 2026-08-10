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
                                <th>@lang('Vendor')</th>
                                <th>@lang('Domain')</th>
                                <th>@lang('CNAME Target')</th>
                                <th>@lang('SSL Status')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Active')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($domains as $domain)
                            <tr>
                                <td data-label="@lang('Vendor')">{{ $domain->vendor->username }}</td>
                                <td data-label="@lang('Domain')">{{ $domain->custom_domain }}</td>
                                <td data-label="@lang('CNAME Target')">{{ $domain->cname_target }}</td>
                                <td data-label="@lang('SSL Status')">
                                    @if($domain->ssl_status)
                                        <span class="badge badge--primary">{{ __(ucfirst($domain->ssl_status)) }}</span>
                                    @else
                                        <span class="badge badge--warning">@lang('Pending')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Status')">
                                    @if($domain->verification_status == 'verified')
                                    <span class="badge badge--success">@lang('Verified')</span>
                                    @elseif($domain->verification_status == 'pending')
                                    <span class="badge badge--warning">@lang('Pending')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Failed')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Active')">
                                    @if($domain->is_active)
                                        <span class="badge badge--success">@lang('Yes')</span>
                                    @else
                                        <span class="badge badge--danger">@lang('No')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <form action="{{ route('admin.domains.verify', $domain->id) }}" method="POST" class="da_inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline--primary">@lang('Re-verify')</button>
                                    </form>

                                    @if($domain->verification_status == 'verified')
                                        <form action="{{ route('admin.domains.status', $domain->id) }}" method="POST" class="da_inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline--{{ $domain->is_active ? 'danger' : 'success' }}">@lang($domain->is_active ? 'Deactivate' : 'Activate')</button>
                                        </form>
                                    @endif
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
            @if ($domains->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($domains) }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <form action="{{ route('admin.domains.index') }}" method="GET" class="form-inline float-sm-right bg--white">
        <div class="input-group has_append">
            <input type="text" name="search" class="form-control" placeholder="@lang('Search by domain or vendor')" value="{{ request()->search }}">
            <div class="input-group-append">
                <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </form>
@endpush