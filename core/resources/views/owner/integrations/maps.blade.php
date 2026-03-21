@extends('owner.layouts.app')
@section('panel')
<div class="card">
  <div class="card-header"><h6 class="card-title">Hotel Map</h6></div>
<div class="card-body">
    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label">Search Place</label>
        <input class="form-control" id="mapSearchInput" placeholder="Type a place name">
      </div>
      <div class="col-md-3">
        <label class="form-label d-block">&nbsp;</label>
        <button class="btn btn--primary w-100" id="useMyLocation" type="button" style="height: 44px;">Use My Location</button>
      </div>
      <div class="col-md-3">
        <label class="form-label d-block">&nbsp;</label>
        <div class="btn-group w-100" role="group">
          <button class="btn btn--secondary" id="mapTypeRoadmap" type="button" style="height: 44px;">Map</button>
          <button class="btn btn--secondary" id="mapTypeSatellite" type="button" style="height: 44px;">Satellite</button>
        </div>
      </div>
    </div>
    <div id="ownerHotelsMap" style="height:480px" class="b-radius--10"></div>
  </div>
</div>
@push('script')
<script>
(function(){
  function init(){
    if(!window.google||!google.maps) return;
    var map = new google.maps.Map(document.getElementById('ownerHotelsMap'),{center:{lat:0,lng:0},zoom:2,mapTypeId:google.maps.MapTypeId.ROADMAP});
    var bounds = new google.maps.LatLngBounds();
        var hotels = @json($hotels);
    var info = new google.maps.InfoWindow();
    var svc = new google.maps.places.PlacesService(document.createElement('div'));
        hotels.forEach(function(h){
          if(h.latitude && h.longitude){
            var pos = {lat: parseFloat(h.latitude), lng: parseFloat(h.longitude)};
            var m = new google.maps.Marker({position:pos,map:map,title:(h.hotel && h.hotel.name) ? h.hotel.name : ('Hotel '+h.hotel_id)});
        m.addListener('click', function(){
          if(h.google_place_id){
            svc.getDetails({placeId: h.google_place_id, fields:['name','formatted_address','rating','url']}, function(res, status){
              if(status === google.maps.places.PlacesServiceStatus.OK){
                var r = res.result;
                var html = '<div><div style="font-weight:600">'+(r.name||m.getTitle())+'</div>';
                if(r.rating){ html += '<div>Rating: '+r.rating+'/5</div>'; }
                if(r.formatted_address){ html += '<div>'+r.formatted_address+'</div>'; }
                if(r.url){ html += '<div><a href="'+r.url+'" target="_blank">Open in Maps</a></div>'; }
                html += '</div>';
                info.setContent(html);
                info.open(map, m);
              } else {
                info.setContent('<div>'+m.getTitle()+'</div>');
                info.open(map, m);
              }
            });
          } else {
            info.setContent('<div>'+m.getTitle()+'</div>');
            info.open(map, m);
          }
        });
        bounds.extend(pos);
      }
    });
    if(!bounds.isEmpty()) map.fitBounds(bounds);

    function initAutocomplete(){
      if(!google.maps.places) return;
      var ac = new google.maps.places.Autocomplete(document.getElementById('mapSearchInput'), { fields: ['place_id','name','geometry'] });
      ac.addListener('place_changed', function(){
        var p = ac.getPlace();
        if(p && p.geometry && p.geometry.location){
          map.panTo(p.geometry.location);
          map.setZoom(14);
          new google.maps.Marker({position:p.geometry.location,map:map,title:p.name});
        }
      });
    }
    initAutocomplete();

    document.getElementById('useMyLocation').addEventListener('click', function(){
      if(!navigator.geolocation){ return; }
      navigator.geolocation.getCurrentPosition(function(pos){
        var c = {lat: pos.coords.latitude, lng: pos.coords.longitude};
        map.panTo(c);
        map.setZoom(14);
        new google.maps.Marker({position:c,map:map,title:'My Location'});
      });
    });

    document.getElementById('mapTypeRoadmap').addEventListener('click', function(){ map.setMapTypeId(google.maps.MapTypeId.ROADMAP); });
    document.getElementById('mapTypeSatellite').addEventListener('click', function(){ map.setMapTypeId(google.maps.MapTypeId.SATELLITE); });
  }
  document.addEventListener('googleMapsLoaded', init);
  if(window.google && google.maps) init();
})();
</script>
@endpush
@endsection
