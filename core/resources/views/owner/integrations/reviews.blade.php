@extends('owner.layouts.app')
@section('panel')
<div class="card">
  <div class="card-header"><h6 class="card-title">Google Reviews</h6></div>
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label">Search Place</label>
        <input class="form-control" id="placeSearchInput" placeholder="Type a place name">
      </div>
      <div class="col-md-6">
        <label class="form-label">Place ID</label>
        <input class="form-control" id="placeIdInput" placeholder="Enter Google Place ID" value="{{ $placeId ?? '' }}">
      </div>
      <div class="col-md-3">
        <button class="btn btn--primary w-100" id="loadReviewsBtn" type="button">Load Reviews</button>
      </div>
    </div>
  <div class="row mt-4">
      <div class="col-md-6">
          <h6>Reviews</h6>
          <div id="reviewsList"></div>
      </div>
      <div class="col-md-6">
        <h6>Nearby Amazing Places</h6>
        <div class="d-flex flex-wrap gap-2 mb-3" id="nearbyControls">
          <select class="form-select form-select-sm" id="ratingFilter" style="max-width:140px">
            <option value="0">All ratings</option>
            <option value="5">5★</option>
            <option value="4">≥4★</option>
            <option value="3">≥3★</option>
            <option value="2">≥2★</option>
            <option value="1">≥1★</option>
          </select>
          <select class="form-select form-select-sm" id="distanceSort" style="max-width:200px">
            <option value="asc">Nearby to farthest</option>
            <option value="desc">Farthest to nearby</option>
          </select>
        </div>
        <div id="nearbyList" class="row g-3"></div>
      </div>
  </div>
  </div>
</div>
@push('script')
<script>
(function(){
  var pidFromSetting = "{{ $placeId ?? '' }}";
  var nearbyPlacesCache = [];
  var originLocation = null;
  var isLoadingNearby = false;
  function renderReviews(res){
    var c = document.getElementById('reviewsList');
    if(!res || !res.reviews){ c.innerHTML = '<p class="text-muted">No reviews found for this place.</p>'; return; }
    var html = '';
    res.reviews.forEach(function(r){
      html += '<div class="card mb-3 border-start border-primary border-3"><div class="card-body">';
      html += '<div class="d-flex justify-content-between mb-2"><h6>'+r.author_name+'</h6><span class="text-warning">'+'★'.repeat(r.rating) + '☆'.repeat(5-r.rating)+'</span></div>';
      html += '<p class="mb-0 small">'+r.text+'</p></div></div>';
    });
    c.innerHTML = html;
  }
  function renderNearby(results){
    var c = document.getElementById('nearbyList');
    if(isLoadingNearby){ c.innerHTML = '<div class="col-12"><div class="text-muted">Loading nearby places…</div></div>'; return; }
    if(!results || !results.length){ c.innerHTML = '<div class="col-12"><p class="text-muted mb-0">No nearby places</p></div>'; return; }
    var ratingMin = parseInt(document.getElementById('ratingFilter').value || '0', 10);
    var sortDir = (document.getElementById('distanceSort').value || 'asc');
    var filtered = results.filter(function(p){
      var r = p.rating || 0;
      return ratingMin === 0 ? true : r >= ratingMin;
    });
    filtered.sort(function(a,b){
      var da = typeof a.distanceMeters === 'number' ? a.distanceMeters : Number.MAX_SAFE_INTEGER;
      var db = typeof b.distanceMeters === 'number' ? b.distanceMeters : Number.MAX_SAFE_INTEGER;
      return sortDir === 'asc' ? (da - db) : (db - da);
    });
    var html = '';
    filtered.forEach(function(p){
      var rating = (p.rating ? (p.rating + '/5') : 'N/A');
      var addr = p.vicinity || '';
      var distText = p.distanceText || '';
      var carText = p.durationDrivingText || '';
      var bikeText = p.durationBicyclingText || '';
      var taxiText = p.durationTaxiText || '';
      html += '<div class="col-lg-4 col-md-6"><div class="card h-100"><div class="card-body">';
      html += '<div class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0">'+(p.name||'')+'</h6><span class="badge bg-primary">'+rating+'</span></div>';
      if(addr){ html += '<div class="text-muted mb-2">'+addr+'</div>'; }
      if(distText){ html += '<div class="small mb-2">Distance: '+distText+'</div>'; }
      html += '<div class="d-flex flex-wrap gap-2 small">';
      if(carText){ html += '<span class="badge bg-dark">Car: '+carText+'</span>'; }
      if(bikeText){ html += '<span class="badge bg-success">Bike: '+bikeText+'</span>'; }
      if(taxiText){ html += '<span class="badge bg-warning">Taxi: '+taxiText+'</span>'; }
      html += '</div>';
      html += '</div></div></div>';
    });
    c.innerHTML = html;
  }
  function mergePlaces(a, b){
    var byId = {};
    (a||[]).forEach(function(p){ if(p && p.place_id && !byId[p.place_id]) byId[p.place_id] = p; });
    (b||[]).forEach(function(p){ if(p && p.place_id && !byId[p.place_id]) byId[p.place_id] = p; });
    return Object.keys(byId).map(function(k){ return byId[k]; });
  }
  function computeTravelData(loc, places, cb){
    if(!window.google || !google.maps){ cb(places); return; }
    var svc = new google.maps.DistanceMatrixService();
    var limited = places.slice(0, 20);
    var dests = limited.map(function(p){ return { placeId: p.place_id }; });
    svc.getDistanceMatrix({ origins:[loc], destinations:dests, travelMode:google.maps.TravelMode.DRIVING, unitSystem:google.maps.UnitSystem.METRIC }, function(res, status){
      if(status === 'OK' && res.rows && res.rows[0] && res.rows[0].elements){
        var els = res.rows[0].elements;
        limited.forEach(function(p, i){
          var el = els[i];
          if(el && el.status === 'OK'){
            p.distanceMeters = el.distance && el.distance.value;
            p.distanceText = el.distance && el.distance.text;
            p.durationDriving = el.duration && el.duration.value;
            p.durationDrivingText = el.duration && el.duration.text;
            p.durationTaxi = p.durationDriving;
            p.durationTaxiText = p.durationDrivingText;
          }
        });
      }
      svc.getDistanceMatrix({ origins:[loc], destinations:dests, travelMode:google.maps.TravelMode.BICYCLING, unitSystem:google.maps.UnitSystem.METRIC }, function(res2, status2){
        if(status2 === 'OK' && res2.rows && res2.rows[0] && res2.rows[0].elements){
          var els2 = res2.rows[0].elements;
          limited.forEach(function(p, i){
            var el2 = els2[i];
            if(el2 && el2.status === 'OK'){
              p.durationBicycling = el2.duration && el2.duration.value;
              p.durationBicyclingText = el2.duration && el2.duration.text;
            }
          });
        }
        cb(limited);
      });
    });
  }
  function loadReviews(pid){
    if(!pid || !window.google || !google.maps){ return; }
    
    var reviewsContainer = document.getElementById('reviewsList');
    var nearbyContainer = document.getElementById('nearbyList');
    
    reviewsContainer.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Fetching reviews...</p></div>';
    nearbyContainer.innerHTML = '<div class="col-12 text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Discovering nearby gems...</p></div>';

    var svc = new google.maps.places.PlacesService(document.createElement('div'));
    
    svc.getDetails({placeId: pid, fields:['name','rating','reviews','geometry']}, function(res, status){
      if(status === google.maps.places.PlacesServiceStatus.OK){ 
        renderReviews(res); 
        
        if(res.geometry && res.geometry.location) {
          originLocation = res.geometry.location;
          isLoadingNearby = true;
          
          var nearSvc = new google.maps.places.PlacesService(document.createElement('div'));
          nearSvc.nearbySearch({ location: originLocation, radius: 2000, type: 'tourist_attraction', keyword: 'museum park landmark monument' }, function(results1, s1){
            var r1 = (s1 === google.maps.places.PlacesServiceStatus.OK) ? (results1 || []) : [];
            nearSvc.textSearch({ location: originLocation, radius: 2500, query: (res.name ? ('popular places near '+ res.name) : 'popular places nearby'), type: 'tourist_attraction' }, function(results2, s2){
              var r2 = (s2 === google.maps.places.PlacesServiceStatus.OK) ? (results2 || []) : [];
              var merged = mergePlaces(r1, r2);
              computeTravelData(originLocation, merged || [], function(enriched){
                nearbyPlacesCache = enriched || [];
                isLoadingNearby = false;
                renderNearby(nearbyPlacesCache);
              });
            });
          });
        }
      } else { 
        reviewsContainer.innerHTML = '<p class="text-danger">Unable to load details for this Place ID. Check API key/permissions.</p>'; 
        nearbyContainer.innerHTML = '';
      }
    });
  }
  function isLikelyPlaceId(s){ return /^[A-Za-z0-9_\-]{20,}$/.test(s || ''); }
  function resolvePlaceId(input, cb){
    if(isLikelyPlaceId(input)){ cb(input); return; }
    if(!window.google || !google.maps){ return; }
    var svc = new google.maps.places.PlacesService(document.createElement('div'));
    svc.findPlaceFromQuery({ query: input, fields: ['place_id'] }, function(results, status){
      var c = document.getElementById('reviewsList');
      if(status === google.maps.places.PlacesServiceStatus.OK && results && results[0] && results[0].place_id){
        cb(results[0].place_id);
      } else {
        c.innerHTML = '<p class="text-danger">Could not resolve a Place ID for "'+ input +'".</p>';
      }
    });
  }
  document.getElementById('loadReviewsBtn').addEventListener('click', function(){
    var pidInput = document.getElementById('placeIdInput').value.trim();
    var searchInput = document.getElementById('placeSearchInput').value.trim();
    var input = pidInput || searchInput;
    resolvePlaceId(input, function(pid){ loadReviews(pid); });
  });
  var rf = document.getElementById('ratingFilter');
  var ds = document.getElementById('distanceSort');
  if(rf){ rf.addEventListener('change', function(){ renderNearby(nearbyPlacesCache); }); }
  if(ds){ ds.addEventListener('change', function(){ renderNearby(nearbyPlacesCache); }); }
  function initAutocomplete(){
    if(!window.google || !google.maps || !google.maps.places) return;
    var input = document.getElementById('placeSearchInput');
    var ac = new google.maps.places.Autocomplete(input, { fields: ['place_id','name','geometry'] });
    ac.addListener('place_changed', function(){
      var place = ac.getPlace();
      if(place && place.place_id){
        document.getElementById('placeIdInput').value = place.place_id;
        loadReviews(place.place_id);
      }
    });
  }
  document.addEventListener('googleMapsLoaded', function(){
    if(pidFromSetting){
      document.getElementById('placeIdInput').value = pidFromSetting;
      resolvePlaceId(pidFromSetting, function(pid){ loadReviews(pid); });
    }
    initAutocomplete();
  });
  if(window.google && google.maps){
    initAutocomplete();
    if(pidFromSetting){ resolvePlaceId(pidFromSetting, function(pid){ loadReviews(pid); }); }
  }
})();
</script>
@endpush
@endsection
