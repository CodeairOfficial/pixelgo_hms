@extends('owner.layouts.app')
@section('panel')
<div class="card">
  <div class="card-header"><h6 class="card-title">Weather</h6></div>
  <div class="card-body">
    @if($weather)
      <div class="row gy-3">
        <div class="col-md-3"><div class="card"><div class="card-body"><h6>Temp</h6><h4>{{ data_get($weather,'main.temp') }}°C</h4></div></div></div>
        <div class="col-md-3"><div class="card"><div class="card-body"><h6>Humidity</h6><h4>{{ data_get($weather,'main.humidity') }}%</h4></div></div></div>
        <div class="col-md-3"><div class="card"><div class="card-body"><h6>Wind</h6><h4>{{ data_get($weather,'wind.speed') }} m/s</h4></div></div></div>
        <div class="col-md-3"><div class="card"><div class="card-body"><h6>Condition</h6><h4>{{ data_get($weather,'weather.0.main') }}</h4></div></div></div>
      </div>
    @else
      <p class="text-muted">No weather data. Configure the OpenWeather API key in Admin → General Settings. Vendors cannot configure API keys.</p>
    @endif
  </div>
</div>
@endsection
