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
                                    <th>@lang('City')</th>
                                    <th>@lang('Country')</th>
                                    <th>@lang('Locations')</th>
                                    <th>@lang('Is Popular')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cities as $city)
                                    @php
                                        $city->image_with_path = getImage(getFilePath('city') . '/' . @$city->image, getFileSize('city'));
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="user">
                                                <div class="thumb me-2">
                                                    <img alt="" class="thumb" src="{{ $city->image_with_path }}">
                                                </div>
                                                <span>{{ __($city->name) }}</span>
                                            </div>
                                        </td>
                                        <td>{{ __(@$city->country->name) }}</td>
                                        <td>
                                            <a href="{{ route('admin.location.all') }}?search={{ $city->name }}">
                                                <span class="badge badge--primary">{{ $city->total_location }}</span>
                                            </a>
                                        </td>
                                        <td>@php echo $city->popularBadge; @endphp</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="btn btn-sm btn-outline--primary cuModalBtn editBtn" data-modal_title="@lang('Update City')" data-resource="{{ $city }}"><i class="las la-pencil-alt"></i>@lang('Edit')</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($cities->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($cities) }}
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
                <form action="{{ route('admin.location.city.add') }}" enctype="multipart/form-data" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Image')</label>
                            <x-image-uploader :required="false" class="w-100" type="city" />
                        </div>
                        <div class="form-group">
                            <label>@lang('Country')</label>
                            <select class="form-control select2-basic" name="country_id" required>
                                <option disabled selected value="">@lang('Select One')</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ __($country->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>@lang('City Name') <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" title="@lang('Use Google Maps autocomplete for accurate city selection')"></i></label>
                            <input class="form-control city-autocomplete" name="name" placeholder="@lang('Start typing city name...')" required />
                            <input type="hidden" name="latitude" id="city_latitude">
                            <input type="hidden" name="longitude" id="city_longitude">
                            <input type="hidden" name="formatted_address" id="formatted_address">
                        </div>
                        
                        <div class="form-group" id="map-container" style="display: none;">
                            <label>@lang('Location on Map')</label>
                            <div id="city-map" style="height: 300px; border-radius: 8px;"></div>
                            <small class="text-muted mt-2">@lang('Click on the map to adjust the exact location')</small>
                        </div>
                        <div class="form-group">
                            <label>@lang('Is Popular')</label>
                            <input data-bs-toggle="toggle" data-height="50" data-off="@lang('No')" data-offstyle="-danger" data-on="@lang('Yes')" data-onstyle="-success" data-size="large" data-width="100%" name="is_popular" type="checkbox">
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
    <button class="btn btn-sm btn-outline--primary cuModalBtn addBtn" data-modal_title="@lang('Add New City')"><i class="las la-plus"></i>@lang('Add New')</button>
    <x-search-form />
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            
            var modal = $('#cuModal');
            var map, marker, autocomplete;
            
            // Initialize Google Maps
            function initCityMap(lat = 40.7128, lng = -74.0060) {
                const mapOptions = {
                    center: { lat: lat, lng: lng },
                    zoom: 10,
                    mapTypeId: 'roadmap'
                };
                
                map = new google.maps.Map(document.getElementById('city-map'), mapOptions);
                
                marker = new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: map,
                    draggable: true,
                    title: 'City Location'
                });
                
                // Update coordinates when marker is dragged
                marker.addListener('dragend', function() {
                    const position = marker.getPosition();
                    $('#city_latitude').val(position.lat());
                    $('#city_longitude').val(position.lng());
                });
                
                // Update marker position when map is clicked
                map.addListener('click', function(event) {
                    marker.setPosition(event.latLng);
                    $('#city_latitude').val(event.latLng.lat());
                    $('#city_longitude').val(event.latLng.lng());
                });
            }
            
            // Initialize city autocomplete
            function initCityAutocomplete() {
                if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
                    console.warn('Google Maps Places API not loaded, waiting for it...');
                    // Wait for Google Maps to load
                    document.addEventListener('googleMapsLoaded', function() {
                        setTimeout(initCityAutocomplete, 100);
                    });
                    return;
                }
                
                const input = document.querySelector('.city-autocomplete');
                if (!input) return;
                
                autocomplete = new google.maps.places.Autocomplete(input, {
                    types: ['(cities)'],
                    fields: ['place_id', 'geometry', 'name', 'formatted_address', 'address_components']
                });
                
                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    
                    if (!place.geometry) {
                        console.log('No geometry found for place');
                        return;
                    }
                    
                    const lat = place.geometry.location.lat();
                    const lng = place.geometry.location.lng();
                    
                    // Update hidden fields
                    $('#city_latitude').val(lat);
                    $('#city_longitude').val(lng);
                    $('#formatted_address').val(place.formatted_address);
                    
                    // Show map and update marker position
                    $('#map-container').show();
                    
                    // Initialize map if not already done
                    if (!map) {
                        setTimeout(() => initCityMap(lat, lng), 100);
                    } else {
                        map.setCenter({ lat: lat, lng: lng });
                        marker.setPosition({ lat: lat, lng: lng });
                    }
                    
                    // Auto-select country based on city
                    const countryComponent = place.address_components.find(component => 
                        component.types.includes('country')
                    );
                    
                    if (countryComponent) {
                        const countryName = countryComponent.long_name;
                        // Find and select the country in the dropdown
                        $('.select2-basic option').each(function() {
                            if ($(this).text().toLowerCase().includes(countryName.toLowerCase())) {
                                $('.select2-basic').val($(this).val()).trigger('change');
                                return false;
                            }
                        });
                    }
                });
            }

            $('.addBtn').on('click', function() {
                $('.select2-basic').val('').select2({
                    dropdownParent: modal
                });

                var imgURL = "{{ getImage(null, getFileSize('city')) }}";
                modal.find(".image-upload-preview").css("background-image", `url(${imgURL})`);
                
                // Reset map container
                $('#map-container').hide();
                $('#city_latitude, #city_longitude, #formatted_address').val('');
                
                // Initialize autocomplete after modal is shown
                if (typeof google !== 'undefined' && google.maps && google.maps.places) {
                    setTimeout(initCityAutocomplete, 300);
                } else {
                    // Wait for Google Maps to load
                    document.addEventListener('googleMapsLoaded', function() {
                        setTimeout(initCityAutocomplete, 300);
                    });
                }
            });

            $('.editBtn').on('click', function() {
                let data = $(this).data('resource');

                if (data.is_popular == 1) {
                    modal.find("[name=is_popular]").bootstrapToggle('on');
                } else {
                    modal.find("[name=is_popular]").bootstrapToggle('off');
                }

                setTimeout(() => {
                    $('.select2-basic').select2({
                        dropdownParent: modal
                    });
                    
                    // Initialize autocomplete for edit mode
                    if (typeof google !== 'undefined' && google.maps && google.maps.places) {
                        initCityAutocomplete();
                    } else {
                        // Wait for Google Maps to load
                        document.addEventListener('googleMapsLoaded', function() {
                            initCityAutocomplete();
                        });
                    }
                    
                    // If city has coordinates, show map
                    if (data.latitude && data.longitude) {
                        $('#city_latitude').val(data.latitude);
                        $('#city_longitude').val(data.longitude);
                        $('#map-container').show();
                        setTimeout(() => initCityMap(parseFloat(data.latitude), parseFloat(data.longitude)), 100);
                    }
                }, 100);
            });
            
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

        })(jQuery);
    </script>
@endpush
