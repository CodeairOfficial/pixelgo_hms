@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('owner.features.events.venues.update', $venue->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Venue Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $venue->name }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Type</label>
                            <select class="form-control" name="type" required>
                                <option value="banquet" @if($venue->type == 'banquet') selected @endif>Banquet Hall</option>
                                <option value="lawn" @if($venue->type == 'lawn') selected @endif>Lawn</option>
                                <option value="meeting_room" @if($venue->type == 'meeting_room') selected @endif>Meeting Room</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Capacity (Guests)</label>
                            <input type="number" class="form-control" name="capacity" value="{{ $venue->capacity }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Hourly Rate</label>
                            <input type="number" step="0.01" class="form-control" name="hourly_rate" value="{{ getAmount($venue->hourly_rate) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Daily Rate</label>
                            <input type="number" step="0.01" class="form-control" name="daily_rate" value="{{ getAmount($venue->daily_rate) }}">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $venue->description }}</textarea>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Status</label>
                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                data-toggle="toggle" data-on="Active" data-off="Inactive" name="status" @if($venue->status) checked @endif>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary w-100 h-45">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.venues.index') }}" class="btn btn-sm btn-outline--dark">
        <i class="las la-undo"></i>Back
    </a>
@endpush