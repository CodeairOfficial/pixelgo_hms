@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light">
                            <thead>
                            <tr>
                                <th>@lang('Email')</th>
                                <th>@lang('Name')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Subscribed')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->email }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--dark">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td>{{ showDateTime($item->subscribed_at) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline--primary confirmationBtn"
                                                data-question="@lang('Are you sure you want to change this subscriber status?')"
                                                data-action="{{ route('admin.newsletter.subscribers.toggle', $item->id) }}">
                                            <i class="las la-sync"></i> @lang('Toggle')
                                        </button>
                                        <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-question="@lang('Are you sure you want to delete this subscriber?')"
                                                data-action="{{ route('admin.newsletter.subscribers.delete', $item->id) }}">
                                            <i class="las la-trash"></i> @lang('Delete')
                                        </button>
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
                @if ($items->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($items) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.newsletter.subscribers.export') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-download"></i> @lang('Export CSV')
    </a>
@endpush

