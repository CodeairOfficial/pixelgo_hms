@extends('owner.layouts.app')
@section('panel')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header"><h6 class="card-title">Create Workflow</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('owner.cleaning.store') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Type</label>
            <select class="form-select" name="type">
              <option value="room_cleaning">Room Cleaning</option>
              <option value="floor_cleaning">Floor Cleaning</option>
              <option value="floor_all_rooms">Floor with All Rooms Cleaning</option>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Room</label>
              <select class="form-select" name="room_id">
                <option value="">Select</option>
                @foreach($rooms as $r)
                  <option value="{{ $r->id }}">{{ $r->room_number }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Floor</label>
              <input class="form-control" name="floor" placeholder="e.g. 3rd">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Steps (one per line)</label>
            <textarea class="form-control" name="steps[]" rows="5"></textarea>
          </div>
          <button class="btn btn--primary w-100" type="submit">Save</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
