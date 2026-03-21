@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">Edit Hotel</h6>
                <a href="{{ route('owner.hotels.index') }}" class="btn btn-sm btn--dark">Back</a>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.hotels.update', $hotel->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Hotel Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $hotel->name }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Star Rating</label>
                            @php($setting = $hotelSettings[$hotel->id] ?? null)
                            <select name="star_rating" class="form-select">
                                <option value="">Select One</option>
                                @for($i=1; $i<=gs()->max_star_rating; $i++)
                                    <option value="{{ $i }}" @selected($setting && $setting->star_rating == $i)>{{ $i }} Star</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country</label>
                            <select name="country_id" class="form-select">
                                <option value="">Select One</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" @selected($hotel->city && $hotel->city->country_id == $country->id)>{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City</label>
                            <input list="citiesList" type="text" name="city_name" class="form-control city-autocomplete" placeholder="Start typing city name..." value="{{ $hotel->city ? $hotel->city->name : '' }}">
                            <datalist id="citiesList"></datalist>
                            <input type="hidden" name="city_id" value="{{ $hotel->city_id }}">
                            <small class="text-muted">Type to search and select your city</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <input list="locationsList" type="text" name="location_name" class="form-control location-autocomplete" placeholder="Start typing location name..." value="{{ $hotel->location ? $hotel->location->name : '' }}">
                            <datalist id="locationsList"></datalist>
                            <input type="hidden" name="location_id" value="{{ $hotel->location_id }}">
                            <small class="text-muted">Type to search and select your location</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="hotel_address" class="form-control address-autocomplete" placeholder="Type or pick on map" value="{{ $setting ? $setting->hotel_address : '' }}">
                            <input type="hidden" name="google_place_id" id="google_place_id" value="{{ $setting ? $setting->google_place_id : '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Coordinates</label>
                            <div class="input-group">
                                <input type="text" name="latitude" class="form-control" placeholder="Lat" value="{{ $setting ? $setting->latitude : '' }}">
                                <input type="text" name="longitude" class="form-control" placeholder="Lng" value="{{ $setting ? $setting->longitude : '' }}">
                                <button type="button" class="btn btn--dark input-group-text" id="openPickMap">Fetch</button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subdomain</label>
                            <div class="input-group">
                                <input type="text" name="subdomain" class="form-control" value="{{ $hotel->vendorWebsite ? $hotel->vendorWebsite->subdomain : '' }}" required>
                                <span class="input-group-text">.pixelgohms.com</span>
                            </div>
                        </div>
                        @php
                            $owner = auth()->guard('owner')->user();
                            $plan = \App\Models\Plan::find($owner->plan_id);
                        @endphp
                        @if($plan && $plan->allow_custom_domain)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Custom Domain</label>
                            <input type="text" name="custom_domain" class="form-control" placeholder="example.com" value="{{ $hotel->vendorWebsite ? $hotel->vendorWebsite->custom_domain : '' }}">
                        </div>
                        @endif
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="is_default" name="is_default" @checked($hotel->is_default)>
                        <label class="form-check-label" for="is_default">Set as Default</label>
                    </div>
                     <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="status" name="status" @checked($hotel->status)>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                    <div class="row mt-4">
                         <div class="col-12">
                            <button type="submit" class="btn btn--primary w-auto">Update</button>
                         </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    (function(){
        const cities = @json($cities ?? []);
        const locations = @json($locations ?? []);

        function normalize(str){ return (str||'').toString().trim().toLowerCase(); }
        function findCityIdByName(name, countryId){
            const n = normalize(name);
            let matches = cities.filter(c => normalize(c.name) === n);
            if(countryId){ matches = matches.filter(c => c.country_id == countryId); }
            return matches.length ? matches[0].id : '';
        }
        function findLocationIdByName(name, cityId){
            const n = normalize(name);
            let matches = locations.filter(l => normalize(l.name) === n);
            if(cityId){ matches = matches.filter(l => l.city_id == cityId); }
            return matches.length ? matches[0].id : '';
        }

        const countryEl = document.querySelector('select[name="country_id"]');
        const cityNameEl = document.querySelector('input[name="city_name"]');
        const cityIdEl = document.querySelector('input[name="city_id"]');
        const locationNameEl = document.querySelector('input[name="location_name"]');
        const locationIdEl = document.querySelector('input[name="location_id"]');
        const citiesList = document.getElementById('citiesList');
        const locationsList = document.getElementById('locationsList');

        function updateCityId(){
            const cid = findCityIdByName(cityNameEl.value, countryEl && countryEl.value ? countryEl.value : null);
            cityIdEl.value = cid;
        }
        function updateLocationId(){
            const lid = findLocationIdByName(locationNameEl.value, cityIdEl && cityIdEl.value ? cityIdEl.value : null);
            locationIdEl.value = lid;
        }

        ['change','blur','input'].forEach(evt => {
            if(countryEl) countryEl.addEventListener(evt, updateCityId);
            if(cityNameEl) cityNameEl.addEventListener(evt, function(){ updateCityId(); updateLocationId(); });
            if(locationNameEl) locationNameEl.addEventListener(evt, updateLocationId);
        });

        let cityTimer = null;
        let locationTimer = null;
        function fillList(listEl, items){
            listEl.innerHTML = '';
            items.forEach(function(it){
                const opt = document.createElement('option');
                opt.value = it.name;
                opt.setAttribute('data-id', it.id);
                listEl.appendChild(opt);
            });
        }
        function fetchCities(){
            const q = cityNameEl.value.trim();
            const cid = (countryEl && countryEl.value) ? countryEl.value : '';
            const url = `{{ route('owner.hotels.search.cities') }}?q=${encodeURIComponent(q)}${cid?`&country_id=${cid}`:''}`;
            fetch(url).then(r=>r.json()).then(j=>fillList(citiesList, j.items||[]));
        }
        function fetchLocations(){
            const q = locationNameEl.value.trim();
            const cityId = cityIdEl.value;
            const url = `{{ route('owner.hotels.search.locations') }}?q=${encodeURIComponent(q)}${cityId?`&city_id=${cityId}`:''}`;
            fetch(url).then(r=>r.json()).then(j=>fillList(locationsList, j.items||[]));
        }
        if(cityNameEl){
            cityNameEl.addEventListener('input', function(){ clearTimeout(cityTimer); cityTimer = setTimeout(fetchCities, 250); });
            cityNameEl.addEventListener('change', function(){
                const match = Array.from(citiesList.children).find(o=>o.value===cityNameEl.value);
                if(match) cityIdEl.value = match.getAttribute('data-id');
            });
        }
        if(locationNameEl){
            locationNameEl.addEventListener('input', function(){ clearTimeout(locationTimer); locationTimer = setTimeout(fetchLocations, 250); });
            locationNameEl.addEventListener('change', function(){
                const match = Array.from(locationsList.children).find(o=>o.value===locationNameEl.value);
                if(match) locationIdEl.value = match.getAttribute('data-id');
            });
        }

        document.addEventListener('googleMapsLoaded', function(){
            // updateCityId(); // Don't reset on load for edit
            // updateLocationId();
        });

        const modalId = 'pickMapModal';
        function ensureModal(){
            if(document.getElementById(modalId)) return;
            const m = document.createElement('div');
            m.id = modalId; m.className = 'modal fade'; m.tabIndex = -1; m.innerHTML = '<div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h6 class="modal-title">Pick Location</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div id="pickMapCanvas" style="height:460px"></div></div><div class="modal-footer"><button type="button" class="btn btn--primary" id="applyPick">Apply</button></div></div></div>';
            document.body.appendChild(m);
        }
        function initPickMap(){
            if(!window.google||!google.maps) return;
            const cEl = document.getElementById('pickMapCanvas');
            const lat = parseFloat(document.querySelector('input[name="latitude"]').value || '0');
            const lng = parseFloat(document.querySelector('input[name="longitude"]').value || '0');
            const center = (lat && lng) ? {lat:lat,lng:lng} : {lat:20,lng:0};
            const map = new google.maps.Map(cEl,{center:center,zoom:(lat&&lng)?12:3});
            let marker = new google.maps.Marker({position:center,map:map,draggable:true});
            map.addListener('click', function(e){ marker.setPosition(e.latLng); });
            document.getElementById('applyPick').onclick = function(){
                const p = marker.getPosition();
                document.querySelector('input[name="latitude"]').value = p.lat();
                document.querySelector('input[name="longitude"]').value = p.lng();
                bootstrap.Modal.getInstance(document.getElementById(modalId)).hide();
            };
        }
        const openBtn = document.getElementById('openPickMap');
        if(openBtn){
            openBtn.addEventListener('click', function(){
                ensureModal();
                const modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
                document.addEventListener('googleMapsLoaded', initPickMap, { once: true });
                if(window.google && google.maps) initPickMap();
            });
        }
    })();
</script>
@endpush
