/**
 * Google Maps API Loader (Secure)
 * Loads Google Maps JavaScript API via secure server-side key delivery.
 * The API key is fetched via authenticated AJAX — never exposed in HTML source.
 */

(function() {
    'use strict';

    // Check if Google Maps is already loaded
    if (window.google && window.google.maps) {
        return;
    }

    // Fetch API key securely from server (requires authenticated session)
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/secure-config/gmaps', true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    // Add CSRF token from meta tag
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfMeta.getAttribute('content'));
    }

    xhr.onreadystatechange = function() {
        if (xhr.readyState !== 4) return;

        if (xhr.status !== 200) {
            return; // Silently fail — no console output
        }

        try {
            var response = JSON.parse(xhr.responseText);
            var apiKey = response.k;

            if (!apiKey) {
                return;
            }

            loadGoogleMapsScript(apiKey);
        } catch (e) {
            // Silent fail — do not expose errors in console
        }
    };

    xhr.send();

    function loadGoogleMapsScript(apiKey) {
        // Create script element with loading=async (Google best practice)
        var script = document.createElement('script');
        script.src = 'https://maps.googleapis.com/maps/api/js?key=' + apiKey + '&libraries=places&loading=async&callback=initGoogleMaps';
        script.async = true;
        script.defer = true;

        // Global callback function — no console output
        window.initGoogleMaps = function() {
            // Trigger custom event to notify other scripts
            var event;
            try {
                event = new CustomEvent('googleMapsLoaded', {
                    detail: { maps: window.google.maps }
                });
            } catch (e) {
                // IE fallback
                event = document.createEvent('CustomEvent');
                event.initCustomEvent('googleMapsLoaded', true, true, { maps: window.google.maps });
            }
            document.dispatchEvent(event);

            // Initialize autocomplete functionality
            initializeGoogleMapsAutocomplete();
        };

        // Handle script loading errors — silent
        script.onerror = function() {
            // Silent fail
        };

        // Append script to head
        document.head.appendChild(script);
    }

    // Initialize Google Maps Places API autocomplete functionality
    window.initializeGoogleMapsAutocomplete = function() {
        if (!window.google || !window.google.maps || !window.google.maps.places) {
            return;
        }

        // Initialize autocomplete for different field types
        initializeAddressAutocomplete();
        initializeCityAutocomplete();
        initializeLocationAutocomplete();
    };

    function initializeAddressAutocomplete() {
        // Find all address input fields
        var addressFields = document.querySelectorAll('input[name="address"], input[name="hotel_address"], .address-autocomplete');

        addressFields.forEach(function(input) {
            var autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['address'],
                fields: ['formatted_address', 'geometry', 'address_components']
            });

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Update address field
                input.value = place.formatted_address;

                // Update coordinates if fields exist
                var lat = place.geometry.location.lat();
                var lng = place.geometry.location.lng();

                var latField = document.querySelector('input[name="latitude"]');
                var lngField = document.querySelector('input[name="longitude"]');

                if (latField) latField.value = lat;
                if (lngField) lngField.value = lng;

                // Extract and populate other address components
                populateAddressComponents(place.address_components);
            });
        });
    }

    function initializeCityAutocomplete() {
        // Find city input fields (not dropdowns)
        var cityFields = document.querySelectorAll('input[name="city"]:not([type="hidden"]), .city-autocomplete');

        cityFields.forEach(function(input) {
            var autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['(cities)'],
                fields: ['formatted_address', 'geometry', 'address_components']
            });

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Extract city name from address components
                var addressComponents = place.address_components;
                var cityName = '';

                for (var i = 0; i < addressComponents.length; i++) {
                    var component = addressComponents[i];
                    if (component.types.indexOf('locality') !== -1 ||
                        component.types.indexOf('administrative_area_level_2') !== -1) {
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
        var locationFields = document.querySelectorAll('input[name="location"]:not([type="hidden"]), .location-autocomplete');

        locationFields.forEach(function(input) {
            var autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['establishment', 'geocode'],
                fields: ['formatted_address', 'geometry', 'address_components', 'name']
            });

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                // Use place name or formatted address
                var locationName = place.name || place.formatted_address;
                input.value = locationName;
            });
        });
    }

    function populateAddressComponents(addressComponents) {
        var country = '';
        var state = '';
        var city = '';
        var postalCode = '';

        for (var i = 0; i < addressComponents.length; i++) {
            var component = addressComponents[i];
            var types = component.types;

            if (types.indexOf('country') !== -1) {
                country = component.long_name;
            } else if (types.indexOf('administrative_area_level_1') !== -1) {
                state = component.long_name;
            } else if (types.indexOf('locality') !== -1 || types.indexOf('administrative_area_level_2') !== -1) {
                city = component.long_name;
            } else if (types.indexOf('postal_code') !== -1) {
                postalCode = component.long_name;
            }
        }

        // Try to populate country dropdown if exists
        if (country) {
            var countrySelect = document.querySelector('select[name="country"]');
            if (countrySelect) {
                var options = countrySelect.querySelectorAll('option');
                for (var j = 0; j < options.length; j++) {
                    if (options[j].textContent.toLowerCase().indexOf(country.toLowerCase()) !== -1) {
                        countrySelect.value = options[j].value;
                        // Trigger change event
                        var event = new Event('change', { bubbles: true });
                        countrySelect.dispatchEvent(event);
                        break;
                    }
                }
            }
        }

        // Populate other fields if they exist as input fields
        if (city) {
            var cityInput = document.querySelector('input[name="city"]:not([type="hidden"])');
            if (cityInput) {
                cityInput.value = city;
            }
        }

        if (state) {
            var stateInput = document.querySelector('input[name="state"]:not([type="hidden"])');
            if (stateInput) {
                stateInput.value = state;
            }
        }

        if (postalCode) {
            var postalInput = document.querySelector('input[name="postal_code"], input[name="zip_code"]');
            if (postalInput) {
                postalInput.value = postalCode;
            }
        }
    }

})();