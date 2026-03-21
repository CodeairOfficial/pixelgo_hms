@extends('owner.layouts.app')
@section('panel')
<div class="row gy-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="card-title">Workflows</h6>
        <a href="{{ route('owner.cleaning.create') }}" class="btn btn--primary">Add New Workflow</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table--light style--two">
            <thead>
              <tr>
                <th>Name</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($workflows as $w)
                <tr>
                  <td>{{ $w->name }}</td>
                  <td><span class="badge {{ $w->status=='active'?'badge--success':'badge--dark' }}">{{ ucfirst($w->status) }}</span></td>
                </tr>
              @empty
                <tr><td colspan="100%" class="text-center">No workflows</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
