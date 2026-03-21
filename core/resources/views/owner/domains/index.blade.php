@extends('owner.layouts.app')

@section('panel-title', 'Custom Domain Configuration')

@section('panel')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-header">
                <h5 class="card-title">@lang('Primary Domain Configuration')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.hotel.domain.update') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>@lang('Your Primary Domain') <small class="text-muted">(@lang('e.g., myhotelbrand.com'))</small></label>
                        <div class="row">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <input type="text" name="primary_domain" class="form-control" value="{{ $owner->primary_domain }}" placeholder="myhotelbrand.com" required>
                                    <button type="submit" class="input-group-text btn btn--primary border-0">@lang('Save')</button>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">@lang('Required for generating subdomains (Option A).')</small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">@lang('Hotel Domains')</h5>
                <button class="btn btn-sm btn--primary addBtn"><i class="las la-plus"></i> @lang('Add New Domain')</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Hotel')</th>
                                <th>@lang('Domain')</th>
                                <th>@lang('Type')</th>
                                <th>@lang('Target (CNAME)')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($domains as $domain)
                            <tr>
                                <td data-label="@lang('Hotel')">{{ $domain->hotel->name }}</td>
                                <td data-label="@lang('Domain')">
                                    <a href="http://{{ $domain->domain }}" target="_blank" class="fw-bold">{{ $domain->domain }}</a>
                                </td>
                                <td data-label="@lang('Type')">
                                    @if($domain->type == 'vendor_subdomain')
                                        <span class="badge badge--info">@lang('Subdomain')</span>
                                    @else
                                        <span class="badge badge--primary">@lang('Standalone')</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Target')">{{ $domain->cname_record }}</td>
                                <td data-label="@lang('Status')">
                                    @if($domain->status == 'active')
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @elseif($domain->status == 'pending')
                                    <span class="badge badge--warning">@lang('Pending')</span>
                                    @else
                                    <span class="badge badge--danger">@lang($domain->status)</span>
                                    @endif
                                </td>
                                <td data-label="@lang('Action')">
                                    <button class="btn btn-sm btn-outline--info instruction-btn" data-domain="{{ $domain }}"><i class="la la-info-circle"></i> @lang('DNS Info')</button>
                                    
                                    @if($domain->status != 'active' && $domain->type == 'standalone')
                                    <form action="{{ route('owner.hotel.domain.verify', $domain->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline--primary">@lang('Verify')</button>
                                    </form>
                                    @endif
                                    
                                    <form action="{{ route('owner.hotel.domain.delete', $domain->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline--danger">@lang('Delete')</button>
                                    </form>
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

{{-- Add Modal --}}
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add New Domain')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('owner.hotel.domain.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Select Hotel')</label>
                        <select name="hotel_id" class="form-control" required>
                            <option value="">@lang('Select Hotel')</option>
                            @foreach($hotels as $hotel)
                                <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>@lang('Domain Type')</label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="type_subdomain" value="vendor_subdomain" checked>
                                <label class="form-check-label" for="type_subdomain">
                                    @lang('Option A: Subdomain of Vendor')
                                </label>
                            </div>
                            <div class="form-check ms-3">
                                <input class="form-check-input" type="radio" name="type" id="type_standalone" value="standalone">
                                <label class="form-check-label" for="type_standalone">
                                    @lang('Option B: Standalone Domain')
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="domain-input-group">
                        <label>@lang('Domain Name')</label>
                        <input type="text" name="domain" class="form-control" placeholder="e.g. hotelA.{{ $owner->primary_domain ?? 'yourdomain.com' }}" required>
                        <small class="text-muted" id="domain-hint">
                            @if($owner->primary_domain)
                                @lang('Must end with') .{{ $owner->primary_domain }}
                            @else
                                <span class="text-danger">@lang('Please set Primary Domain first!')</span>
                            @endif
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save Configuration')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Instruction Modal --}}
<div class="modal fade" id="instructionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('DNS Configuration')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>@lang('Point your domain to our servers using a CNAME record:')</p>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>@lang('Type')</th>
                            <th>@lang('Host')</th>
                            <th>@lang('Value / Target')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>CNAME</td>
                            <td id="modal-domain-host">@lang('@ or subdomain')</td>
                            <td id="modal-domain-value"></td>
                        </tr>
                    </tbody>
                </table>
                <div class="alert alert-info mt-3">
                    <p class="mb-0">@lang('Note: Changes may take up to 24-48 hours to propagate.')</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    (function ($) {
        "use strict";
        
        $('.addBtn').on('click', function () {
            $('#addModal').modal('show');
        });

        $('.instruction-btn').on('click', function () {
            var modal = $('#instructionModal');
            var domain = $(this).data('domain');
            var host = domain.domain; 
            
            $('#modal-domain-value').text(domain.cname_record);
            $('#modal-domain-host').text(host);
            
            modal.modal('show');
        });

        // Dynamic Hint
        $('input[name="type"]').on('change', function() {
            var type = $(this).val();
            var primary = "{{ $owner->primary_domain }}";
            var hint = $('#domain-hint');
            var input = $('input[name="domain"]');

            if(type === 'vendor_subdomain') {
                if(primary) {
                    input.attr('placeholder', 'hotelA.' + primary);
                    hint.html('Must end with .' + primary);
                } else {
                    hint.html('<span class="text-danger">Please set Primary Domain first!</span>');
                }
            } else {
                input.attr('placeholder', 'booking.myhotel.com');
                hint.html('Enter the full domain name you own.');
            }
        });
        
    })(jQuery);
</script>
@endpush
