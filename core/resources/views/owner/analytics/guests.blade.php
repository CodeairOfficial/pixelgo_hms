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
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Total Guests</h6><h4>{{ $totalGuests }}</h4></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Repeat Guests</h6><h4>{{ $repeatGuests }}</h4></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Avg Spend</h6><h4>{{ showAmount($avgSpend) }}</h4></div></div></div>
</div>
<div class="card mt-4">
  <div class="card-header"><h6 class="card-title">Top Guests</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table--light style--two"><thead><tr><th>Guest</th><th>Total Paid</th></tr></thead><tbody>
        @forelse($topGuests as $g)
          <tr><td>{{ $g->guest_id }}</td><td>{{ showAmount($g->total_paid) }}</td></tr>
        @empty
          <tr><td colspan="100%" class="text-center">No data</td></tr>
        @endforelse
      </tbody></table>
    </div>
  </div>
</div>
@endsection
