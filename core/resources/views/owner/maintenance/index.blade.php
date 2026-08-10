@extends('owner.layouts.app')
@section('panel')
<div class="row gy-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="card-title">Tickets</h6>
        <a href="{{ route('owner.maintenance.create') }}" class="btn btn--primary">New Ticket</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table--light style--two">
            <thead><tr><th>ID</th><th>Asset</th><th>Issue</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              @forelse($tickets as $t)
                <tr>
                  <td>{{ $t->id }}</td>
                  <td>{{ $t->asset }}</td>
                  <td>{{ $t->issue }}</td>
                  <td><span class="badge badge--dark">{{ ucfirst($t->status) }}</span></td>
                  <td class="text-end">
                    <form method="POST" action="{{ route('owner.maintenance.status', $t->id) }}" class="d-inline">@csrf<input type="hidden" name="status" value="in_progress"><button class="btn btn-sm btn-outline--primary" type="submit">Start</button></form>
                    <form method="POST" action="{{ route('owner.maintenance.status', $t->id) }}" class="d-inline">@csrf<input type="hidden" name="status" value="resolved"><button class="btn btn-sm btn--success" type="submit">Resolve</button></form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="100%" class="text-center">No tickets</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
