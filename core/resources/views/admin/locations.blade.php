@extends('admin.layouts.app')
@section('panel')
    <div class="row ">
        <div class="col-md-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('City')</th>
                                    <th>@lang('Country')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $location)
                                    <tr>
                                        <td>
                                            <span class="me-2"> {{ $locations->firstItem() + $loop->index }}.</span>{{ __($location->name) }}
                                        </td>
                                        <td>{{ __(@$location->city->name) }}</td>
                                        <td>{{ __(@$location->city->country->name) }}</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="btn btn-sm btn-outline--primary cuModalBtn editBtn" data-modal_title="@lang('Update Location')" data-resource="{{ $location }}"><i class="las la-pencil-alt"></i>@lang('Edit')</button>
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

                @if ($locations->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($locations) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div aria-hidden="true" class="modal fade" id="cuModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.location.add') }}" enctype="multipart/form-data" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Country')</label>
                            <select class="form-control select2-basic allCountries" required>
                                <option disabled selected value="">@lang('Select One')</option>
                                @foreach ($countries as $country)
                                    <option data-cities="{{ $country->cities }}" value="{{ $country->id }}">{{ __($country->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>@lang('City')</label>
                            <select class="select2-basic allCities" name="city_id" required></select>
                        </div>

                        <div class="form-group">
                            <label>@lang('Location Name') <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" title="@lang('Use Google Maps autocomplete for precise location within the selected city')"></i></label>
                            <input class="form-control location-autocomplete" name="name" placeholder="@lang('Start typing location name...')" required />
                            <input type="hidden" name="latitude" id="location_latitude">
                            <input type="hidden" name="longitude" id="location_longitude">
                            <input type="hidden" name="formatted_address" id="location_formatted_address">
                            <input type="hidden" name="place_id" id="location_place_id">
                        </div>
                        
                        <div class="form-group" id="location-map-container" style="display: none;">
                            <label>@lang('Exact Location on Map')</label>
                            <div id="location-map" style="height: 250px; border-radius: 8px;"></div>
                            <small class="text-muted mt-2">@lang('Drag the marker to adjust the exact location within the city')</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary cuModalBtn addBtn" data-modal_title="@lang('Add New Location')"><i class="las la-plus"></i>@lang('Add New')</button>
    <x-search-form />
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            var modal = $('#cuModal');
            var locationMap, locationMarker, locationAutocomplete;
            var selectedCityBounds = null;

            // Initialize Google Maps for location
            function initLocationMap(lat = 40.7128, lng = -74.0060) {
                const mapOptions = {
                    center: { lat: lat, lng: lng },
                    zoom: 13,
                    mapTypeId: 'roadmap'
                };
                
                locationMap = new google.maps.Map(document.getElementById('location-map'), mapOptions);
                
                locationMarker = new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: locationMap,
                    draggable: true,
                    title: 'Location'
                });
                
                // Update coordinates when marker is dragged
                locationMarker.addListener('dragend', function() {
                    const position = locationMarker.getPosition();
                    $('#location_latitude').val(position.lat());
                    $('#location_longitude').val(position.lng());
                });
                
                // Update marker position when map is clicked
                locationMap.addListener('click', function(event) {
                    locationMarker.setPosition(event.latLng);
                    $('#location_latitude').val(event.latLng.lat());
                    $('#location_longitude').val(event.latLng.lng());
                });
            }
            
            // Initialize location autocomplete
            function initLocationAutocomplete() {
                if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
                    console.warn('Google Maps Places API not loaded');
                    return;
                }
                
                const input = document.querySelector('.location-autocomplete');
                if (!input) return;
                
                const autocompleteOptions = {
                    types: ['establishment', 'geocode'],
                    fields: ['place_id', 'geometry', 'name', 'formatted_address', 'address_components']
                };
                
                // Restrict to selected city if available
                if (selectedCityBounds) {
                    autocompleteOptions.bounds = selectedCityBounds;
                    autocompleteOptions.strictBounds = true;
                }
                
                locationAutocomplete = new google.maps.places.Autocomplete(input, autocompleteOptions);
                
                locationAutocomplete.addListener('place_changed', function() {
                    const place = locationAutocomplete.getPlace();
                    
                    if (!place.geometry) {
                        console.log('No geometry found for place');
                        return;
                    }
                    
                    const lat = place.geometry.location.lat();
                    const lng = place.geometry.location.lng();
                    
                    // Update hidden fields
                    $('#location_latitude').val(lat);
                    $('#location_longitude').val(lng);
                    $('#location_formatted_address').val(place.formatted_address);
                    $('#location_place_id').val(place.place_id);
                    
                    // Show map and update marker position
                    $('#location-map-container').show();
                    
                    // Initialize map if not already done
                    if (!locationMap) {
                        setTimeout(() => initLocationMap(lat, lng), 100);
                    } else {
                        locationMap.setCenter({ lat: lat, lng: lng });
                        locationMarker.setPosition({ lat: lat, lng: lng });
                    }
                });
            }
            
            // Update autocomplete bounds when city is selected
            function updateLocationBounds(cityId) {
                // This would ideally get city bounds from the server
                // For now, we'll just enable the autocomplete
                selectedCityBounds = null;
                if (locationAutocomplete) {
                    locationAutocomplete.setBounds(null);
                }
            }

            $('.addBtn').on('click', function() {
                $('.select2-basic').val('').select2({
                    dropdownParent: modal
                });

                var option = `<option value="">@lang('Select Country First')</option>`;
                $('[name=city_id]').html(option);
                
                // Reset location map container
                $('#location-map-container').hide();
                $('#location_latitude, #location_longitude, #location_formatted_address, #location_place_id').val('');
                
                // Initialize autocomplete after modal is shown
                setTimeout(initLocationAutocomplete, 300);
            });

            $('.editBtn').on('click', function() {
                let data = $(this).data('resource');

                if (data.is_popular) {
                    modal.find("[name=is_popular]").bootstrapToggle('on');
                } else {
                    modal.find("[name=is_popular]").bootstrapToggle('off');
                }

                $('.allCountries').val(data.city.country_id).trigger("change");

                setTimeout(() => {
                    $('.select2-basic').select2({
                        dropdownParent: modal
                    });
                    
                    // Initialize autocomplete for edit mode
                    initLocationAutocomplete();
                    
                    // If location has coordinates, show map
                    if (data.latitude && data.longitude) {
                        $('#location_latitude').val(data.latitude);
                        $('#location_longitude').val(data.longitude);
                        $('#location-map-container').show();
                        setTimeout(() => initLocationMap(parseFloat(data.latitude), parseFloat(data.longitude)), 100);
                    }
                }, 100);
            });

            $('.allCountries').on('change', function() {
                let cities = $(this).find('option:selected').data('cities');

                if (cities.length > 0) {
                    var option = new Option(`@lang('Select One')`, '');
                    let newOptions = [];
                    newOptions.push(option);

                    $.each(cities, function(index, city) {
                        var option = new Option(city.name, city.id);
                        newOptions.push(option);
                    });

                    $('[name=city_id]').html(newOptions);
                }
            });
            
            // Update location autocomplete bounds when city is selected
            $('[name=city_id]').on('change', function() {
                const cityId = $(this).val();
                if (cityId) {
                    updateLocationBounds(cityId);
                }
            });
            
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

        })(jQuery);
    </script>
@endpush
