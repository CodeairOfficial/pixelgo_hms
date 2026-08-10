@extends('owner.layouts.app')
@section('panel')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header"><h6 class="card-title">New Ticket</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('owner.maintenance.store') }}">
          @csrf
          <div class="mb-3"><label class="form-label">Asset</label><input class="form-control" name="asset"></div>
          <div class="mb-3"><label class="form-label">Issue</label><textarea class="form-control" name="issue" required></textarea></div>
          <div class="mb-3">
            <label class="form-label">Severity</label>
            <select class="form-select" name="severity" required>
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
              <option value="critical">Critical</option>
            </select>
          </div>
          <button class="btn btn--primary w-100" type="submit">Create</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
