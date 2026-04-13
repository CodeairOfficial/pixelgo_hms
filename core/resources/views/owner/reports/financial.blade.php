@extends('owner.layouts.app')
@section('panel')
<div class="card b-radius--10 mb-4">
  <div class="card-body">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-3">
          <label class="form-label">@lang('Select Outlet')</label>
          <select name="hotel_id" class="form-control">
              <option value="all" {{ $selectedHotel == 'all' ? 'selected' : '' }}>@lang('All Outlets (Combined)')</option>
              @foreach($hotels as $hotel)
                  <option value="{{ $hotel->id }}" {{ $selectedHotel == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
              @endforeach
          </select>
      </div>
      <div class="col-md-3"><label class="form-label">From</label><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
      <div class="col-md-3"><label class="form-label">To</label><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
      <div class="col-md-3">
          <div class="d-flex gap-2">
              <button class="btn btn--primary w-100" type="submit"><i class="las la-filter"></i> Filter</button>
              <a href="{{ route('owner.financial.export.pdf', request()->all()) }}" class="btn btn--info w-100"><i class="las la-file-pdf"></i> Export PDF</a>
          </div>
      </div>
    </form>
  </div>
  </div>
<div class="row gy-4">
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Booking Paid</h6><h4>{{ showAmount($bookingPaid) }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Restaurant Revenue</h6><h4>{{ showAmount($restaurantRevenue) }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Bar Revenue</h6><h4>{{ showAmount($barRevenue) }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Banquet Revenue</h6><h4>{{ showAmount($banquetRevenue) }}</h4></div></div>
  </div>
  <div class="col-md-12">
    <div class="card bg--primary text-white"><div class="card-body text-center"><h6>Total Combined Revenue</h6><h2>{{ showAmount($combined) }}</h2></div></div>
  </div>
</div>
@endsection
