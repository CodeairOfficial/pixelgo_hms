@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <h5 class="card-title mb-0">@lang('KYC Management')</h5>
                                <div class="d-flex gap-2 flex-wrap">
                                    <!-- View Toggle Buttons -->
                                    <div class="btn-group" role="group">
                                        <a href="{{ request()->fullUrlWithQuery(['view_type' => 'list']) }}" 
                                           class="btn btn-sm {{ $view == 'list' ? 'btn--primary' : 'btn--secondary' }}">
                                            <i class="las la-list"></i> @lang('List View')
                                        </a>
                                        <a href="{{ request()->fullUrlWithQuery(['view_type' => 'grid']) }}" 
                                           class="btn btn-sm {{ $view == 'grid' ? 'btn--primary' : 'btn--secondary' }}">
                                            <i class="las la-th"></i> @lang('Grid View')
                                        </a>
                                    </div>
                                    
                                    <!-- Export Button -->
                                    <a href="{{ route('owner.kyc.export', request()->query()) }}" 
                                       class="btn btn-sm btn--success">
                                        <i class="las la-download"></i> @lang('Export CSV')
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="card-body border-bottom">
                            <form method="GET" class="row gy-3">
                                <input type="hidden" name="view_type" value="{{ $view }}">
                                
                                <div class="col-md-3">
                                    <label class="form-label">@lang('Search')</label>
                                    <input type="text" name="search" value="{{ request('search') }}" 
                                           class="form-control" placeholder="@lang('Name, Email, Mobile, ID Number')">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">@lang('ID Proof Type')</label>
                                    <select name="id_proof_type" class="form-control">
                                        <option value="">@lang('All Types')</option>
                                        @foreach($idProofTypes as $type)
                                            <option value="{{ $type }}" {{ request('id_proof_type') == $type ? 'selected' : '' }}>
                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">@lang('KYC Status')</label>
                                    <select name="kyc_status" class="form-control">
                                        <option value="">@lang('All Status')</option>
                                        <option value="complete" {{ request('kyc_status') == 'complete' ? 'selected' : '' }}>
                                            @lang('Complete')
                                        </option>
                                        <option value="incomplete" {{ request('kyc_status') == 'incomplete' ? 'selected' : '' }}>
                                            @lang('Incomplete')
                                        </option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">@lang('Date From')</label>
                                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">@lang('Date To')</label>
                                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                                </div>
                                
                                <div class="col-md-1">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn btn--primary btn-sm">
                                            <i class="las la-search"></i>
                                        </button>
                                        <a href="{{ route('owner.kyc.index') }}" class="btn btn--secondary btn-sm">
                                            <i class="las la-undo"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Content Area -->
                        <div class="card-body">
                            @if($view == 'grid')
                                @include('owner.kyc.partials.grid_view')
                            @else
                                @include('owner.kyc.partials.list_view')
                            @endif
                        </div>
                </div>
            </div>
        </div>
    </div>

    @if($guests->hasPages())
        <div class="card-footer py-4">
            {{ paginateLinks($guests) }}
        </div>
    @endif
@endsection

@push('breadcrumb-plugins')
    <div class="d-flex flex-wrap gap-2 justify-content-md-end w-100 w-md-auto">
        <span class="badge badge--primary kyc-stat-badge">@lang('Total Records'): {{ $guests->total() }}</span>
        <span class="badge badge--success kyc-stat-badge">@lang('Complete KYC'): {{ $guests->where('kyc_status', 'Complete')->count() }}</span>
        <span class="badge badge--warning kyc-stat-badge">@lang('Incomplete KYC'): {{ $guests->where('kyc_status', 'Incomplete')->count() }}</span>
    </div>
@endpush

@push('style')
<style>
    .kyc-card {
        transition: transform 0.2s ease-in-out;
        border: 1px solid #e5e5e5;
    }
    .kyc-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .kyc-status-complete {
        color: #28a745;
    }
    .kyc-status-incomplete {
        color: #dc3545;
    }
    .id-proof-preview {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
    }
    .kyc-stat-badge {
        padding: 8px 16px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        min-height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        white-space: nowrap !important;
        min-width: fit-content !important;
        border-radius: 6px !important;
    }
</style>
@endpush