@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Type')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($packages as $package)
                                <tr>
                                    <td>{{ __($package->name) }}</td>
                                    <td>{{ ucwords(str_replace('_', ' ', $package->type)) }}</td>
                                    <td>{{ showAmount($package->price) }}</td>
                                    <td>
                                        @if($package->status == 1)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('owner.resort.package.edit', $package->id) }}" class="btn btn-sm btn-outline--primary"><i class="la la-pencil"></i> @lang('Edit')</a>
                                        <button class="btn btn-sm btn-outline--{{ $package->status == 1 ? 'danger' : 'success' }} confirmationBtn" data-question="@lang('Are you sure to change status?')" data-action="{{ route('owner.resort.package.status', $package->id) }}">
                                            <i class="la la-eye{{ $package->status == 1 ? '-slash' : '' }}"></i>
                                            @if($package->status == 1) @lang('Disable') @else @lang('Enable') @endif
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No packages found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($packages->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($packages) }}
                </div>
                @endif
            </div>
        </div>
    </div>
    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.resort.package.create') }}" class="btn btn-sm btn-outline--primary"><i class="las la-plus"></i>@lang('Add New')</a>
@endpush
