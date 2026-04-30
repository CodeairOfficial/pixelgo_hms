/**
 * Google Maps API Loader
 * Loads Google Maps JavaScript API with Places library
 */

(function() {
    'use strict';
    
    // Get API key from meta tag
    const apiKeyMeta = document.querySelector('meta[name="google-maps-api-key"]');
    const apiKey = apiKeyMeta ? apiKeyMeta.getAttribute('content') : '';
    
    if (!apiKey) {
        console.warn('Google Maps API key not found. Please configure it in admin settings.');
        return;
    }
    
    // Check if Google Maps is already loaded
    if (window.google && window.google.maps) {
        console.log('Google Maps API already loaded');
        return;
    }
    
    // Create script element to load Google Maps API
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places&callback=initGoogleMaps`;
    script.async = true;
    script.defer = true;
    
    // Global callback function
    window.initGoogleMaps = function() {
        console.log('Google Maps API loaded successfully');
        
        // Trigger custom event to notify other scripts
        const event = new CustomEvent('googleMapsLoaded', {
            detail: { maps: window.google.maps }
        });
        document.dispatchEvent(event);
        
        // Initialize autocomplete functionality
        initializeGoogleMapsAutocomplete();
    };

    // Initialize Google Maps Places API autocomplete functionality
    window.initializeGoogleMapsAutocomplete = function() {
        if (!window.google || !window.google.maps || !window.google.maps.places) {
            console.warn('Google Maps Places API not available');
            return;
        }

        // Initialize autocomplete for different field types
        initializeAddressAutocomplete();
        initializeCityAutocomplete();
        initializeLocationAutocomplete();
    };

    function initializeAddressAutocomplete() {
        // Find all address input fields
        const addressFields = document.querySelectorAll('input[name="address"], input[name="hotel_address"], .address-autocomplete');
        
        addressFields.forEach(function(input) {
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['address'],
                fields: ['place_id', 'formatted_address', 'geometry', 'address_components']
            });
            
            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Update address field
                input.value = place.formatted_address;

                // Update coordinates if fields exist
                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();
                
                const latField = document.querySelector('input[name="latitude"]');
                const lngField = document.querySelector('input[name="longitude"]');
                const placeIdField = document.querySelector('input[name="google_place_id"]');
                
                if (latField) latField.value = lat;
                if (lngField) lngField.value = lng;
                if (placeIdField) placeIdField.value = place.place_id || '';

                // Extract and populate other address components
                populateAddressComponents(place.address_components);
            });
        });
    }

    function initializeCityAutocomplete() {
        // Find city input fields (not dropdowns)
        const cityFields = document.querySelectorAll('input[name="city"]:not([type="hidden"]), .city-autocomplete');
        
        cityFields.forEach(function(input) {
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['(cities)'],
                fields: ['formatted_address', 'geometry', 'address_components']
            });

            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Extract city name from address components
                const addressComponents = place.address_components;
                let cityName = '';
                
                for (let component of addressComponents) {
                    if (component.types.includes('locality') || 
                        component.types.includes('administrative_area_level_2')) {
                        cityName = component.long_name;
                        break;
                    }
                }

                if (cityName) {
                    input.value = cityName;
                }
            });
        });
    }

    function initializeLocationAutocomplete() {
        // Find location input fields
        const locationFields = document.querySelectorAll('input[name="location"]:not([type="hidden"]), .location-autocomplete');
        
        locationFields.forEach(function(input) {
            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['establishment', 'geocode'],
                fields: ['formatted_address', 'geometry', 'address_components', 'name']
            });

            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Use place name or formatted address
                const locationName = place.name || place.formatted_address;
                input.value = locationName;
            });
        });
    }

    function populateAddressComponents(addressComponents) {
        let country = '';
        let state = '';
        let city = '';
        let postalCode = '';

        for (let component of addressComponents) {
            const types = component.types;
            
            if (types.includes('country')) {
                country = component.long_name;
            } else if (types.includes('administrative_area_level_1')) {
                state = component.long_name;
            } else if (types.includes('locality') || types.includes('administrative_area_level_2')) {
                city = component.long_name;
            } else if (types.includes('postal_code')) {
                postalCode = component.long_name;
            }
        }

        // Try to populate country dropdown if exists
        if (country) {
            const countrySelect = document.querySelector('select[name="country"]');
            if (countrySelect) {
                const options = countrySelect.querySelectorAll('option');
                for (let option of options) {
                    if (option.textContent.toLowerCase().includes(country.toLowerCase())) {
                        countrySelect.value = option.value;
                        // Trigger change event
                        const event = new Event('change', { bubbles: true });
                        countrySelect.dispatchEvent(event);
                        break;
                    }
                }
            }
        }

        // Populate other fields if they exist as input fields
        if (city) {
            const cityInput = document.querySelector('input[name="city"]:not([type="hidden"])');
            if (cityInput) {
                cityInput.value = city;
            }
        }

        if (state) {
            const stateInput = document.querySelector('input[name="state"]:not([type="hidden"])');
            if (stateInput) {
                stateInput.value = state;
            }
        }

        if (postalCode) {
            const postalInput = document.querySelector('input[name="postal_code"], input[name="zip_code"]');
            if (postalInput) {
                postalInput.value = postalCode;
            }
        }
    }
    
    // Handle script loading errors
    script.onerror = function() {
        console.error('Failed to load Google Maps API. Please check your API key and internet connection.');
    };
    
    // Append script to head
    document.head.appendChild(script);
    
})();
