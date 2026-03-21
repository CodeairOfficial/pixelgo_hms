@extends('owner.layouts.app')
@section('panel')
<div class="card b-radius--10 mb-4">
  <div class="card-body">
    <form method="GET" class="row g-3 align-items-end">
      <div class="col-md-3"><label class="form-label">From</label><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
      <div class="col-md-3"><label class="form-label">To</label><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
      <div class="col-md-3"><button class="btn btn--primary w-100" type="submit">Filter</button></div>
    </form>
  </div>
  </div>
<div class="row gy-4">
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Bookings</h6><h4>{{ $bookingsCount }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Booking Paid</h6><h4>{{ showAmount($bookingPaid) }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Restaurant Revenue</h6><h4>{{ showAmount($restaurantRevenue) }}</h4></div></div>
  </div>
  <div class="col-md-3">
    <div class="card"><div class="card-body"><h6>Combined Revenue</h6><h4>{{ showAmount($combined) }}</h4></div></div>
  </div>
</div>
@endsection
