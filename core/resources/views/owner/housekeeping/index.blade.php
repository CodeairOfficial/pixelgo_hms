@extends('owner.layouts.app')
@section('panel')
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('owner.housekeeping.index') }}" class="btn btn--primary">Tasks</a>
            <a href="{{ route('owner.housekeeping.laundry.index') }}" class="btn btn--outline--primary">Laundry</a>
            <a href="{{ route('owner.housekeeping.checklist.index') }}" class="btn btn--outline--primary">Checklists</a>
            <a href="{{ route('owner.housekeeping.product.index') }}" class="btn btn--outline--primary">Products</a>
            <a href="{{ route('owner.housekeeping.qr.index') }}" class="btn btn--outline--primary">QR Codes</a>
        </div>
    </div>
</div>
<div class="row gy-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="card-title">Tasks</h6>
        <a href="{{ route('owner.housekeeping.create') }}" class="btn btn--primary">Add New Task</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table--light style--two">
            <thead>
              <tr>
                <th>Title</th>
                <th>Room</th>
                <th>Scheduled</th>
                <th>Assignee</th>
                <th>Priority</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($tasks as $t)
                <tr>
                  <td>{{ $t->title }}</td>
                  <td>{{ $t->room ? $t->room->room_number : '-' }}</td>
                  <td>{{ $t->scheduled_for ? $t->scheduled_for->format('Y-m-d H:i') : '-' }}</td>
                  <td>{{ $t->assignedStaff ? $t->assignedStaff->fullname : '-' }}</td>
                  <td><span class="badge badge--dark">{{ ucfirst($t->priority) }}</span></td>
                  <td><span class="badge {{ $t->status=='completed'?'badge--success':($t->status=='in_progress'?'badge--primary':'badge--secondary') }}">{{ ucfirst($t->status) }}</span></td>
                  <td class="text-end">
                    <form method="POST" action="{{ route('owner.housekeeping.status', $t->id) }}" class="d-inline">
                      @csrf
                      <input type="hidden" name="status" value="in_progress">
                      <button class="btn btn-sm btn-outline--primary" type="submit">Start</button>
                    </form>
                    <form method="POST" action="{{ route('owner.housekeeping.status', $t->id) }}" class="d-inline">
                      @csrf
                      <input type="hidden" name="status" value="completed">
                      <button class="btn btn-sm btn--success" type="submit">Complete</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="100%" class="text-center">No tasks</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
