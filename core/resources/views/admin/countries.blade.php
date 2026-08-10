@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Code')</th>
                                    <th>@lang('Dial Code')</th>
                                    <th>@lang('Cities')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($countries as $country)
                                    <tr>
                                        <td>
                                            <span class="me-2"> {{ $countries->firstItem() + $loop->index }}.</span>{{ __($country->name) }}
                                        </td>
                                        <td>{{ __($country->code) }}</td>
                                        <td>+{{ __($country->dial_code) }}</td>
                                        <td>
                                            <a href="{{ route('admin.location.city.all') }}?search={{ $country->name }}"><span class="badge badge--primary">{{ $country->total_city }}</span></a>
                                        </td>
                                        <td>@php echo $country->statusBadge; @endphp</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="btn btn-sm btn-outline--primary cuModalBtn" data-resource="{{ $country }}" data-modal_title="@lang('Update Country')" type="button"><i class="las la-pencil-alt"></i>@lang('Edit')</button>
                                                @if ($country->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success me-1 confirmationBtn" data-action="{{ route('admin.location.country.status.update', $country->id) }}" data-question="@lang('Are you sure to enable this facility?')" type="button">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn" data-action="{{ route('admin.location.country.status.update', $country->id) }}" data-question="@lang('Are you sure to disable this facility?')" type="button">
                                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="4">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($countries->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($countries) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.location.country.add') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Country Name') <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" title="@lang('Search and select country using Google Maps for accurate data')"></i></label>
                            <input type="text" class="form-control country-autocomplete" name="name" placeholder="@lang('Start typing country name...')" required>
                            <input type="hidden" name="country_code_auto" id="country_code_auto">
                            <input type="hidden" name="dial_code_auto" id="dial_code_auto">
                        </div>

                        <div class="form-group">
                            <label>@lang('Country Code')</label>
                            <input type="text" class="form-control" name="code" placeholder="@lang('e.g., US, GB, IN')" required>
                            <small class="text-muted">@lang('2-3 letter ISO country code')</small>
                        </div>
                        
                        <div class="form-group">
                            <label>@lang('Dial Code')</label>
                            <input type="text" class="form-control" name="dial_code" placeholder="@lang('e.g., +1, +44, +91')" required>
                            <small class="text-muted">@lang('International dialing code with + prefix')</small>
                        </div>
                        
                        <div class="form-group">
                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb"></i> @lang('Tip: Use the country name autocomplete to automatically populate country code and dial code')
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn h-45 w-100 btn--primary">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-outline--primary cuModalBtn" data-modal_title="@lang('Add New Country')" type="button"><i class="las la-plus"></i>@lang('Add New')</button>
    <x-search-form />
@endpush

@push('script')
<script>
(function($) {
    "use strict";
    
    // Country data mapping for autocomplete
    const countryData = {
        'United States': { code: 'US', dialCode: '+1' },
        'United Kingdom': { code: 'GB', dialCode: '+44' },
        'Canada': { code: 'CA', dialCode: '+1' },
        'Australia': { code: 'AU', dialCode: '+61' },
        'Germany': { code: 'DE', dialCode: '+49' },
        'France': { code: 'FR', dialCode: '+33' },
        'India': { code: 'IN', dialCode: '+91' },
        'China': { code: 'CN', dialCode: '+86' },
        'Japan': { code: 'JP', dialCode: '+81' },
        'Brazil': { code: 'BR', dialCode: '+55' },
        'Mexico': { code: 'MX', dialCode: '+52' },
        'Russia': { code: 'RU', dialCode: '+7' },
        'South Africa': { code: 'ZA', dialCode: '+27' },
        'Nigeria': { code: 'NG', dialCode: '+234' },
        'Egypt': { code: 'EG', dialCode: '+20' },
        'Turkey': { code: 'TR', dialCode: '+90' },
        'Italy': { code: 'IT', dialCode: '+39' },
        'Spain': { code: 'ES', dialCode: '+34' },
        'Netherlands': { code: 'NL', dialCode: '+31' },
        'Sweden': { code: 'SE', dialCode: '+46' },
        'Norway': { code: 'NO', dialCode: '+47' },
        'Denmark': { code: 'DK', dialCode: '+45' },
        'Finland': { code: 'FI', dialCode: '+358' },
        'Poland': { code: 'PL', dialCode: '+48' },
        'Czech Republic': { code: 'CZ', dialCode: '+420' },
        'Hungary': { code: 'HU', dialCode: '+36' },
        'Austria': { code: 'AT', dialCode: '+43' },
        'Switzerland': { code: 'CH', dialCode: '+41' },
        'Belgium': { code: 'BE', dialCode: '+32' },
        'Portugal': { code: 'PT', dialCode: '+351' },
        'Greece': { code: 'GR', dialCode: '+30' },
        'Ireland': { code: 'IE', dialCode: '+353' },
        'New Zealand': { code: 'NZ', dialCode: '+64' },
        'Singapore': { code: 'SG', dialCode: '+65' },
        'Malaysia': { code: 'MY', dialCode: '+60' },
        'Thailand': { code: 'TH', dialCode: '+66' },
        'Philippines': { code: 'PH', dialCode: '+63' },
        'Indonesia': { code: 'ID', dialCode: '+62' },
        'Vietnam': { code: 'VN', dialCode: '+84' },
        'South Korea': { code: 'KR', dialCode: '+82' },
        'Taiwan': { code: 'TW', dialCode: '+886' },
        'Hong Kong': { code: 'HK', dialCode: '+852' },
        'Israel': { code: 'IL', dialCode: '+972' },
        'United Arab Emirates': { code: 'AE', dialCode: '+971' },
        'Saudi Arabia': { code: 'SA', dialCode: '+966' },
        'Kuwait': { code: 'KW', dialCode: '+965' },
        'Qatar': { code: 'QA', dialCode: '+974' },
        'Bahrain': { code: 'BH', dialCode: '+973' },
        'Oman': { code: 'OM', dialCode: '+968' },
        'Jordan': { code: 'JO', dialCode: '+962' },
        'Lebanon': { code: 'LB', dialCode: '+961' },
        'Morocco': { code: 'MA', dialCode: '+212' },
        'Algeria': { code: 'DZ', dialCode: '+213' },
        'Tunisia': { code: 'TN', dialCode: '+216' },
        'Libya': { code: 'LY', dialCode: '+218' },
        'Sudan': { code: 'SD', dialCode: '+249' },
        'Ethiopia': { code: 'ET', dialCode: '+251' },
        'Kenya': { code: 'KE', dialCode: '+254' },
        'Ghana': { code: 'GH', dialCode: '+233' },
        'Ivory Coast': { code: 'CI', dialCode: '+225' },
        'Senegal': { code: 'SN', dialCode: '+221' },
        'Cameroon': { code: 'CM', dialCode: '+237' },
        'Uganda': { code: 'UG', dialCode: '+256' },
        'Tanzania': { code: 'TZ', dialCode: '+255' },
        'Zimbabwe': { code: 'ZW', dialCode: '+263' },
        'Zambia': { code: 'ZM', dialCode: '+260' },
        'Botswana': { code: 'BW', dialCode: '+267' },
        'Namibia': { code: 'NA', dialCode: '+264' },
        'Mozambique': { code: 'MZ', dialCode: '+258' },
        'Madagascar': { code: 'MG', dialCode: '+261' },
        'Mauritius': { code: 'MU', dialCode: '+230' },
        'Seychelles': { code: 'SC', dialCode: '+248' },
        'Argentina': { code: 'AR', dialCode: '+54' },
        'Chile': { code: 'CL', dialCode: '+56' },
        'Colombia': { code: 'CO', dialCode: '+57' },
        'Peru': { code: 'PE', dialCode: '+51' },
        'Venezuela': { code: 'VE', dialCode: '+58' },
        'Ecuador': { code: 'EC', dialCode: '+593' },
        'Bolivia': { code: 'BO', dialCode: '+591' },
        'Paraguay': { code: 'PY', dialCode: '+595' },
        'Uruguay': { code: 'UY', dialCode: '+598' },
        'Guyana': { code: 'GY', dialCode: '+592' },
        'Suriname': { code: 'SR', dialCode: '+597' },
        'French Guiana': { code: 'GF', dialCode: '+594' }
    };
    
    // Initialize autocomplete functionality
    function initCountryAutocomplete() {
        const countryInput = $('.country-autocomplete');
        const codeInput = $('input[name="code"]');
        const dialCodeInput = $('input[name="dial_code"]');
        
        // Create datalist for autocomplete
        const datalistId = 'country-list';
        if (!$('#' + datalistId).length) {
            const datalist = $('<datalist id="' + datalistId + '"></datalist>');
            Object.keys(countryData).forEach(country => {
                datalist.append(`<option value="${country}">${country} (${countryData[country].code})</option>`);
            });
            $('body').append(datalist);
        }
        
        countryInput.attr('list', datalistId);
        
        // Handle country selection
        countryInput.on('input change', function() {
            const selectedCountry = $(this).val();
            if (countryData[selectedCountry]) {
                codeInput.val(countryData[selectedCountry].code);
                dialCodeInput.val(countryData[selectedCountry].dialCode);
                $('#country_code_auto').val(countryData[selectedCountry].code);
                $('#dial_code_auto').val(countryData[selectedCountry].dialCode);
            }
        });
    }
    
    // Initialize when modal opens
    $('.cuModalBtn').on('click', function() {
        setTimeout(initCountryAutocomplete, 100);
    });
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
})(jQuery);
</script>
@endpush
