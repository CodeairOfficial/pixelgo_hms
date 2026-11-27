@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Guest Management')
                    <small class="text-muted">@lang('Vendor > Business Model > Outlet bound guests')</small>
                </h5>
                <div>
                    <a href="{{ route('owner.guests.in_house') }}" class="btn btn-sm btn--info me-2">
                        <i class="las la-hotel"></i> @lang('In-House Guests')
                    </a>
                    <a href="{{ route('owner.guests.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-sm btn--success">
                        <i class="las la-download"></i> @lang('Export CSV')
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <form action="{{ route('owner.guests.index') }}" method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Search name, email, phone...')" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="module_type" class="form-control">
                            <option value="">@lang('All Modules')</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod->module }}" {{ request('module_type') == $mod->module ? 'selected' : '' }}>
                                    {{ $mod->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="outlet_id" class="form-control">
                            <option value="">@lang('All Outlets')</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ request('outlet_id') == $outlet->id ? 'selected' : '' }}>
                                    {{ $outlet->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <button type="submit" class="btn btn--primary w-100"><i class="las la-filter"></i> @lang('Filter')</button>
                    </div>
                    <div class="col-6 col-md-3 text-end">
                        <a href="{{ route('owner.guests.index') }}" class="btn btn--dark"><i class="las la-sync"></i> @lang('Reset')</a>
                    </div>
                </form>

                <!-- Guests Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Guest')</th>
                                <th>@lang('Contact')</th>
                                <th>@lang('Business Context')</th>
                                <th>@lang('Registered')</th>
                                <th>@lang('Last Login')</th>
                                <th>@lang('Bookings')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guests as $guest)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <i class="las la-user-circle fa-2x text--primary"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $guest->full_name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small>
                                        <i class="las la-envelope text-muted"></i> {{ $guest->email }}<br>
                                        <i class="las la-phone text-muted"></i> {{ $guest->phone ?? 'N/A' }}
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        @if($guest->module_type)
                                            <span class="badge bg--info">{{ ucfirst($guest->module_type) }}</span>
                                        @else
                                            <span class="badge bg--dark">N/A</span>
                                        @endif
                                        <i class="las la-arrow-right text-muted mx-1"></i>
                                        @if($guest->outlet)
                                            <span class="badge bg--warning">{{ $guest->outlet->display_name }}</span>
                                        @else
                                            <span class="badge bg--dark">N/A</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $guest->created_at?->format('d M Y') }}</td>
                                <td>{{ $guest->last_login_at?->format('d M Y H:i') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg--primary">{{ $guest->bookings->count() }}</span>
                                </td>
                                <td>
                                    @if($guest->is_active)
                                        <span class="badge bg--success">@lang('Active')</span>
                                    @else
                                        <span class="badge bg--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <a href="{{ route('owner.guests.show', $guest->id) }}" class="btn btn-sm btn--primary">
                                            <i class="las la-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn--{{ $guest->is_active ? 'warning' : 'success' }}"
                                                onclick="toggleGuest({{ $guest->id }})">
                                            <i class="las la-{{ $guest->is_active ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">@lang('No guests found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $guests->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<form id="toggleForm" method="POST" class="d-none">
    @csrf
</form>
@endsection

@push('script')
<script>
function toggleGuest(guestId) {
    var form = document.getElementById('toggleForm');
    form.action = '{{ route('owner.guests.toggle', '') }}/' + guestId;
    form.submit();
}
</script>
@endpush
