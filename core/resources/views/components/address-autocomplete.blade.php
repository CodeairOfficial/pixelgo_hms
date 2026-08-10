@props([
    'name' => 'address',
    'value' => '',
    'placeholder' => 'Enter address',
    'required' => false,
    'class' => 'form-control',
    'countryField' => null,
    'cityField' => null,
    'stateField' => null,
    'zipField' => null,
    'latField' => null,
    'lngField' => null
])

<div class="address-autocomplete-wrapper">
    <input 
        type="text" 
        name="{{ $name }}" 
        id="{{ $name }}_autocomplete"
        class="{{ $class }} address-autocomplete"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        autocomplete="off"
        data-country-field="{{ $countryField }}"
        data-city-field="{{ $cityField }}"
        data-state-field="{{ $stateField }}"
        data-zip-field="{{ $zipField }}"
        data-lat-field="{{ $latField }}"
        data-lng-field="{{ $lngField }}"
    >
    
    <!-- Hidden fields for address components -->
    @if($countryField)
        <input type="hidden" name="{{ $countryField }}" id="{{ $countryField }}" value="{{ old($countryField) }}">
    @endif
    
    @if($cityField)
        <input type="hidden" name="{{ $cityField }}" id="{{ $cityField }}" value="{{ old($cityField) }}">
    @endif
    
    @if($stateField)
        <input type="hidden" name="{{ $stateField }}" id="{{ $stateField }}" value="{{ old($stateField) }}">
    @endif
    
    @if($zipField)
        <input type="hidden" name="{{ $zipField }}" id="{{ $zipField }}" value="{{ old($zipField) }}">
    @endif
    
    @if($latField)
        <input type="hidden" name="{{ $latField }}" id="{{ $latField }}" value="{{ old($latField) }}">
    @endif
    
    @if($lngField)
        <input type="hidden" name="{{ $lngField }}" id="{{ $lngField }}" value="{{ old($lngField) }}">
    @endif
</div>

@push('script')
<script>
    // Initialize Google Maps Autocomplete when the component is loaded
    $(document).ready(function() {
        // Check if Google Maps API is already loaded
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
            initializeAddressAutocomplete();
        } else {
            // Wait for Google Maps to load
            document.addEventListener('googleMapsLoaded', function() {
                initializeAddressAutocomplete();
            });
            
            // Fallback: try again after a delay
            setTimeout(function() {
                if (typeof google !== 'undefined' && google.maps && google.maps.places) {
                    initializeAddressAutocomplete();
                } else {
                    console.warn('Google Maps API not loaded after timeout. Address autocomplete disabled.');
                }
            }, 3000);
        }
    });
    
    function initializeAddressAutocomplete() {
        if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
            console.warn('Google Maps API not loaded. Address autocomplete disabled.');
            return;
        }
        
        $('.address-autocomplete').each(function() {
            const input = this;
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['address'],
                fields: ['place_id', 'address_components', 'formatted_address', 'geometry']
            });
            
            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                
                if (!place.address_components) {
                    return;
                }
                
                const $input = $(input);
                const countryField = $input.data('country-field');
                const cityField = $input.data('city-field');
                const stateField = $input.data('state-field');
                const zipField = $input.data('zip-field');
                const latField = $input.data('lat-field');
                const lngField = $input.data('lng-field');
                const placeIdField = 'google_place_id';
                
                // Parse address components
                let country = '', city = '', state = '', zip = '';
                
                place.address_components.forEach(function(component) {
                    const types = component.types;
                    
                    if (types.includes('country')) {
                        country = component.long_name;
                    }
                    if (types.includes('locality') || types.includes('administrative_area_level_2')) {
                        city = component.long_name;
                    }
                    if (types.includes('administrative_area_level_1')) {
                        state = component.long_name;
                    }
                    if (types.includes('postal_code')) {
                        zip = component.long_name;
                    }
                });
                
                // Update hidden fields
                if (countryField) $('#' + countryField).val(country);
                if (cityField) $('#' + cityField).val(city);
                if (stateField) $('#' + stateField).val(state);
                if (zipField) $('#' + zipField).val(zip);
                
                // Update coordinates
                if (place.geometry && place.geometry.location) {
                    if (latField) $('#' + latField).val(place.geometry.location.lat());
                    if (lngField) $('#' + lngField).val(place.geometry.location.lng());
                }
                if (placeIdField) $('#'+placeIdField).val(place.place_id || '');
                
                // Trigger change events for any dependent fields
                $input.trigger('address:changed', {
                    country: country,
                    city: city,
                    state: state,
                    zip: zip,
                    lat: place.geometry ? place.geometry.location.lat() : null,
                    lng: place.geometry ? place.geometry.location.lng() : null,
                    place_id: place.place_id || null
                });
            });
        });
    }
</script>
@endpush
