@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('owner.features.events.venues.update', $venue->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Venue Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $venue->name }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Capacity (Guests)</label>
                            <input type="number" class="form-control" name="capacity" value="{{ $venue->capacity }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Hourly Price</label>
                            <input type="number" step="0.01" class="form-control" name="hourly_price" value="{{ getAmount($venue->hourly_price) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Daily Price</label>
                            <input type="number" step="0.01" class="form-control" name="daily_price" value="{{ getAmount($venue->daily_price) }}">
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