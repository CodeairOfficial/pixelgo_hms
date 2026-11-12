@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">@lang('Login as Guest')</h5>
                <small class="text-muted">@lang('Select a guest account to impersonate and test the guest experience')</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Guest')</th>
                                <th>@lang('Email')</th>
                                <th>@lang('Vendor')</th>
                                <th>@lang('Business Model')</th>
                                <th>@lang('Outlet')</th>
                                <th>@lang('Registered')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guests as $guest)
                            <tr>
                                <td><strong>{{ $guest->full_name }}</strong></td>
                                <td>{{ $guest->email }}</td>
                                <td>{{ $guest->hotel->owner->fullname ?? 'N/A' }}</td>
                                <td>
                                    @if($guest->module_type)
                                        <span class="badge bg--info">{{ ucfirst($guest->module_type) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $guest->outlet->display_name ?? 'N/A' }}</td>
                                <td>{{ $guest->created_at?->format('d M Y') }}</td>
                                <td>
                                    @if($guest->is_active)
                                        <span class="badge bg--success">@lang('Active')</span>
                                    @else
                                        <span class="badge bg--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.guests.login.as', $guest->id) }}" target="_blank" class="btn btn-sm btn--primary">
                                        <i class="las la-sign-in-alt"></i> @lang('Login as Guest')
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">@lang('No guest accounts found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $guests->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
