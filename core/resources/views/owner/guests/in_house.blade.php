@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('In-House Guests')</h5>
                <a href="{{ route('owner.guests.index') }}" class="btn btn-sm btn--dark">
                    <i class="las la-arrow-left"></i> @lang('Registered Guests')
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.guests.in_house') }}" method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Search...')" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="module_type" class="form-control">
                            <option value="">@lang('All Modules')</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod->module }}" {{ request('module_type') == $mod->module ? 'selected' : '' }}>{{ $mod->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="outlet_id" class="form-control">
                            <option value="">@lang('All Outlets')</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ request('outlet_id') == $outlet->id ? 'selected' : '' }}>{{ $outlet->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn--primary w-100">@lang('Filter')</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Guest')</th>
                                <th>@lang('Contact')</th>
                                <th>@lang('Business Context')</th>
                                <th>@lang('ID Proof')</th>
                                <th>@lang('KYC')</th>
                                <th>@lang('Active Booking')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guests as $guest)
                            <tr>
                                <td>{{ $guest->name }}</td>
                                <td>
                                    <small>{{ $guest->email }}<br>{{ $guest->mobile }}</small>
                                </td>
                                <td>
                                    @if($guest->module_type)
                                        <span class="badge bg--info">{{ ucfirst($guest->module_type) }}</span>
                                    @endif
                                    @if($guest->outlet)
                                        <br><small class="text-muted">{{ $guest->outlet->display_name }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($guest->id_proof_type)
                                        <span class="badge bg--primary">{{ $guest->id_proof_type_display }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg--{{ $guest->kyc_status == 'Complete' ? 'success' : 'warning' }}">
                                        {{ $guest->kyc_status }}
                                    </span>
                                </td>
                                <td>
                                    @if($guest->bookings->first())
                                        <span class="badge bg--info">#{{ $guest->bookings->first()->booking_number }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">@lang('No in-house guests found')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $guests->appends(request()->query())->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
